<?php
/**
 * Template Name: Contact Us
 */
get_header();
?>

<main id="main-content">

    <section class="page-hero">
        <div class="container">
            <div class="page-hero-content text-center">
                <div class="section-label">Get in Touch</div>
                <h1>Contact Us</h1>
                <p>We're here to help you find your next healthcare opportunity</p>
            </div>
        </div>
    </section>

    <section class="contact-section section-pad">
        <div class="container">
            <div class="contact-layout">

                <!-- Contact Info -->
                <div class="contact-info-col">
                    <h2>Let's Talk</h2>
                    <p>Whether you're a healthcare professional looking for your next role or a facility looking to fill positions fast — our team is ready to help.</p>

                    <div class="contact-info-cards">
                        <a href="mailto:<?php echo esc_attr( geniepro_get_email() ); ?>" class="contact-info-card">
                            <div class="contact-info-icon">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                            </div>
                            <div>
                                <strong>Email</strong>
                                <span><?php echo esc_html( geniepro_get_email() ); ?></span>
                            </div>
                        </a>

                        <a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', geniepro_get_phone() ) ); ?>" class="contact-info-card">
                            <div class="contact-info-icon">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 13 19.79 19.79 0 0 1 1.61 4.32 2 2 0 0 1 3.6 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 9.91a16 16 0 0 0 6.09 6.09l.91-.91a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                            </div>
                            <div>
                                <strong>Phone</strong>
                                <span><?php echo esc_html( geniepro_get_phone() ); ?></span>
                            </div>
                        </a>

                        <div class="contact-info-card">
                            <div class="contact-info-icon">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                            </div>
                            <div>
                                <strong>Location</strong>
                                <span><?php echo esc_html( geniepro_get_location() ); ?> — Serving Clients Nationwide</span>
                            </div>
                        </div>

                        <div class="contact-info-card">
                            <div class="contact-info-icon">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                            </div>
                            <div>
                                <strong>Business Hours</strong>
                                <span>Mon–Fri, 9am–6pm EST</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Contact Form -->
                <div class="contact-form-col">
                    <div class="contact-form-card">
                        <h3>Send a Message</h3>

                        <?php
                        // Check for WPForms
                        if ( function_exists( 'wpforms_get' ) ) :
                            $form_id = get_theme_mod( 'geniepro_contact_form_id', '' );
                            if ( $form_id ) {
                                echo do_shortcode( '[wpforms id="' . absint( $form_id ) . '"]' );
                            } else {
                                // fallback HTML form
                            }
                        ?>
                        <?php endif; ?>

                        <!-- Fallback HTML Form -->
                        <form id="contact-form" class="contact-form" novalidate>
                            <div class="form-grid-2">
                                <div class="form-group">
                                    <label for="contact-name">Full Name <span class="req">*</span></label>
                                    <input type="text" id="contact-name" name="name" required placeholder="Jane Smith">
                                </div>
                                <div class="form-group">
                                    <label for="contact-email">Email Address <span class="req">*</span></label>
                                    <input type="email" id="contact-email" name="email" required placeholder="jane@example.com">
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="contact-phone">Phone Number</label>
                                <input type="tel" id="contact-phone" name="phone" placeholder="(555) 000-0000">
                            </div>
                            <div class="form-group">
                                <label for="contact-subject">Subject <span class="req">*</span></label>
                                <select id="contact-subject" name="subject" required>
                                    <option value="">Select a subject</option>
                                    <option value="job-seeker">I'm looking for a job</option>
                                    <option value="employer">I'm looking to hire</option>
                                    <option value="general">General Inquiry</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="contact-message">Message <span class="req">*</span></label>
                                <textarea id="contact-message" name="message" rows="5" required placeholder="Tell us how we can help..."></textarea>
                            </div>
                            <button type="submit" class="btn btn-gradient btn-full" id="contact-submit">
                                <span class="btn-text">Send Message</span>
                                <span class="btn-spinner hidden"></span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

</main>

<?php get_footer(); ?>
