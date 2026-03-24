<?php
/**
 * REST API Endpoints for GeniePro Healthcare
 */

if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'rest_api_init', 'geniepro_register_rest_routes' );

function geniepro_register_rest_routes() {
    // GET  /wp-json/geniepro/v1/jobs
    register_rest_route( 'geniepro/v1', '/jobs', [
        'methods'             => 'GET',
        'callback'            => 'geniepro_get_jobs',
        'permission_callback' => '__return_true',
        'args'                => [
            'specialty'  => [ 'sanitize_callback' => 'sanitize_text_field' ],
            'type'       => [ 'sanitize_callback' => 'sanitize_text_field' ],
            'search'     => [ 'sanitize_callback' => 'sanitize_text_field' ],
            'location'   => [ 'sanitize_callback' => 'sanitize_text_field' ],
            'min_salary' => [ 'sanitize_callback' => 'absint' ],
            'limit'      => [ 'sanitize_callback' => 'absint', 'default' => 6 ],
            'offset'     => [ 'sanitize_callback' => 'absint', 'default' => 0 ],
            'featured'   => [ 'sanitize_callback' => 'sanitize_text_field' ],
        ],
    ] );

    // GET  /wp-json/geniepro/v1/jobs/{id}
    register_rest_route( 'geniepro/v1', '/jobs/(?P<id>\d+)', [
        'methods'             => 'GET',
        'callback'            => 'geniepro_get_single_job',
        'permission_callback' => '__return_true',
        'args'                => [
            'id' => [ 'validate_callback' => function( $p ) { return is_numeric( $p ); } ],
        ],
    ] );

    // POST /wp-json/geniepro/v1/apply
    register_rest_route( 'geniepro/v1', '/apply', [
        'methods'             => 'POST',
        'callback'            => 'geniepro_handle_application',
        'permission_callback' => '__return_true',
    ] );

    // POST /wp-json/geniepro/v1/reviews
    register_rest_route( 'geniepro/v1', '/reviews', [
        'methods'             => 'POST',
        'callback'            => 'geniepro_submit_review',
        'permission_callback' => '__return_true',
    ] );

    // GET  /wp-json/geniepro/v1/reviews
    register_rest_route( 'geniepro/v1', '/reviews', [
        'methods'             => 'GET',
        'callback'            => 'geniepro_get_reviews',
        'permission_callback' => '__return_true',
    ] );

    // POST /wp-json/geniepro/v1/refer
    register_rest_route( 'geniepro/v1', '/refer', [
        'methods'             => 'POST',
        'callback'            => 'geniepro_handle_referral',
        'permission_callback' => '__return_true',
    ] );

    register_rest_route( 'geniepro/v1', '/contact', [
        'methods'             => 'POST',
        'callback'            => 'geniepro_handle_contact',
        'permission_callback' => '__return_true',
    ] );
}

/* ─────────────────────────────────────────
   Helper: Format Job
───────────────────────────────────────── */
function geniepro_format_job( $post ) {
    $sal_min = (int) get_post_meta( $post->ID, '_job_salary_min', true );
    $sal_max = (int) get_post_meta( $post->ID, '_job_salary_max', true );

    return [
        'id'          => $post->ID,
        'title'       => $post->post_title,
        'description' => wp_strip_all_tags( $post->post_content ),
        'excerpt'     => wp_trim_words( $post->post_content, 30 ),
        'company'     => get_post_meta( $post->ID, '_job_company', true ),
        'city'        => get_post_meta( $post->ID, '_job_city', true ),
        'state'       => get_post_meta( $post->ID, '_job_state', true ),
        'type'        => get_post_meta( $post->ID, '_job_type', true ),
        'specialty'   => get_post_meta( $post->ID, '_job_specialty', true ),
        'salary_min'  => $sal_min,
        'salary_max'  => $sal_max,
        'salary_label'=> $sal_min && $sal_max ? '$' . $sal_min . 'k – $' . $sal_max . 'k' : '',
        'featured'    => get_post_meta( $post->ID, '_job_featured', true ) === '1',
        'posted_date' => get_the_date( 'F j, Y', $post ),
        'permalink'   => get_permalink( $post->ID ),
    ];
}

/* ─────────────────────────────────────────
   GET /jobs
───────────────────────────────────────── */
function geniepro_get_jobs( WP_REST_Request $request ) {
    $specialty  = $request->get_param( 'specialty' );
    $type       = $request->get_param( 'type' );
    $search     = $request->get_param( 'search' );
    $location   = $request->get_param( 'location' );
    $min_salary = $request->get_param( 'min_salary' );
    $limit      = min( $request->get_param( 'limit' ), 50 );
    $offset     = $request->get_param( 'offset' );
    $featured   = $request->get_param( 'featured' );

    $args = [
        'post_type'      => 'geniepro_job',
        'post_status'    => 'publish',
        'posts_per_page' => $limit,
        'offset'         => $offset,
        'orderby'        => 'date',
        'order'          => 'DESC',
        'meta_query'     => [ 'relation' => 'AND' ],
    ];

    if ( $search ) {
        $args['s'] = $search;
    }

    if ( $specialty ) {
        $args['meta_query'][] = [
            'key'     => '_job_specialty',
            'value'   => $specialty,
            'compare' => '=',
        ];
    }

    if ( $type ) {
        $args['meta_query'][] = [
            'key'     => '_job_type',
            'value'   => $type,
            'compare' => '=',
        ];
    }

    if ( $min_salary ) {
        $args['meta_query'][] = [
            'key'     => '_job_salary_min',
            'value'   => $min_salary,
            'compare' => '>=',
            'type'    => 'NUMERIC',
        ];
    }

    if ( $featured === '1' ) {
        $args['meta_query'][] = [
            'key'   => '_job_featured',
            'value' => '1',
        ];
    }

    if ( $location ) {
        $args['meta_query'][] = [
            'relation' => 'OR',
            [
                'key'     => '_job_city',
                'value'   => $location,
                'compare' => 'LIKE',
            ],
            [
                'key'     => '_job_state',
                'value'   => $location,
                'compare' => 'LIKE',
            ],
        ];
    }

    $query = new WP_Query( $args );

    // Count without offset
    $count_args              = $args;
    $count_args['posts_per_page'] = -1;
    $count_args['offset']    = 0;
    $count_args['fields']    = 'ids';
    $count_query             = new WP_Query( $count_args );
    $total                   = $count_query->found_posts;

    $jobs = [];
    foreach ( $query->posts as $post ) {
        $jobs[] = geniepro_format_job( $post );
    }

    return new WP_REST_Response( [
        'jobs'  => $jobs,
        'total' => $total,
        'limit' => $limit,
        'offset'=> $offset,
    ], 200 );
}

/* ─────────────────────────────────────────
   GET /jobs/{id}
───────────────────────────────────────── */
function geniepro_get_single_job( WP_REST_Request $request ) {
    $id   = (int) $request->get_param( 'id' );
    $post = get_post( $id );

    if ( ! $post || $post->post_type !== 'geniepro_job' || $post->post_status !== 'publish' ) {
        return new WP_REST_Response( [ 'error' => 'Job not found' ], 404 );
    }

    return new WP_REST_Response( geniepro_format_job( $post ), 200 );
}

/* ─────────────────────────────────────────
   POST /apply
───────────────────────────────────────── */
function geniepro_handle_application( WP_REST_Request $request ) {
    $params = $request->get_json_params();
    if ( ! $params ) {
        $params = $request->get_body_params();
    }

    // Support both 'first_name'+'last_name' (new form) and legacy 'name' field
    $first_name = sanitize_text_field( $params['first_name'] ?? '' );
    $last_name  = sanitize_text_field( $params['last_name']  ?? '' );
    $name       = trim( $first_name . ' ' . $last_name );
    if ( ! $name ) {
        $name = sanitize_text_field( $params['name'] ?? '' );
    }

    $email = sanitize_email( $params['email'] ?? '' );
    $phone = sanitize_text_field( $params['phone'] ?? '' );

    if ( ! $name ) {
        return new WP_REST_Response( [ 'error' => 'Name is required.' ], 400 );
    }
    if ( ! $email ) {
        return new WP_REST_Response( [ 'error' => 'Email is required.' ], 400 );
    }
    if ( ! $phone ) {
        return new WP_REST_Response( [ 'error' => 'Phone number is required.' ], 400 );
    }
    if ( ! is_email( $email ) ) {
        return new WP_REST_Response( [ 'error' => 'Invalid email address.' ], 400 );
    }

    $job_id           = absint( $params['job_id'] ?? 0 );
    $specialty        = sanitize_text_field( $params['specialty']        ?? '' );
    $profession       = sanitize_text_field( $params['profession']       ?? '' );
    $experience       = absint( $params['experience'] ?? 0 );
    $availability     = sanitize_text_field( $params['availability']     ?? '' );
    $cover_letter     = sanitize_textarea_field( $params['cover_letter'] ?? '' );
    $password         = $params['password'] ?? '';
    $licensed_states  = sanitize_text_field( $params['licensed_states']  ?? '[]' );
    $preferred_states = sanitize_text_field( $params['preferred_states'] ?? '[]' );
    $compact_license  = ! empty( $params['compact_license'] ) ? '1' : '0';
    $sms_consent      = ! empty( $params['sms_consent'] )     ? '1' : '0';

    // Validate licensed_states is valid JSON
    $ls_decoded = json_decode( $licensed_states, true );
    if ( ! is_array( $ls_decoded ) ) {
        $licensed_states = '[]';
    }

    // Create or get WP user
    $user_id = null;
    if ( ! email_exists( $email ) && ! empty( $password ) && strlen( $password ) >= 8 ) {
        $username = sanitize_user( strtolower( str_replace( ' ', '.', $name ) ) );
        $username = $username ?: substr( md5( $email ), 0, 10 );
        $base_username = $username;
        $suffix = 1;
        while ( username_exists( $username ) ) {
            $username = $base_username . $suffix;
            $suffix++;
        }
        $user_id = wp_create_user( $username, $password, $email );
        if ( ! is_wp_error( $user_id ) ) {
            wp_update_user( [ 'ID' => $user_id, 'display_name' => $name, 'role' => 'subscriber' ] );
        }
    }

    $job_title = $job_id ? get_the_title( $job_id ) : sanitize_text_field( $params['position'] ?? 'General Application' );

    // Create application CPT
    $app_id = wp_insert_post( [
        'post_title'  => $name . ' – ' . $job_title,
        'post_type'   => 'geniepro_application',
        'post_status' => 'publish',
        'post_author' => $user_id ?? 1,
    ] );

    if ( is_wp_error( $app_id ) ) {
        return new WP_REST_Response( [ 'error' => 'Failed to submit application.' ], 500 );
    }

    update_post_meta( $app_id, '_application_job_id',        $job_id );
    update_post_meta( $app_id, '_application_name',          $name );
    update_post_meta( $app_id, '_application_first_name',    $first_name );
    update_post_meta( $app_id, '_application_last_name',     $last_name );
    update_post_meta( $app_id, '_application_email',         $email );
    update_post_meta( $app_id, '_application_phone',         $phone );
    update_post_meta( $app_id, '_application_profession',    $profession );
    update_post_meta( $app_id, '_application_specialty',     $specialty );
    update_post_meta( $app_id, '_application_experience',    $experience );
    update_post_meta( $app_id, '_application_availability',  $availability );
    update_post_meta( $app_id, '_application_cover_letter',  $cover_letter );
    update_post_meta( $app_id, '_application_licensed_states',  $licensed_states );
    update_post_meta( $app_id, '_application_preferred_states', $preferred_states );
    update_post_meta( $app_id, '_application_compact_license',  $compact_license );
    update_post_meta( $app_id, '_application_sms_consent',      $sms_consent );
    update_post_meta( $app_id, '_application_status',           'pending' );

    // Handle resume upload
    if ( ! empty( $_FILES['resume'] ) && ! empty( $_FILES['resume']['name'] ) ) {
        require_once ABSPATH . 'wp-admin/includes/file.php';
        require_once ABSPATH . 'wp-admin/includes/media.php';
        require_once ABSPATH . 'wp-admin/includes/image.php';
        $attachment_id = media_handle_upload( 'resume', $app_id );
        if ( ! is_wp_error( $attachment_id ) ) {
            update_post_meta( $app_id, '_application_resume_url', wp_get_attachment_url( $attachment_id ) );
            update_post_meta( $app_id, '_application_resume_id',  $attachment_id );
        }
    }

    // Handle certificate uploads (multiple files under certificates[])
    if ( ! empty( $_FILES['certificates'] ) ) {
        require_once ABSPATH . 'wp-admin/includes/file.php';
        require_once ABSPATH . 'wp-admin/includes/media.php';
        require_once ABSPATH . 'wp-admin/includes/image.php';

        $cert_ids = [];
        // Reformat the $_FILES array for multiple uploads
        $file_count = is_array( $_FILES['certificates']['name'] ) ? count( $_FILES['certificates']['name'] ) : 1;
        for ( $i = 0; $i < min( $file_count, 5 ); $i++ ) {
            if ( is_array( $_FILES['certificates']['name'] ) ) {
                $_FILES['cert_single'] = [
                    'name'     => $_FILES['certificates']['name'][ $i ],
                    'type'     => $_FILES['certificates']['type'][ $i ],
                    'tmp_name' => $_FILES['certificates']['tmp_name'][ $i ],
                    'error'    => $_FILES['certificates']['error'][ $i ],
                    'size'     => $_FILES['certificates']['size'][ $i ],
                ];
            } else {
                $_FILES['cert_single'] = $_FILES['certificates'];
            }
            $cert_id = media_handle_upload( 'cert_single', $app_id );
            if ( ! is_wp_error( $cert_id ) ) {
                $cert_ids[] = $cert_id;
            }
        }
        if ( $cert_ids ) {
            update_post_meta( $app_id, '_application_certificate_ids', wp_json_encode( $cert_ids ) );
        }
    }

    // Confirmation email to applicant
    $subject = 'Application Received – ' . $job_title;
    $message = "Hi {$name},\n\nThank you for applying for the position of {$job_title} with GeniePro Healthcare.\n\n"
             . "We have received your application and will review it shortly. Our team will be in touch with you within 48 hours.\n\n"
             . "Best regards,\nGeniePro Healthcare Team\nhiring@genieprohealthcare.com\n(470) 297-2727";
    wp_mail( $email, $subject, $message );

    // Admin notification
    $ls_display     = implode( ', ', json_decode( $licensed_states, true ) ?: [] );
    $admin_email    = get_option( 'admin_email' );
    $admin_subject  = 'New Application: ' . $name . ' for ' . $job_title;
    $admin_message  = "New job application received.\n\n"
                    . "Applicant: {$name}\nEmail: {$email}\nPhone: {$phone}\n"
                    . "Position: {$job_title}\nProfession: {$profession}\nSpecialty: {$specialty}\n"
                    . "Experience: {$experience} years\nLicensed States: {$ls_display}\n"
                    . "SMS Consent: " . ( $sms_consent ? 'Yes' : 'No' ) . "\n\n"
                    . "View: " . admin_url( 'post.php?post=' . $app_id . '&action=edit' );
    wp_mail( $admin_email, $admin_subject, $admin_message );

    return new WP_REST_Response( [
        'success' => true,
        'message' => 'Application submitted successfully! We\'ll be in touch within 48 hours.',
        'app_id'  => $app_id,
    ], 201 );
}

/* ─────────────────────────────────────────
   POST /reviews
───────────────────────────────────────── */
function geniepro_submit_review( WP_REST_Request $request ) {
    $params = $request->get_json_params();
    if ( ! $params ) $params = $request->get_body_params();

    $name   = sanitize_text_field( $params['name'] ?? '' );
    $role   = sanitize_text_field( $params['role'] ?? '' );
    $rating = absint( $params['rating'] ?? 5 );
    $review = sanitize_textarea_field( $params['review'] ?? '' );

    if ( ! $name || ! $review ) {
        return new WP_REST_Response( [ 'error' => 'Name and review are required.' ], 400 );
    }

    $rating = max( 1, min( 5, $rating ) );
    $review = mb_substr( $review, 0, 300 );

    // Get home page ID
    $home_id = get_option( 'page_on_front' );
    $post_id = $home_id ?: get_posts( [ 'post_type' => 'page', 'numberposts' => 1, 'fields' => 'ids' ] )[0] ?? 1;

    $comment_id = wp_insert_comment( [
        'comment_post_ID'      => $post_id,
        'comment_author'       => $name,
        'comment_author_email' => sanitize_email( $params['email'] ?? 'noreply@example.com' ),
        'comment_content'      => $review,
        'comment_type'         => 'geniepro_review',
        'comment_approved'     => 0, // pending
        'comment_meta'         => [
            'rating' => $rating,
            'role'   => $role,
        ],
    ] );

    if ( ! $comment_id ) {
        return new WP_REST_Response( [ 'error' => 'Failed to submit review.' ], 500 );
    }

    return new WP_REST_Response( [
        'success' => true,
        'message' => 'Thank you for your review! It will appear after approval.',
    ], 201 );
}

/* ─────────────────────────────────────────
   GET /reviews
───────────────────────────────────────── */
function geniepro_get_reviews( WP_REST_Request $request ) {
    $comments = get_comments( [
        'type'    => 'geniepro_review',
        'status'  => 'approve',
        'number'  => 20,
        'orderby' => 'comment_date',
        'order'   => 'DESC',
    ] );

    $reviews = [];
    foreach ( $comments as $c ) {
        $reviews[] = [
            'id'     => $c->comment_ID,
            'name'   => $c->comment_author,
            'role'   => get_comment_meta( $c->comment_ID, 'role', true ),
            'rating' => (int) get_comment_meta( $c->comment_ID, 'rating', true ),
            'review' => $c->comment_content,
            'date'   => mysql2date( 'F Y', $c->comment_date ),
        ];
    }

    return new WP_REST_Response( $reviews, 200 );
}

/* ─────────────────────────────────────────
   POST /refer — Referral table setup
───────────────────────────────────────── */
function geniepro_create_referral_table() {
    global $wpdb;
    $table   = $wpdb->prefix . 'geniepro_referrals';
    $charset = $wpdb->get_charset_collate();

    $sql = "CREATE TABLE IF NOT EXISTS {$table} (
        id         BIGINT(20) NOT NULL AUTO_INCREMENT,
        referrer   VARCHAR(255) NOT NULL,
        referee    VARCHAR(255) NOT NULL,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (id)
    ) {$charset};";

    require_once ABSPATH . 'wp-admin/includes/upgrade.php';
    dbDelta( $sql );
}

function geniepro_handle_referral( WP_REST_Request $request ) {
    global $wpdb;

    $params       = $request->get_json_params();
    if ( ! $params ) $params = $request->get_body_params();

    $referrer = sanitize_email( $params['referrer'] ?? '' );
    $referee  = sanitize_email( $params['referee'] ?? '' );

    if ( ! is_email( $referrer ) || ! is_email( $referee ) ) {
        return new WP_REST_Response( [ 'error' => 'Valid referrer and referee emails are required.' ], 400 );
    }

    if ( $referrer === $referee ) {
        return new WP_REST_Response( [ 'error' => 'You cannot refer yourself.' ], 400 );
    }

    $table = $wpdb->prefix . 'geniepro_referrals';
    $wpdb->insert( $table, [
        'referrer'   => $referrer,
        'referee'    => $referee,
        'created_at' => current_time( 'mysql' ),
    ] );

    $site_name = get_bloginfo( 'name' );
    $careers_url = home_url( '/careers' );

    // Email to referee
    $subject = "You've been referred to GeniePro Healthcare!";
    $message = "Hi there,\n\nYou've been referred by {$referrer} to explore healthcare career opportunities at GeniePro Healthcare.\n\n"
             . "Browse open roles and apply today:\n{$careers_url}\n\n"
             . "Best regards,\n{$site_name} Team\nhiring@genieprohealthcare.com";
    wp_mail( $referee, $subject, $message );

    return new WP_REST_Response( [
        'success' => true,
        'message' => 'Invite sent successfully!',
    ], 201 );
}

/* ─────────────────────────────────────────
   Contact Form Handler
───────────────────────────────────────── */
function geniepro_handle_contact( WP_REST_Request $request ) {
    $name    = sanitize_text_field( $request->get_param( 'name' ) );
    $email   = sanitize_email( $request->get_param( 'email' ) );
    $message = sanitize_textarea_field( $request->get_param( 'message' ) );

    if ( empty( $name ) || empty( $email ) || empty( $message ) ) {
        return new WP_Error( 'missing_fields', 'Name, email, and message are required.', [ 'status' => 400 ] );
    }

    if ( ! is_email( $email ) ) {
        return new WP_Error( 'invalid_email', 'Please provide a valid email address.', [ 'status' => 400 ] );
    }

    $to      = 'info@genieprohealthcare.com';
    $subject = '[GeniePro] New Contact Message from ' . $name;
    $body    = "Name: {$name}\nEmail: {$email}\n\nMessage:\n{$message}";
    $headers = [ 'Content-Type: text/plain; charset=UTF-8', 'Reply-To: ' . $name . ' <' . $email . '>' ];

    $sent = wp_mail( $to, $subject, $body, $headers );

    if ( ! $sent ) {
        return new WP_Error( 'mail_failed', 'Failed to send message. Please try again.', [ 'status' => 500 ] );
    }

    return new WP_REST_Response( [ 'success' => true ], 200 );
}
