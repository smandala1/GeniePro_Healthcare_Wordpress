<?php
/**
 * Single Job Template
 */
get_header();

if ( ! have_posts() ) {
    wp_redirect( home_url( '/careers/' ) );
    exit;
}

the_post();

$job_id    = get_the_ID();
$company   = get_post_meta( $job_id, '_job_company', true );
$city      = get_post_meta( $job_id, '_job_city', true );
$state     = get_post_meta( $job_id, '_job_state', true );
$type      = get_post_meta( $job_id, '_job_type', true );
$specialty = get_post_meta( $job_id, '_job_specialty', true );
$sal_min   = get_post_meta( $job_id, '_job_salary_min', true );
$sal_max   = get_post_meta( $job_id, '_job_salary_max', true );
$featured  = get_post_meta( $job_id, '_job_featured', true );
$location  = trim( $city . ', ' . $state, ', ' );
?>

<main id="main-content">

    <!-- Breadcrumb -->
    <div class="breadcrumb-bar">
        <div class="container">
            <nav class="breadcrumb" aria-label="Breadcrumb">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a>
                <span aria-hidden="true"> / </span>
                <a href="<?php echo esc_url( home_url( '/careers/' ) ); ?>">Find Jobs</a>
                <span aria-hidden="true"> / </span>
                <span aria-current="page"><?php the_title(); ?></span>
            </nav>
        </div>
    </div>

    <div class="single-job-wrap section-pad">
        <div class="container">
            <div class="single-job-layout">

                <!-- Main Content -->
                <div class="single-job-main">
                    <div class="single-job-card">
                        <!-- Job Header -->
                        <div class="job-detail-header">
                            <div class="job-badges">
                                <?php if ( $specialty ) : ?>
                                    <span class="badge badge-specialty badge-<?php echo esc_attr( $specialty ); ?>"><?php echo esc_html( geniepro_specialty_label( $specialty ) ); ?></span>
                                <?php endif; ?>
                                <?php if ( $featured === '1' ) : ?>
                                    <span class="badge badge-featured">Featured</span>
                                <?php endif; ?>
                                <?php if ( $type ) : ?>
                                    <span class="badge badge-type"><?php echo esc_html( geniepro_type_label( $type ) ); ?></span>
                                <?php endif; ?>
                            </div>
                            <h1 class="job-detail-title"><?php the_title(); ?></h1>

                            <div class="job-detail-meta">
                                <?php if ( $company ) : ?>
                                <div class="job-meta-item">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
                                    <span><?php echo esc_html( $company ); ?></span>
                                </div>
                                <?php endif; ?>
                                <?php if ( $location ) : ?>
                                <div class="job-meta-item">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                                    <span><?php echo esc_html( $location ); ?></span>
                                </div>
                                <?php endif; ?>
                                <div class="job-meta-item">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                    <span>Posted <?php echo esc_html( geniepro_time_since( $job_id ) ); ?></span>
                                </div>
                                <?php if ( $sal_min && $sal_max ) : ?>
                                <div class="job-meta-item job-salary">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                                    <span>$<?php echo esc_html( $sal_min ); ?>k – $<?php echo esc_html( $sal_max ); ?>k / year</span>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Job Description -->
                        <div class="job-description">
                            <h2>Job Description</h2>
                            <div class="job-content">
                                <?php the_content(); ?>
                            </div>
                        </div>

                        <!-- Responsibilities (placeholder if no content) -->
                        <?php if ( ! get_the_content() ) : ?>
                        <div class="job-description">
                            <h2>About This Role</h2>
                            <p>Join our team and make a difference in patient care. This position offers an excellent opportunity to work with a dedicated healthcare team in a supportive environment.</p>
                            <h3>Key Responsibilities</h3>
                            <ul>
                                <li>Provide exceptional patient care in accordance with clinical standards</li>
                                <li>Collaborate with interdisciplinary care teams</li>
                                <li>Maintain accurate and timely documentation</li>
                                <li>Adhere to all regulatory and compliance requirements</li>
                                <li>Participate in quality improvement initiatives</li>
                            </ul>
                            <h3>Requirements</h3>
                            <ul>
                                <li>Active state licensure / relevant certification</li>
                                <li>Minimum 1 year of clinical experience</li>
                                <li>Strong communication and interpersonal skills</li>
                                <li>Ability to work in a fast-paced environment</li>
                            </ul>
                        </div>
                        <?php endif; ?>
                    </div>

                    <!-- Back Link -->
                    <div class="single-job-back">
                        <a href="<?php echo esc_url( home_url( '/careers/' ) ); ?>" class="btn btn-ghost">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"/></svg>
                            Back to All Jobs
                        </a>
                    </div>
                </div>

                <!-- Sidebar -->
                <aside class="single-job-sidebar">
                    <div class="apply-sidebar-card">
                        <h3>Apply for This Role</h3>
                        <?php if ( $sal_min && $sal_max ) : ?>
                        <div class="sidebar-salary">
                            <strong>$<?php echo esc_html( $sal_min ); ?>k – $<?php echo esc_html( $sal_max ); ?>k</strong>
                            <span>per year</span>
                        </div>
                        <?php endif; ?>
                        <button type="button" class="btn btn-gradient btn-full btn-lg apply-now-btn mt-4"
                            data-job-id="<?php echo esc_attr( $job_id ); ?>"
                            data-job-title="<?php the_title_attribute(); ?>"
                            data-specialty="<?php echo esc_attr( $specialty ); ?>"
                            data-company="<?php echo esc_attr( $company ); ?>">
                            Apply Now
                        </button>
                        <p class="apply-note">Quick application — takes under 30 seconds</p>
                    </div>

                    <div class="job-summary-card">
                        <h4>Job Summary</h4>
                        <ul class="summary-list">
                            <?php if ( $company ) : ?>
                            <li>
                                <span>Company</span>
                                <strong><?php echo esc_html( $company ); ?></strong>
                            </li>
                            <?php endif; ?>
                            <?php if ( $location ) : ?>
                            <li>
                                <span>Location</span>
                                <strong><?php echo esc_html( $location ); ?></strong>
                            </li>
                            <?php endif; ?>
                            <?php if ( $type ) : ?>
                            <li>
                                <span>Type</span>
                                <strong><?php echo esc_html( geniepro_type_label( $type ) ); ?></strong>
                            </li>
                            <?php endif; ?>
                            <?php if ( $specialty ) : ?>
                            <li>
                                <span>Specialty</span>
                                <strong><?php echo esc_html( geniepro_specialty_label( $specialty ) ); ?></strong>
                            </li>
                            <?php endif; ?>
                            <li>
                                <span>Posted</span>
                                <strong><?php echo esc_html( geniepro_time_since( $job_id ) ); ?></strong>
                            </li>
                        </ul>
                    </div>

                    <div class="contact-recruiter-card">
                        <h4>Have Questions?</h4>
                        <p>Talk to our healthcare recruiting team</p>
                        <a href="mailto:<?php echo esc_attr( geniepro_get_email() ); ?>" class="btn btn-outline btn-full">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                            Contact Us
                        </a>
                    </div>
                </aside>
            </div>
        </div>
    </div>

    <!-- Similar Jobs -->
    <?php
    $similar = get_posts( [
        'post_type'      => 'geniepro_job',
        'post_status'    => 'publish',
        'numberposts'    => 3,
        'post__not_in'   => [ $job_id ],
        'meta_query'     => [
            [ 'key' => '_job_specialty', 'value' => $specialty, 'compare' => '=' ],
        ],
    ] );
    if ( ! $similar ) {
        $similar = get_posts( [
            'post_type'    => 'geniepro_job',
            'post_status'  => 'publish',
            'numberposts'  => 3,
            'post__not_in' => [ $job_id ],
        ] );
    }

    if ( $similar ) : ?>
    <section class="similar-jobs-section bg-light section-pad">
        <div class="container">
            <h2 class="section-title">Similar Opportunities</h2>
            <div class="jobs-grid">
                <?php foreach ( $similar as $s_job ) :
                    $s_company   = get_post_meta( $s_job->ID, '_job_company', true );
                    $s_city      = get_post_meta( $s_job->ID, '_job_city', true );
                    $s_state     = get_post_meta( $s_job->ID, '_job_state', true );
                    $s_type      = get_post_meta( $s_job->ID, '_job_type', true );
                    $s_specialty = get_post_meta( $s_job->ID, '_job_specialty', true );
                    $s_sal_min   = get_post_meta( $s_job->ID, '_job_salary_min', true );
                    $s_sal_max   = get_post_meta( $s_job->ID, '_job_salary_max', true );
                    $s_featured  = get_post_meta( $s_job->ID, '_job_featured', true );
                    $s_location  = trim( $s_city . ', ' . $s_state, ', ' );
                ?>
                <div class="job-card" data-job-id="<?php echo esc_attr( $s_job->ID ); ?>">
                    <div class="job-card-header">
                        <span class="badge badge-specialty badge-<?php echo esc_attr( $s_specialty ); ?>"><?php echo esc_html( geniepro_specialty_label( $s_specialty ) ); ?></span>
                        <?php if ( $s_featured === '1' ) : ?>
                            <span class="badge badge-featured">Featured</span>
                        <?php endif; ?>
                    </div>
                    <h3 class="job-title"><?php echo esc_html( $s_job->post_title ); ?></h3>
                    <div class="job-meta">
                        <?php if ( $s_company ) : ?>
                        <div class="job-meta-item">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
                            <?php echo esc_html( $s_company ); ?>
                        </div>
                        <?php endif; ?>
                        <?php if ( $s_location ) : ?>
                        <div class="job-meta-item">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                            <?php echo esc_html( $s_location ); ?>
                        </div>
                        <?php endif; ?>
                        <?php if ( $s_sal_min && $s_sal_max ) : ?>
                        <div class="job-meta-item job-salary">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                            $<?php echo esc_html( $s_sal_min ); ?>k – $<?php echo esc_html( $s_sal_max ); ?>k
                        </div>
                        <?php endif; ?>
                    </div>
                    <div class="job-footer">
                        <span class="job-date"><?php echo esc_html( geniepro_time_since( $s_job->ID ) ); ?></span>
                        <div class="job-actions">
                            <a href="<?php echo esc_url( get_permalink( $s_job->ID ) ); ?>" class="btn btn-sm btn-ghost">View</a>
                            <button type="button" class="btn btn-sm btn-gradient apply-now-btn"
                                data-job-id="<?php echo esc_attr( $s_job->ID ); ?>"
                                data-job-title="<?php echo esc_attr( $s_job->post_title ); ?>"
                                data-specialty="<?php echo esc_attr( $s_specialty ); ?>">
                                Apply Now
                            </button>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

</main>

<?php get_footer(); ?>
