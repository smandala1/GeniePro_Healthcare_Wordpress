<?php
/**
 * Custom Post Types: Jobs & Applications
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/* ─────────────────────────────────────────
   Register CPT: geniepro_job
───────────────────────────────────────── */
function geniepro_register_job_cpt() {
    $labels = [
        'name'               => 'Jobs',
        'singular_name'      => 'Job',
        'menu_name'          => 'Jobs',
        'add_new'            => 'Add New Job',
        'add_new_item'       => 'Add New Job',
        'edit_item'          => 'Edit Job',
        'new_item'           => 'New Job',
        'view_item'          => 'View Job',
        'search_items'       => 'Search Jobs',
        'not_found'          => 'No jobs found',
        'not_found_in_trash' => 'No jobs found in trash',
    ];

    register_post_type( 'geniepro_job', [
        'labels'             => $labels,
        'public'             => true,
        'publicly_queryable' => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'query_var'          => true,
        'rewrite'            => [ 'slug' => 'jobs' ],
        'capability_type'    => 'post',
        'has_archive'        => true,
        'hierarchical'       => false,
        'menu_position'      => 5,
        'menu_icon'          => 'dashicons-briefcase',
        'show_in_rest'       => true,
        'supports'           => [ 'title', 'editor', 'thumbnail', 'excerpt' ],
    ] );
}
add_action( 'init', 'geniepro_register_job_cpt' );

/* ─────────────────────────────────────────
   Admin Columns: Jobs
───────────────────────────────────────── */
function geniepro_job_admin_columns( $columns ) {
    $new = [];
    foreach ( $columns as $key => $val ) {
        $new[ $key ] = $val;
        if ( $key === 'title' ) {
            $new['job_company']   = 'Company';
            $new['job_location']  = 'Location';
            $new['job_type']      = 'Type';
            $new['job_specialty'] = 'Specialty';
            $new['job_salary']    = 'Salary';
            $new['job_featured']  = 'Featured';
        }
    }
    return $new;
}
add_filter( 'manage_geniepro_job_posts_columns', 'geniepro_job_admin_columns' );

function geniepro_job_admin_column_content( $column, $post_id ) {
    switch ( $column ) {
        case 'job_company':
            echo esc_html( get_post_meta( $post_id, '_job_company', true ) );
            break;
        case 'job_location':
            $city  = get_post_meta( $post_id, '_job_city', true );
            $state = get_post_meta( $post_id, '_job_state', true );
            echo esc_html( trim( $city . ', ' . $state, ', ' ) );
            break;
        case 'job_type':
            echo esc_html( ucfirst( str_replace( '-', ' ', get_post_meta( $post_id, '_job_type', true ) ) ) );
            break;
        case 'job_specialty':
            echo esc_html( ucfirst( str_replace( '-', ' ', get_post_meta( $post_id, '_job_specialty', true ) ) ) );
            break;
        case 'job_salary':
            $min = get_post_meta( $post_id, '_job_salary_min', true );
            $max = get_post_meta( $post_id, '_job_salary_max', true );
            if ( $min && $max ) {
                echo esc_html( '$' . $min . 'k – $' . $max . 'k' );
            }
            break;
        case 'job_featured':
            echo get_post_meta( $post_id, '_job_featured', true ) ? '<span style="color:#2F80ED;font-weight:600;">★ Yes</span>' : '—';
            break;
    }
}
add_action( 'manage_geniepro_job_posts_custom_column', 'geniepro_job_admin_column_content', 10, 2 );

/* ─────────────────────────────────────────
   Meta Box: Job Details
───────────────────────────────────────── */
function geniepro_job_meta_box() {
    add_meta_box(
        'geniepro_job_details',
        'Job Details',
        'geniepro_job_meta_box_html',
        'geniepro_job',
        'normal',
        'high'
    );
}
add_action( 'add_meta_boxes', 'geniepro_job_meta_box' );

function geniepro_job_meta_box_html( $post ) {
    wp_nonce_field( 'geniepro_save_job', 'geniepro_job_nonce' );
    $company    = get_post_meta( $post->ID, '_job_company', true );
    $city       = get_post_meta( $post->ID, '_job_city', true );
    $state      = get_post_meta( $post->ID, '_job_state', true );
    $type       = get_post_meta( $post->ID, '_job_type', true );
    $specialty  = get_post_meta( $post->ID, '_job_specialty', true );
    $sal_min    = get_post_meta( $post->ID, '_job_salary_min', true );
    $sal_max    = get_post_meta( $post->ID, '_job_salary_max', true );
    $featured   = get_post_meta( $post->ID, '_job_featured', true );

    $types      = [ 'full-time', 'part-time', 'contract', 'travel', 'per-diem' ];
    $specialties = [ 'nursing', 'allied-health', 'nonclinical', 'pharma' ];
    ?>
    <style>
        .gp-meta-grid { display:grid; grid-template-columns:1fr 1fr; gap:16px; padding:12px 0; }
        .gp-meta-field label { display:block; font-weight:600; margin-bottom:4px; }
        .gp-meta-field input, .gp-meta-field select { width:100%; padding:6px 10px; border:1px solid #ddd; border-radius:4px; }
        .gp-meta-featured { padding:12px 0; }
    </style>
    <div class="gp-meta-grid">
        <div class="gp-meta-field">
            <label>Company</label>
            <input type="text" name="_job_company" value="<?php echo esc_attr( $company ); ?>" />
        </div>
        <div class="gp-meta-field">
            <label>City</label>
            <input type="text" name="_job_city" value="<?php echo esc_attr( $city ); ?>" />
        </div>
        <div class="gp-meta-field">
            <label>State</label>
            <input type="text" name="_job_state" value="<?php echo esc_attr( $state ); ?>" />
        </div>
        <div class="gp-meta-field">
            <label>Job Type</label>
            <select name="_job_type">
                <?php foreach ( $types as $t ) : ?>
                    <option value="<?php echo esc_attr( $t ); ?>" <?php selected( $type, $t ); ?>>
                        <?php echo esc_html( ucfirst( str_replace( '-', ' ', $t ) ) ); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="gp-meta-field">
            <label>Specialty</label>
            <select name="_job_specialty">
                <?php foreach ( $specialties as $s ) : ?>
                    <option value="<?php echo esc_attr( $s ); ?>" <?php selected( $specialty, $s ); ?>>
                        <?php echo esc_html( ucfirst( str_replace( '-', ' ', $s ) ) ); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="gp-meta-field">
            <label>Salary Min (in $k, e.g. 85 = $85k)</label>
            <input type="number" name="_job_salary_min" value="<?php echo esc_attr( $sal_min ); ?>" min="0" />
        </div>
        <div class="gp-meta-field">
            <label>Salary Max (in $k)</label>
            <input type="number" name="_job_salary_max" value="<?php echo esc_attr( $sal_max ); ?>" min="0" />
        </div>
    </div>
    <div class="gp-meta-featured">
        <label>
            <input type="checkbox" name="_job_featured" value="1" <?php checked( $featured, '1' ); ?> />
            <strong>Featured Job</strong>
        </label>
    </div>
    <?php
}

function geniepro_save_job_meta( $post_id ) {
    if ( ! isset( $_POST['geniepro_job_nonce'] ) ) return;
    if ( ! wp_verify_nonce( $_POST['geniepro_job_nonce'], 'geniepro_save_job' ) ) return;
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;
    if ( ! current_user_can( 'edit_post', $post_id ) ) return;

    $text_fields = [ '_job_company', '_job_city', '_job_state', '_job_type', '_job_specialty' ];
    foreach ( $text_fields as $field ) {
        if ( isset( $_POST[ $field ] ) ) {
            update_post_meta( $post_id, $field, sanitize_text_field( $_POST[ $field ] ) );
        }
    }

    $num_fields = [ '_job_salary_min', '_job_salary_max' ];
    foreach ( $num_fields as $field ) {
        if ( isset( $_POST[ $field ] ) ) {
            update_post_meta( $post_id, $field, absint( $_POST[ $field ] ) );
        }
    }

    $featured = isset( $_POST['_job_featured'] ) ? '1' : '0';
    update_post_meta( $post_id, '_job_featured', $featured );
}
add_action( 'save_post_geniepro_job', 'geniepro_save_job_meta' );

/* ─────────────────────────────────────────
   Seed Dummy Jobs on Activation
───────────────────────────────────────── */
function geniepro_seed_jobs() {
    $existing = get_posts( [ 'post_type' => 'geniepro_job', 'numberposts' => 1, 'fields' => 'ids' ] );
    if ( ! empty( $existing ) ) return;

    $jobs = [
        [
            'title'    => 'Registered Nurse – ICU',
            'content'  => 'Join our critical care team as a Registered Nurse in our ICU department. You will provide direct patient care, collaborate with physicians, and ensure the highest standard of care for critically ill patients.',
            'company'  => 'Mount Sinai Hospital',
            'city'     => 'New York',
            'state'    => 'NY',
            'type'     => 'full-time',
            'specialty'=> 'nursing',
            'sal_min'  => 85,
            'sal_max'  => 115,
            'featured' => '1',
        ],
        [
            'title'    => 'Travel Nurse – Emergency Department',
            'content'  => 'Exciting travel nursing opportunity in a high-volume emergency department. Work alongside world-class physicians and gain invaluable experience in acute emergency care.',
            'company'  => 'Mayo Clinic',
            'city'     => 'Rochester',
            'state'    => 'MN',
            'type'     => 'travel',
            'specialty'=> 'nursing',
            'sal_min'  => 95,
            'sal_max'  => 130,
            'featured' => '1',
        ],
        [
            'title'    => 'Physical Therapist',
            'content'  => 'Join a leading rehabilitation team providing exceptional physical therapy services to patients recovering from surgery, injury, and chronic conditions.',
            'company'  => 'Cleveland Clinic',
            'city'     => 'Cleveland',
            'state'    => 'OH',
            'type'     => 'full-time',
            'specialty'=> 'allied-health',
            'sal_min'  => 75,
            'sal_max'  => 95,
            'featured' => '0',
        ],
        [
            'title'    => 'Radiology Technologist',
            'content'  => 'Perform diagnostic imaging procedures including X-rays, CT scans, and fluoroscopy in a state-of-the-art radiology department.',
            'company'  => 'Johns Hopkins Hospital',
            'city'     => 'Baltimore',
            'state'    => 'MD',
            'type'     => 'full-time',
            'specialty'=> 'allied-health',
            'sal_min'  => 60,
            'sal_max'  => 82,
            'featured' => '0',
        ],
        [
            'title'    => 'Clinical Research Coordinator',
            'content'  => 'Coordinate and manage clinical research studies from protocol development through study completion. Strong organizational skills and attention to regulatory compliance required.',
            'company'  => 'GeniePro Healthcare',
            'city'     => 'Boston',
            'state'    => 'MA',
            'type'     => 'contract',
            'specialty'=> 'pharma',
            'sal_min'  => 70,
            'sal_max'  => 90,
            'featured' => '1',
        ],
        [
            'title'    => 'Healthcare Recruiter',
            'content'  => 'Source, screen, and place qualified healthcare professionals with our partner facilities. Build relationships with candidates and clients to ensure successful placements.',
            'company'  => 'GeniePro Healthcare',
            'city'     => 'Atlanta',
            'state'    => 'GA',
            'type'     => 'full-time',
            'specialty'=> 'nonclinical',
            'sal_min'  => 55,
            'sal_max'  => 75,
            'featured' => '0',
        ],
    ];

    foreach ( $jobs as $job ) {
        $post_id = wp_insert_post( [
            'post_title'   => $job['title'],
            'post_content' => $job['content'],
            'post_status'  => 'publish',
            'post_type'    => 'geniepro_job',
        ] );

        if ( $post_id && ! is_wp_error( $post_id ) ) {
            update_post_meta( $post_id, '_job_company',    $job['company'] );
            update_post_meta( $post_id, '_job_city',       $job['city'] );
            update_post_meta( $post_id, '_job_state',      $job['state'] );
            update_post_meta( $post_id, '_job_type',       $job['type'] );
            update_post_meta( $post_id, '_job_specialty',  $job['specialty'] );
            update_post_meta( $post_id, '_job_salary_min', $job['sal_min'] );
            update_post_meta( $post_id, '_job_salary_max', $job['sal_max'] );
            update_post_meta( $post_id, '_job_featured',   $job['featured'] );
        }
    }
}
