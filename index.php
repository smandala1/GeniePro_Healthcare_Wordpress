<?php
/**
 * Home Page Template – GeniePro Healthcare
 */
get_header();
?>

<!-- ═══════════════════════════════════════
     SECTION 1: HERO
═══════════════════════════════════════ -->
<section class="hero-section" id="hero">
    <div class="container">
        <div class="hero-inner">

            <!-- Hero Left -->
            <div class="hero-content" data-animate="fade-up">
                <div class="hero-badge">
                    <span class="badge-dot"></span>
                    Trusted Healthcare Staffing
                </div>

                <h1 class="hero-title">Find Your Next Healthcare Career Opportunity</h1>

                <p class="hero-sub">
                    Connecting nurses, allied health, and medical professionals
                    with top healthcare facilities across the US.
                </p>

                <div class="hero-actions">
                    <a href="<?php echo esc_url( home_url( '/careers/' ) ); ?>" class="btn btn-gradient btn-lg">
                        Browse Open Jobs
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg>
                    </a>
                    <button type="button" class="btn btn-outline btn-lg" id="hero-employer-btn">
                        I'm an Employer
                    </button>
                </div>

                <!-- Hero Stats -->
                <div class="hero-stats">
                    <div class="hero-stat">
                        <strong>5,000+</strong>
                        <span>Open Roles</span>
                    </div>
                    <div class="hero-stat-divider"></div>
                    <div class="hero-stat">
                        <strong>2,000+</strong>
                        <span>Placements</span>
                    </div>
                    <div class="hero-stat-divider"></div>
                    <div class="hero-stat">
                        <strong>48h</strong>
                        <span>Avg. Fill Time</span>
                    </div>
                </div>
            </div>

            <!-- Hero Right: Image + Floating Cards -->
            <div class="hero-image-wrap" data-animate="fade-up" data-delay="150">
                <div class="hero-image-deco">
                    <div class="deco-teal"></div>
                    <div class="deco-cream"></div>
                </div>

                <div class="hero-image-container">
                    <?php
                    $hero_img = get_theme_mod( 'geniepro_hero_image', '' );
                    if ( $hero_img ) : ?>
                        <img src="<?php echo esc_url( $hero_img ); ?>" alt="Healthcare professional" class="hero-img" loading="eager">
                    <?php else : ?>
                        <div class="hero-img-placeholder">
                            <svg width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" opacity="0.3">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                                <circle cx="12" cy="7" r="4"/>
                            </svg>
                            <p>Healthcare Professional</p>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Floating Cards -->
                <div class="hero-float-card hero-float-bottom">
                    <div class="float-card-icon verified-icon">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                    </div>
                    <div>
                        <strong>100% Verified Roles</strong>
                        <span>No redirects, ever.</span>
                    </div>
                </div>

                <div class="hero-float-card hero-float-top">
                    <div class="float-teal-dot"></div>
                    <span>12 new jobs added today</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ═══════════════════════════════════════
     SECTION 2: STATS BAR
═══════════════════════════════════════ -->
<section class="stats-bar">
    <div class="container">
        <div class="stats-bar-grid">
            <div class="stats-bar-item">
                <strong>5,000+</strong>
                <span>Healthcare Professionals</span>
            </div>
            <div class="stats-bar-sep"></div>
            <div class="stats-bar-item">
                <strong>500+</strong>
                <span>Partner Facilities</span>
            </div>
            <div class="stats-bar-sep"></div>
            <div class="stats-bar-item">
                <strong>4</strong>
                <span>Specialties Covered</span>
            </div>
            <div class="stats-bar-sep"></div>
            <div class="stats-bar-item">
                <strong>98%</strong>
                <span>Satisfaction Rate</span>
            </div>
        </div>
    </div>
</section>

<!-- ═══════════════════════════════════════
     SECTION 3: ABOUT
═══════════════════════════════════════ -->
<section class="about-section section-pad" id="about">
    <div class="container">
        <div class="about-inner">

            <!-- Left -->
            <div class="about-left" data-animate="fade-right">
                <div class="section-label">About Us</div>
                <h2 class="section-title">Connecting Healthcare Talent with Opportunity</h2>
                <p class="section-body">
                    GeniePro Healthcare is a modern staffing platform built specifically for healthcare professionals.
                    We connect qualified nurses, allied health workers, nonclinical staff, and pharma professionals
                    with top-tier healthcare facilities across the US.
                </p>
                <p class="section-body">
                    Unlike traditional job boards, GeniePro eliminates the middleman.
                    Apply directly to verified positions in under 30 seconds — no
                    redirects, no repeated resume uploads, no waiting.
                </p>

                <!-- Vision Card -->
                <div class="mission-card mission-card--blue">
                    <div class="mc-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="3"/></svg>
                    </div>
                    <div>
                        <h4>Our Vision</h4>
                        <p>To be the most trusted healthcare staffing partner — delivering speed, quality, and compliance on every placement.</p>
                    </div>
                </div>

                <!-- Mission Card -->
                <div class="mission-card mission-card--teal">
                    <div class="mc-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                    </div>
                    <div>
                        <h4>Our Mission</h4>
                        <p>To eliminate friction in healthcare hiring by connecting the right professionals with the right facilities — faster than anyone else.</p>
                    </div>
                </div>
            </div>

            <!-- Right: Stat Cards -->
            <div class="about-right" data-animate="fade-left">
                <div class="about-stats-grid">
                    <div class="about-stat-card">
                        <div class="asc-number">20+</div>
                        <div class="asc-label">Professionals</div>
                    </div>
                    <div class="about-stat-card">
                        <div class="asc-number">200+</div>
                        <div class="asc-label">Placements</div>
                    </div>
                    <div class="about-stat-card">
                        <div class="asc-number">11+</div>
                        <div class="asc-label">Facilities</div>
                    </div>
                    <div class="about-stat-card">
                        <div class="asc-number">4</div>
                        <div class="asc-label">Verticals</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ═══════════════════════════════════════
     SECTION 4: HOW IT WORKS
═══════════════════════════════════════ -->
<section class="how-section section-pad bg-light" id="how-it-works">
    <div class="container">
        <div class="section-header text-center">
            <div class="section-label">Simple Process</div>
            <h2 class="section-title">How It Works</h2>
            <p class="section-sub">Simple, fast, and designed for healthcare professionals.</p>
        </div>

        <div class="steps-grid">
            <div class="step-card" data-animate="fade-up" data-delay="0">
                <div class="step-gradient-bar"></div>
                <div class="step-card-body">
                    <span class="step-ghost-num" aria-hidden="true">01</span>
                    <p class="step-label">Step 01</p>
                    <h3>Browse Jobs</h3>
                    <p>Search verified roles by specialty, location, and type. Filter by salary, experience, and schedule.</p>
                </div>
            </div>
            <div class="step-card" data-animate="fade-up" data-delay="100">
                <div class="step-gradient-bar"></div>
                <div class="step-card-body">
                    <span class="step-ghost-num" aria-hidden="true">02</span>
                    <p class="step-label">Step 02</p>
                    <h3>Apply in 30 Seconds</h3>
                    <p>Simple one-click application — no redirects, no uploading the same resume twice.</p>
                </div>
            </div>
            <div class="step-card" data-animate="fade-up" data-delay="200">
                <div class="step-gradient-bar"></div>
                <div class="step-card-body">
                    <span class="step-ghost-num" aria-hidden="true">03</span>
                    <p class="step-label">Step 03</p>
                    <h3>Get Hired</h3>
                    <p>We match you with the right facility fast. Average time-to-hire is under 48 hours.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ═══════════════════════════════════════
     SECTION 5: SPECIALTIES
═══════════════════════════════════════ -->
<section class="specialties-section section-pad" id="specialties">
    <div class="container">
        <div class="section-header text-center">
            <div class="section-label">Explore</div>
            <h2 class="section-title">Browse by Specialty</h2>
            <p class="section-sub">Find opportunities tailored to your expertise</p>
        </div>

        <div class="specialties-grid">
            <?php
            $specialties = [
                [
                    'slug'  => 'nursing',
                    'label' => 'Nursing',
                    'count' => '2,400+ roles',
                    'desc'  => 'ICU, OR, Travel RN, L&amp;D, ER and more',
                    'icon'  => '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg>',
                ],
                [
                    'slug'  => 'allied-health',
                    'label' => 'Allied Health',
                    'count' => '1,100+ roles',
                    'desc'  => 'PT, OT, Radiology, Lab, Respiratory &amp; more',
                    'icon'  => '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/></svg>',
                ],
                [
                    'slug'  => 'nonclinical',
                    'label' => 'Nonclinical',
                    'count' => '860+ roles',
                    'desc'  => 'Admin, coding, HIM &amp; compliance',
                    'icon'  => '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="3" width="20" height="14" rx="2" ry="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>',
                ],
                [
                    'slug'  => 'pharma',
                    'label' => 'Pharma',
                    'count' => '540+ roles',
                    'desc'  => 'Clinical trials, regulatory affairs &amp; MSL',
                    'icon'  => '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10.5 20H4a2 2 0 0 1-2-2V5c0-1.1.9-2 2-2h3.93a2 2 0 0 1 1.66.9l.82 1.2a2 2 0 0 0 1.66.9H20a2 2 0 0 1 2 2v3"/><circle cx="18" cy="18" r="3"/><path d="m22 22-1.5-1.5"/></svg>',
                ],
            ];

            foreach ( $specialties as $spec ) :
                $img_id   = get_option( 'geniepro_specialty_img_' . $spec['slug'] );
                $img_url  = $img_id ? wp_get_attachment_image_url( $img_id, 'geniepro-specialty' ) : '';
            ?>
            <a href="<?php echo esc_url( home_url( '/careers/?specialty=' . $spec['slug'] ) ); ?>" class="specialty-card" data-animate="fade-up">
                <div class="specialty-img-wrap">
                    <?php if ( $img_url ) : ?>
                        <img src="<?php echo esc_url( $img_url ); ?>" alt="<?php echo esc_attr( $spec['label'] ); ?>" loading="lazy">
                    <?php else : ?>
                        <div class="specialty-img-placeholder">
                            <?php echo $spec['icon']; ?>
                        </div>
                    <?php endif; ?>
                    <div class="specialty-overlay"></div>
                </div>
                <div class="specialty-content">
                    <p class="specialty-count"><?php echo esc_html( $spec['count'] ); ?></p>
                    <h3><?php echo esc_html( $spec['label'] ); ?></h3>
                    <p class="specialty-desc"><?php echo esc_html( $spec['desc'] ); ?></p>
                    <span class="specialty-link">Explore roles →</span>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ═══════════════════════════════════════
     SECTION 6: TESTIMONIALS
═══════════════════════════════════════ -->
<section class="testimonials-section section-pad bg-light" id="testimonials">
    <div class="container">
        <div class="section-header text-center">
            <div class="section-label">Testimonials</div>
            <h2 class="section-title">What Healthcare Professionals Say</h2>
        </div>

        <!-- Reviews Slider -->
        <div class="reviews-slider-wrap">
            <div class="reviews-slider" id="reviews-slider">
                <div class="reviews-track" id="reviews-track">
                    <!-- Loaded via JS -->
                    <div class="review-card review-placeholder">
                        <div class="review-stars">★★★★★</div>
                        <p>"GeniePro made my job search so easy. I had interviews within 48 hours of applying!"</p>
                        <div class="reviewer">
                            <div class="reviewer-avatar">JD</div>
                            <div>
                                <strong>Jane Doe</strong>
                                <span>ICU Nurse, New York</span>
                            </div>
                        </div>
                    </div>
                    <div class="review-card review-placeholder">
                        <div class="review-stars">★★★★★</div>
                        <p>"The team at GeniePro truly understands healthcare recruiting. They matched me perfectly."</p>
                        <div class="reviewer">
                            <div class="reviewer-avatar">MS</div>
                            <div>
                                <strong>Mark Smith</strong>
                                <span>Travel Nurse, Minnesota</span>
                            </div>
                        </div>
                    </div>
                    <div class="review-card review-placeholder">
                        <div class="review-stars">★★★★☆</div>
                        <p>"Fast, professional, and transparent. I was placed in my dream role within a week."</p>
                        <div class="reviewer">
                            <div class="reviewer-avatar">AL</div>
                            <div>
                                <strong>Amy Lee</strong>
                                <span>Physical Therapist, Ohio</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="slider-controls">
                <button class="slider-btn" id="slider-prev" aria-label="Previous review">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="15 18 9 12 15 6"/></svg>
                </button>
                <div class="slider-dots" id="slider-dots"></div>
                <button class="slider-btn" id="slider-next" aria-label="Next review">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg>
                </button>
            </div>
        </div>

        <!-- Submit a Review -->
        <div class="review-submit-wrap">
            <button type="button" class="btn btn-outline" id="toggle-review-form">Share Your Experience</button>

            <div id="review-form-wrap" class="review-form-wrap hidden">
                <h3>Leave a Review</h3>
                <p class="review-approval-note">Your review will appear after approval — usually within 24 hours.</p>
                <form id="review-form" class="review-form" novalidate>
                    <div class="form-grid-2">
                        <div class="form-group">
                            <label for="review-name">Your Name <span class="req">*</span></label>
                            <input type="text" id="review-name" name="name" required placeholder="Jane Smith">
                        </div>
                        <div class="form-group">
                            <label for="review-role">Your Role</label>
                            <input type="text" id="review-role" name="role" placeholder="ICU Nurse, New York">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Rating</label>
                        <div class="star-rating" id="star-rating" role="group" aria-label="Rating">
                            <?php for ( $i = 1; $i <= 5; $i++ ) : ?>
                                <button type="button" class="star-btn" data-value="<?php echo $i; ?>" aria-label="<?php echo $i; ?> star<?php echo $i > 1 ? 's' : ''; ?>">★</button>
                            <?php endfor; ?>
                        </div>
                        <input type="hidden" id="review-rating" name="rating" value="5">
                    </div>
                    <div class="form-group">
                        <label for="review-text">Your Review <span class="req">*</span> <small>(max 300 characters)</small></label>
                        <textarea id="review-text" name="review" rows="4" maxlength="300" required placeholder="Share your experience with GeniePro Healthcare..."></textarea>
                        <small class="char-count"><span id="review-char-count">0</span>/300</small>
                    </div>
                    <button type="submit" class="btn btn-gradient">Submit Review</button>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- ═══════════════════════════════════════
     SECTION 7: REFER A FRIEND
═══════════════════════════════════════ -->
<section class="refer-banner section-pad">
    <div class="container">
        <div class="refer-card" style="background:linear-gradient(135deg,#1F2937,#0F1E2E);">
            <div class="refer-inner-grid">
                <!-- Left -->
                <div class="refer-left">
                    <div>
                        <div class="refer-label">Refer a Friend</div>
                        <h2>Know a Healthcare Professional?</h2>
                        <p>Refer a friend and help them find their next opportunity on GeniePro. Share your unique referral link.</p>
                    </div>
                    <!-- Email invite form (opens mailto) -->
                    <form id="refer-form" class="refer-form" novalidate>
                        <div class="refer-input-group">
                            <input type="email" id="refer-email" name="referee" placeholder="Enter your friend's email..." class="refer-input" required>
                            <button type="submit" class="btn btn-gradient-sm">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                                Send Invite
                            </button>
                        </div>
                    </form>
                    <!-- Copy Link -->
                    <button type="button" id="refer-copy-btn" class="refer-copy-btn">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
                        <span id="refer-copy-label">Copy My Link</span>
                    </button>
                </div>
                <!-- Right: Stat cards -->
                <div class="refer-stats-grid">
                    <div class="refer-stat-card">
                        <div class="refer-stat-icon">⚡</div>
                        <strong>Fast</strong>
                        <span>They apply in under 30 seconds</span>
                    </div>
                    <div class="refer-stat-card">
                        <div class="refer-stat-icon">💰</div>
                        <strong>Free</strong>
                        <span>No cost to refer or apply</span>
                    </div>
                    <div class="refer-stat-card">
                        <div class="refer-stat-icon">❤️</div>
                        <strong>Rewarding</strong>
                        <span>Help a colleague find great work</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ═══════════════════════════════════════
     SECTION 8: LATEST OPPORTUNITIES
═══════════════════════════════════════ -->
<section class="jobs-section section-pad bg-light" id="latest-jobs">
    <div class="container">
        <div class="section-header section-header--flex">
            <div>
                <div class="section-label">Now Hiring</div>
                <h2 class="section-title">Open Positions</h2>
            </div>
            <a href="<?php echo esc_url( home_url( '/careers/' ) ); ?>" class="btn btn-outline">View All Jobs →</a>
        </div>

        <div class="jobs-grid" id="home-jobs-grid">
            <?php
            $jobs = get_posts( [
                'post_type'      => 'geniepro_job',
                'post_status'    => 'publish',
                'numberposts'    => 6,
                'orderby'        => 'date',
                'order'          => 'DESC',
            ] );

            if ( $jobs ) :
                foreach ( $jobs as $job ) :
                    $company   = get_post_meta( $job->ID, '_job_company', true );
                    $city      = get_post_meta( $job->ID, '_job_city', true );
                    $state     = get_post_meta( $job->ID, '_job_state', true );
                    $type      = get_post_meta( $job->ID, '_job_type', true );
                    $specialty = get_post_meta( $job->ID, '_job_specialty', true );
                    $sal_min   = get_post_meta( $job->ID, '_job_salary_min', true );
                    $sal_max   = get_post_meta( $job->ID, '_job_salary_max', true );
                    $featured  = get_post_meta( $job->ID, '_job_featured', true );
                    $location  = trim( $city . ', ' . $state, ', ' );
            ?>
            <div class="job-card" data-job-id="<?php echo esc_attr( $job->ID ); ?>">
                <div class="job-card-header">
                    <span class="badge badge-specialty badge-<?php echo esc_attr( $specialty ); ?>"><?php echo esc_html( geniepro_specialty_label( $specialty ) ); ?></span>
                    <?php if ( $featured === '1' ) : ?>
                        <span class="badge badge-featured">Featured</span>
                    <?php endif; ?>
                </div>
                <h3 class="job-title"><?php echo esc_html( $job->post_title ); ?></h3>
                <div class="job-meta">
                    <?php if ( $company ) : ?>
                    <div class="job-meta-item">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
                        <?php echo esc_html( $company ); ?>
                    </div>
                    <?php endif; ?>
                    <?php if ( $location ) : ?>
                    <div class="job-meta-item">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                        <?php echo esc_html( $location ); ?>
                    </div>
                    <?php endif; ?>
                    <?php if ( $type ) : ?>
                    <div class="job-meta-item">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                        <?php echo esc_html( geniepro_type_label( $type ) ); ?>
                    </div>
                    <?php endif; ?>
                    <?php if ( $sal_min && $sal_max ) : ?>
                    <div class="job-meta-item job-salary">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                        $<?php echo esc_html( $sal_min ); ?>k – $<?php echo esc_html( $sal_max ); ?>k / yr
                    </div>
                    <?php endif; ?>
                </div>
                <div class="job-footer">
                    <span class="job-date"><?php echo esc_html( geniepro_time_since( $job->ID ) ); ?></span>
                    <div class="job-actions">
                        <a href="<?php echo esc_url( get_permalink( $job->ID ) ); ?>" class="btn btn-sm btn-ghost">View Details</a>
                        <button type="button" class="btn btn-sm btn-gradient apply-now-btn"
                            data-job-id="<?php echo esc_attr( $job->ID ); ?>"
                            data-job-title="<?php echo esc_attr( $job->post_title ); ?>"
                            data-specialty="<?php echo esc_attr( $specialty ); ?>"
                            data-company="<?php echo esc_attr( $company ); ?>">
                            Apply Now
                        </button>
                    </div>
                </div>
            </div>
            <?php
                endforeach;
            else : ?>
            <div class="no-jobs-msg">
                <p>No open positions at the moment. <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Contact us</a> to learn about upcoming roles.</p>
            </div>
            <?php endif; ?>
        </div>

        <div class="section-footer text-center mt-6">
            <a href="<?php echo esc_url( home_url( '/careers/' ) ); ?>" class="btn btn-gradient btn-lg">Browse All Open Jobs</a>
        </div>
    </div>
</section>

<!-- ═══════════════════════════════════════
     SECTION 9: CTA BANNER
═══════════════════════════════════════ -->
<section class="cta-banner">
    <!-- Dot overlay -->
    <div class="cta-dot-overlay" aria-hidden="true"></div>
    <div class="container" style="position:relative;z-index:1;">
        <div class="cta-inner">
            <div class="cta-content">
                <h2>Ready to take the next step<br class="cta-br"> in your career?</h2>
                <p>Join thousands of healthcare professionals already building their careers on GeniePro.</p>
            </div>
            <div class="cta-actions">
                <a href="<?php echo esc_url( home_url( '/careers/' ) ); ?>" class="btn btn-white btn-lg">Find Jobs</a>
                <button type="button" class="btn btn-outline-white btn-lg" id="cta-employer-btn">Post a Job</button>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>
