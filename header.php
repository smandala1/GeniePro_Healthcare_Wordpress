<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php bloginfo( 'description' ); ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- ═══════════════════════════════════════
     NAVBAR
═══════════════════════════════════════ -->
<header class="site-header" id="site-header" role="banner">
    <div class="container">
        <div class="nav-inner">

            <!-- Logo -->
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-logo" aria-label="<?php bloginfo( 'name' ); ?> – Home">
                <?php
                if ( has_custom_logo() ) :
                    the_custom_logo();
                else : ?>
                    <span class="logo-text">
                        <span class="logo-genie">Genie</span><span class="logo-pro">Pro</span>
                        <span class="logo-tag">Healthcare</span>
                    </span>
                <?php endif; ?>
            </a>

            <!-- Primary Navigation -->
            <nav class="nav-menu" role="navigation" aria-label="Primary navigation" id="primary-nav">
                <?php
                if ( has_nav_menu( 'primary' ) ) :
                    wp_nav_menu( [
                        'theme_location' => 'primary',
                        'container'      => false,
                        'menu_class'     => 'nav-links',
                        'fallback_cb'    => false,
                        'depth'          => 2,
                    ] );
                else : ?>
                    <ul class="nav-links">
                        <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>" <?php echo is_front_page() ? 'class="active"' : ''; ?>>Home</a></li>
                        <li><a href="<?php echo esc_url( home_url( '/careers/' ) ); ?>" <?php echo is_page( 'careers' ) ? 'class="active"' : ''; ?>>Find Jobs</a></li>
                        <li class="has-dropdown">
                            <a href="<?php echo esc_url( home_url( '/careers/' ) ); ?>">Specialties</a>
                            <ul class="dropdown-menu">
                                <li><a href="<?php echo esc_url( home_url( '/careers/?specialty=nursing' ) ); ?>">Nursing</a></li>
                                <li><a href="<?php echo esc_url( home_url( '/careers/?specialty=allied-health' ) ); ?>">Allied Health</a></li>
                                <li><a href="<?php echo esc_url( home_url( '/careers/?specialty=nonclinical' ) ); ?>">Nonclinical</a></li>
                                <li><a href="<?php echo esc_url( home_url( '/careers/?specialty=pharma' ) ); ?>">Pharma</a></li>
                            </ul>
                        </li>
                        <li><a href="#" id="nav-employer-btn">For Employers</a></li>
                        <li><a href="<?php echo esc_url( home_url( '/#about' ) ); ?>">About</a></li>
                        <li class="contact-nav-wrap">
                            <button type="button" id="nav-contact-btn" class="nav-contact-btn">Contact</button>
                            <!-- Contact Popup -->
                            <div id="contact-popup" class="contact-popup" style="display:none;" role="dialog" aria-label="Contact">
                                <div class="contact-popup-header">
                                    <div class="contact-popup-tabs">
                                        <button type="button" class="contact-tab-btn active" data-tab="info">Contact Info</button>
                                        <button type="button" class="contact-tab-btn" data-tab="message">Send Message</button>
                                    </div>
                                    <button type="button" id="contact-popup-close" class="contact-popup-close" aria-label="Close">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                                    </button>
                                </div>
                                <!-- Tab: Contact Info -->
                                <div class="contact-tab-panel" id="contact-tab-info">
                                    <div class="contact-info-row">
                                        <div class="contact-info-icon contact-info-icon--blue">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 13 19.79 19.79 0 0 1 1.61 4.32 2 2 0 0 1 3.6 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 9.91a16 16 0 0 0 6.09 6.09l.91-.91a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                                        </div>
                                        <div>
                                            <p class="contact-info-label">Call Us</p>
                                            <a href="tel:+14702972727" class="contact-info-value">(470) 297-2727</a>
                                        </div>
                                    </div>
                                    <div class="contact-info-row">
                                        <div class="contact-info-icon contact-info-icon--teal">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                                        </div>
                                        <div>
                                            <p class="contact-info-label">General Inquiries</p>
                                            <a href="mailto:info@genieprohealthcare.com" class="contact-info-value">info@genieprohealthcare.com</a>
                                            <p class="contact-info-label" style="margin-top:8px;">Hiring / Employers</p>
                                            <a href="mailto:hiring@genieprohealthcare.com" class="contact-info-value">hiring@genieprohealthcare.com</a>
                                        </div>
                                    </div>
                                    <div class="contact-info-row">
                                        <div class="contact-info-icon contact-info-icon--gray">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                                        </div>
                                        <div>
                                            <p class="contact-info-label">Office Address</p>
                                            <p class="contact-info-value">925 North Point Pkwy. Ste 130<br>Alpharetta, GA 30005, USA</p>
                                        </div>
                                    </div>
                                    <div class="contact-map-wrap">
                                        <iframe
                                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3308.9!2d-84.2955!3d34.0755!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x88f57d7d8d8b8b8b%3A0x0!2s925+North+Point+Pkwy+%23130%2C+Alpharetta%2C+GA+30005!5e0!3m2!1sen!2sus!4v1"
                                            width="100%" height="140" style="border:0;" loading="lazy"
                                            referrerpolicy="no-referrer-when-downgrade"
                                            title="GeniePro Healthcare office location"></iframe>
                                    </div>
                                </div>
                                <!-- Tab: Send Message -->
                                <div class="contact-tab-panel" id="contact-tab-message" style="display:none;">
                                    <div id="contact-msg-success" style="display:none;" class="contact-msg-success">
                                        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#22c55e" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                                        <p class="contact-msg-success-title">Message sent!</p>
                                        <p class="contact-msg-success-sub">We'll get back to you within 24 hours.</p>
                                    </div>
                                    <form id="contact-msg-form" class="contact-msg-form">
                                        <div id="contact-msg-error" class="contact-msg-error" style="display:none;"></div>
                                        <input type="text" id="contact-msg-name" placeholder="Your name" required class="contact-msg-input">
                                        <input type="email" id="contact-msg-email" placeholder="Your email" required class="contact-msg-input">
                                        <textarea id="contact-msg-body" placeholder="How can we help?" required rows="4" class="contact-msg-textarea"></textarea>
                                        <button type="submit" id="contact-msg-submit" class="contact-msg-submit">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                                            <span>Send Message</span>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </li>
                    </ul>
                <?php endif; ?>
            </nav>

            <!-- Nav CTAs -->
            <div class="nav-cta">
                <a href="<?php echo esc_url( wp_login_url() ); ?>" class="btn btn-ghost btn-sm">Sign In</a>
                <a href="<?php echo esc_url( home_url( '/careers/' ) ); ?>" class="btn btn-gradient btn-sm">Get Started</a>
            </div>

            <!-- Hamburger -->
            <button class="hamburger" id="hamburger-btn" aria-label="Toggle menu" aria-expanded="false" aria-controls="primary-nav">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
    </div>
</header>

<!-- Mobile Overlay -->
<div class="nav-overlay" id="nav-overlay"></div>

<!-- ═══════════════════════════════════════
     EMPLOYER MODAL
═══════════════════════════════════════ -->
<div class="modal-overlay" id="employer-modal-overlay" role="dialog" aria-modal="true" aria-labelledby="employer-modal-title" style="display:none;">
    <div class="modal employer-modal">
        <button class="modal-close" id="employer-modal-close" aria-label="Close modal">&times;</button>
        <p class="employer-modal-label">For Employers</p>
        <h2 id="employer-modal-title">Let&rsquo;s Talk Hiring</h2>
        <p class="employer-modal-sub">Reach out to our team and we&rsquo;ll help you find the right candidates fast.</p>
        <hr class="employer-modal-divider">
        <div class="employer-contact-list">
            <div class="employer-contact-item">
                <p class="employer-contact-item-label">Email Us</p>
                <a href="mailto:hiring@genieprohealthcare.com" class="employer-contact-item-value employer-contact-item-value--blue">hiring@genieprohealthcare.com</a>
            </div>
            <div class="employer-contact-item">
                <p class="employer-contact-item-label">Call Us</p>
                <a href="tel:+14702972727" class="employer-contact-item-value">(470) 297-2727</a>
            </div>
            <div class="employer-contact-item">
                <p class="employer-contact-item-label">Based In</p>
                <p class="employer-contact-item-value">925 North Point Pkwy. Ste 130, Alpharetta, GA 30005</p>
            </div>
        </div>
    </div>
</div>
