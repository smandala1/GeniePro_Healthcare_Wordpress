<?php
/**
 * Applications CPT and handling
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/* ─────────────────────────────────────────
   Register CPT: geniepro_application
───────────────────────────────────────── */
function geniepro_register_application_cpt() {
    $labels = [
        'name'               => 'Applications',
        'singular_name'      => 'Application',
        'menu_name'          => 'Applications',
        'add_new_item'       => 'Add New Application',
        'edit_item'          => 'Edit Application',
        'view_item'          => 'View Application',
        'search_items'       => 'Search Applications',
        'not_found'          => 'No applications found',
        'not_found_in_trash' => 'No applications found in trash',
    ];

    register_post_type( 'geniepro_application', [
        'labels'          => $labels,
        'public'          => false,
        'show_ui'         => true,
        'show_in_menu'    => true,
        'capability_type' => 'post',
        'hierarchical'    => false,
        'menu_position'   => 6,
        'menu_icon'       => 'dashicons-clipboard',
        'supports'        => [ 'title' ],
    ] );
}
add_action( 'init', 'geniepro_register_application_cpt' );

/* ─────────────────────────────────────────
   Admin Columns: Applications
───────────────────────────────────────── */
function geniepro_application_admin_columns( $columns ) {
    return [
        'cb'                  => '<input type="checkbox" />',
        'title'               => 'Applicant',
        'app_email'           => 'Email',
        'app_phone'           => 'Phone',
        'app_specialty'       => 'Specialty',
        'app_experience'      => 'Experience',
        'app_status'          => 'Status',
        'date'                => 'Date',
    ];
}
add_filter( 'manage_geniepro_application_posts_columns', 'geniepro_application_admin_columns' );

function geniepro_application_column_content( $column, $post_id ) {
    switch ( $column ) {
        case 'app_email':
            echo esc_html( get_post_meta( $post_id, '_application_email', true ) );
            break;
        case 'app_phone':
            echo esc_html( get_post_meta( $post_id, '_application_phone', true ) );
            break;
        case 'app_specialty':
            echo esc_html( ucfirst( str_replace( '-', ' ', get_post_meta( $post_id, '_application_specialty', true ) ) ) );
            break;
        case 'app_experience':
            $exp = get_post_meta( $post_id, '_application_experience', true );
            echo $exp ? esc_html( $exp ) . ' yrs' : '—';
            break;
        case 'app_status':
            $status = get_post_meta( $post_id, '_application_status', true );
            $colors = [
                'pending'  => '#F59E0B',
                'reviewed' => '#3B82F6',
                'accepted' => '#10B981',
                'rejected' => '#EF4444',
            ];
            $color = $colors[ $status ] ?? '#64748B';
            echo '<span style="background:' . esc_attr( $color ) . ';color:#fff;padding:2px 8px;border-radius:12px;font-size:12px;">'
                . esc_html( ucfirst( $status ?: 'pending' ) ) . '</span>';
            break;
    }
}
add_action( 'manage_geniepro_application_posts_custom_column', 'geniepro_application_column_content', 10, 2 );

/* ─────────────────────────────────────────
   Meta Box: Application Details
───────────────────────────────────────── */
function geniepro_application_meta_box() {
    add_meta_box(
        'geniepro_application_details',
        'Application Details',
        'geniepro_application_meta_html',
        'geniepro_application',
        'normal',
        'high'
    );
}
add_action( 'add_meta_boxes', 'geniepro_application_meta_box' );

function geniepro_application_meta_html( $post ) {
    wp_nonce_field( 'geniepro_save_application', 'geniepro_app_nonce' );
    $fields = [
        '_application_job_id'      => 'Job ID',
        '_application_name'        => 'Full Name',
        '_application_email'       => 'Email',
        '_application_phone'       => 'Phone',
        '_application_specialty'   => 'Specialty',
        '_application_experience'  => 'Years of Experience',
        '_application_availability'=> 'Start Date',
        '_application_resume_url'  => 'Resume URL',
    ];
    $status = get_post_meta( $post->ID, '_application_status', true ) ?: 'pending';
    ?>
    <style>
        .gp-app-grid { display:grid; grid-template-columns:1fr 1fr; gap:16px; }
        .gp-app-field { margin-bottom:0; }
        .gp-app-field label { display:block; font-weight:600; margin-bottom:4px; font-size:13px; }
        .gp-app-field input, .gp-app-field select { width:100%; padding:6px 10px; border:1px solid #ddd; border-radius:4px; }
    </style>
    <div class="gp-app-grid">
        <?php foreach ( $fields as $key => $label ) :
            $val = get_post_meta( $post->ID, $key, true );
        ?>
        <div class="gp-app-field">
            <label><?php echo esc_html( $label ); ?></label>
            <input type="text" name="<?php echo esc_attr( $key ); ?>" value="<?php echo esc_attr( $val ); ?>" />
        </div>
        <?php endforeach; ?>
        <div class="gp-app-field">
            <label>Status</label>
            <select name="_application_status">
                <?php foreach ( [ 'pending', 'reviewed', 'accepted', 'rejected' ] as $s ) : ?>
                    <option value="<?php echo esc_attr( $s ); ?>" <?php selected( $status, $s ); ?>>
                        <?php echo esc_html( ucfirst( $s ) ); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>
    <?php
    $resume = get_post_meta( $post->ID, '_application_resume_url', true );
    if ( $resume ) {
        echo '<p style="margin-top:12px;"><strong>Resume:</strong> <a href="' . esc_url( $resume ) . '" target="_blank">View / Download</a></p>';
    }
}

function geniepro_save_application_meta( $post_id ) {
    if ( ! isset( $_POST['geniepro_app_nonce'] ) ) return;
    if ( ! wp_verify_nonce( $_POST['geniepro_app_nonce'], 'geniepro_save_application' ) ) return;
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;
    if ( ! current_user_can( 'edit_post', $post_id ) ) return;

    $fields = [
        '_application_job_id', '_application_name', '_application_email',
        '_application_phone', '_application_specialty', '_application_experience',
        '_application_availability', '_application_resume_url', '_application_status',
    ];
    foreach ( $fields as $field ) {
        if ( isset( $_POST[ $field ] ) ) {
            update_post_meta( $post_id, $field, sanitize_text_field( $_POST[ $field ] ) );
        }
    }
}
add_action( 'save_post_geniepro_application', 'geniepro_save_application_meta' );

/* ─────────────────────────────────────────
   Admin Email on New Application
───────────────────────────────────────── */
function geniepro_notify_admin_new_application( $post_id, $post, $update ) {
    if ( $update ) return;
    if ( $post->post_type !== 'geniepro_application' ) return;

    $name     = get_post_meta( $post_id, '_application_name', true );
    $email    = get_post_meta( $post_id, '_application_email', true );
    $job_id   = get_post_meta( $post_id, '_application_job_id', true );
    $job_title = $job_id ? get_the_title( $job_id ) : 'Unknown';

    $admin_email = get_option( 'admin_email' );
    $subject     = 'New Job Application: ' . $job_title;
    $message     = "A new application has been submitted.\n\n"
                 . "Applicant: {$name}\n"
                 . "Email: {$email}\n"
                 . "Position: {$job_title}\n\n"
                 . "View application: " . admin_url( 'post.php?post=' . $post_id . '&action=edit' );

    wp_mail( $admin_email, $subject, $message );
}
add_action( 'wp_insert_post', 'geniepro_notify_admin_new_application', 10, 3 );
