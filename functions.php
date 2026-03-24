<?php
/**
 * GeniePro Healthcare – functions.php
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/* ─────────────────────────────────────────
   Include Core Files
───────────────────────────────────────── */
require_once get_template_directory() . '/inc/cpt-jobs.php';
require_once get_template_directory() . '/inc/applications.php';
require_once get_template_directory() . '/inc/jobs-api.php';

/* ─────────────────────────────────────────
   Theme Setup
───────────────────────────────────────── */
function geniepro_theme_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'custom-logo', [
        'height'      => 50,
        'width'       => 200,
        'flex-height' => true,
        'flex-width'  => true,
    ] );
    add_theme_support( 'html5', [
        'search-form', 'comment-form', 'comment-list', 'gallery', 'caption',
    ] );
    add_theme_support( 'align-wide' );

    register_nav_menus( [
        'primary' => 'Primary Navigation',
        'footer'  => 'Footer Navigation',
    ] );

    load_theme_textdomain( 'geniepro-healthcare', get_template_directory() . '/languages' );
}
add_action( 'after_setup_theme', 'geniepro_theme_setup' );

/* ─────────────────────────────────────────
   Enqueue Scripts & Styles
───────────────────────────────────────── */
function geniepro_enqueue_assets() {
    // Google Fonts – Inter
    wp_enqueue_style(
        'geniepro-google-fonts',
        'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap',
        [],
        null
    );

    // Main stylesheet
    wp_enqueue_style(
        'geniepro-main',
        get_template_directory_uri() . '/assets/css/main.css',
        [ 'geniepro-google-fonts' ],
        '1.0.0'
    );

    // Theme style.css (for WP recognition, minimal)
    wp_enqueue_style( 'geniepro-style', get_stylesheet_uri(), [], '1.0.0' );

    // Main JS
    wp_enqueue_script(
        'geniepro-main',
        get_template_directory_uri() . '/assets/js/main.js',
        [],
        '1.0.0',
        true
    );

    // Localize script
    wp_localize_script( 'geniepro-main', 'GeniePro', [
        'rest_url'  => esc_url_raw( rest_url( 'geniepro/v1/' ) ),
        'nonce'     => wp_create_nonce( 'wp_rest' ),
        'site_url'  => home_url(),
        'theme_url' => get_template_directory_uri(),
    ] );
}
add_action( 'wp_enqueue_scripts', 'geniepro_enqueue_assets' );

/* ─────────────────────────────────────────
   Remove Unnecessary Default WP Styles
───────────────────────────────────────── */
function geniepro_dequeue_defaults() {
    wp_dequeue_style( 'wp-block-library' );
    wp_dequeue_style( 'wp-block-library-theme' );
    wp_dequeue_style( 'wc-block-style' );
    wp_dequeue_style( 'classic-theme-styles' );
    wp_dequeue_style( 'global-styles' );
}
add_action( 'wp_enqueue_scripts', 'geniepro_dequeue_defaults', 100 );

/* ─────────────────────────────────────────
   REST API: Allow CORS for local dev
───────────────────────────────────────── */
function geniepro_rest_cors( $value ) {
    return $value;
}
add_filter( 'rest_pre_serve_request', 'geniepro_rest_cors' );

/* ─────────────────────────────────────────
   Custom image sizes
───────────────────────────────────────── */
add_image_size( 'geniepro-specialty', 600, 400, true );
add_image_size( 'geniepro-hero',      900, 700, false );
add_image_size( 'geniepro-card',      400, 300, true );

/* ─────────────────────────────────────────
   Activation Hook: seed jobs, create tables
───────────────────────────────────────── */
function geniepro_activate_theme() {
    geniepro_seed_jobs();
    geniepro_create_referral_table();
    flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'geniepro_activate_theme' );

// Also run on init the first time (for cases where hook isn't called)
function geniepro_maybe_seed() {
    if ( ! get_option( 'geniepro_seeded' ) ) {
        geniepro_seed_jobs();
        geniepro_create_referral_table();
        update_option( 'geniepro_seeded', 1 );
        flush_rewrite_rules();
    }
}
add_action( 'after_switch_theme', 'geniepro_maybe_seed' );

/* ─────────────────────────────────────────
   Allow SVG uploads (admin only)
───────────────────────────────────────── */
function geniepro_allow_svg( $mimes ) {
    if ( current_user_can( 'manage_options' ) ) {
        $mimes['svg'] = 'image/svg+xml';
    }
    return $mimes;
}
add_filter( 'upload_mimes', 'geniepro_allow_svg' );

/* ─────────────────────────────────────────
   Customizer Settings
───────────────────────────────────────── */
function geniepro_customizer( $wp_customize ) {
    // Contact Info Section
    $wp_customize->add_section( 'geniepro_contact', [
        'title'    => 'GeniePro Contact Info',
        'priority' => 30,
    ] );

    $contact_fields = [
        'geniepro_email'    => [ 'label' => 'Contact Email',   'default' => 'hiring@genieprohealthcare.com' ],
        'geniepro_phone'    => [ 'label' => 'Contact Phone',   'default' => '(470) 297-2727' ],
        'geniepro_location' => [ 'label' => 'Office Location', 'default' => 'Alpharetta, GA' ],
    ];

    foreach ( $contact_fields as $id => $field ) {
        $wp_customize->add_setting( $id, [ 'default' => $field['default'], 'sanitize_callback' => 'sanitize_text_field' ] );
        $wp_customize->add_control( $id, [
            'label'   => $field['label'],
            'section' => 'geniepro_contact',
            'type'    => 'text',
        ] );
    }
}
add_action( 'customize_register', 'geniepro_customizer' );

/* ─────────────────────────────────────────
   Helper: Get Contact Info
───────────────────────────────────────── */
function geniepro_get_email()    { return get_theme_mod( 'geniepro_email',    'hiring@genieprohealthcare.com' ); }
function geniepro_get_phone()    { return get_theme_mod( 'geniepro_phone',    '(470) 297-2727' ); }
function geniepro_get_location() { return get_theme_mod( 'geniepro_location', 'Alpharetta, GA' ); }

/* ─────────────────────────────────────────
   Helper: Specialty Label
───────────────────────────────────────── */
function geniepro_specialty_label( $slug ) {
    $map = [
        'nursing'      => 'Nursing',
        'allied-health'=> 'Allied Health',
        'nonclinical'  => 'Nonclinical',
        'pharma'       => 'Pharma',
    ];
    return $map[ $slug ] ?? ucfirst( str_replace( '-', ' ', $slug ) );
}

/* ─────────────────────────────────────────
   Helper: Job Type Label
───────────────────────────────────────── */
function geniepro_type_label( $slug ) {
    $map = [
        'full-time' => 'Full-Time',
        'part-time' => 'Part-Time',
        'contract'  => 'Contract',
        'travel'    => 'Travel',
        'per-diem'  => 'Per Diem',
    ];
    return $map[ $slug ] ?? ucfirst( $slug );
}

/* ─────────────────────────────────────────
   Helper: Time Since
───────────────────────────────────────── */
function geniepro_time_since( $post_id ) {
    $diff = time() - get_post_time( 'U', false, $post_id );
    if ( $diff < 86400 )      return 'Today';
    if ( $diff < 172800 )     return '1 day ago';
    if ( $diff < 604800 )     return intval( $diff / 86400 ) . ' days ago';
    if ( $diff < 2592000 )    return intval( $diff / 604800 ) . ' weeks ago';
    return get_the_date( 'M j, Y', $post_id );
}

/* ─────────────────────────────────────────
   Excerpt length
───────────────────────────────────────── */
add_filter( 'excerpt_length', function() { return 25; } );

/* ─────────────────────────────────────────
   Add nonce to REST requests from frontend
───────────────────────────────────────── */
add_filter( 'rest_authentication_errors', function( $result ) {
    if ( ! empty( $result ) ) return $result;
    if ( ! is_user_logged_in() ) return $result;
    return $result;
} );

/* ─────────────────────────────────────────
   Page templates list for Appearance > Menus
───────────────────────────────────────── */
function geniepro_page_templates( $templates ) {
    $templates['page-careers.php']             = 'Find Jobs';
    $templates['page-about.php']               = 'About Us';
    $templates['page-contact.php']             = 'Contact Us';
    $templates['page-refer.php']               = 'Refer a Friend';
    $templates['page-privacy-policy.php']      = 'Privacy Policy';
    $templates['page-terms-and-conditions.php']= 'Terms & Conditions';
    return $templates;
}
add_filter( 'theme_page_templates', 'geniepro_page_templates' );
