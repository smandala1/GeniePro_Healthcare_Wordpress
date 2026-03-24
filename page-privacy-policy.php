<?php
/**
 * Template Name: Privacy Policy
 */
get_header();
?>

<main id="main-content">
    <section class="page-hero page-hero--legal">
        <div class="container">
            <div class="page-hero-content">
                <div class="section-label">Legal</div>
                <h1>Privacy Policy</h1>
                <p>Last updated: <?php echo date( 'F j, Y' ); ?></p>
            </div>
        </div>
    </section>

    <section class="legal-section section-pad">
        <div class="container">
            <div class="legal-content">
                <?php
                if ( have_posts() ) :
                    the_post();
                    the_content();
                else : ?>

                <h2>1. Information We Collect</h2>
                <p>We collect information you provide directly to us, including name, email address, phone number, resume/CV, and professional credentials when you apply for jobs or create an account.</p>

                <h2>2. How We Use Your Information</h2>
                <p>We use the information we collect to:</p>
                <ul>
                    <li>Match you with relevant healthcare job opportunities</li>
                    <li>Communicate with you about your applications and our services</li>
                    <li>Send you updates about new job openings that match your profile</li>
                    <li>Improve our platform and services</li>
                    <li>Comply with legal obligations</li>
                </ul>

                <h2>3. Information Sharing</h2>
                <p>We share your information with healthcare facilities and employers only with your explicit consent when you submit a job application. We do not sell your personal information to third parties.</p>

                <h2>4. Data Security</h2>
                <p>We implement appropriate technical and organizational measures to protect your personal information against unauthorized access, alteration, disclosure, or destruction.</p>

                <h2>5. Your Rights</h2>
                <p>You have the right to access, correct, or delete your personal information at any time. Contact us at <a href="mailto:<?php echo esc_attr( geniepro_get_email() ); ?>"><?php echo esc_html( geniepro_get_email() ); ?></a> to exercise these rights.</p>

                <h2>6. Cookies</h2>
                <p>We use cookies to improve your experience on our platform. You can control cookie settings through your browser preferences.</p>

                <h2>7. Contact Us</h2>
                <p>If you have questions about this Privacy Policy, contact us at:<br>
                Email: <a href="mailto:<?php echo esc_attr( geniepro_get_email() ); ?>"><?php echo esc_html( geniepro_get_email() ); ?></a><br>
                Phone: <?php echo esc_html( geniepro_get_phone() ); ?><br>
                Address: <?php echo esc_html( geniepro_get_location() ); ?></p>

                <?php endif; ?>
            </div>
        </div>
    </section>
</main>

<?php get_footer(); ?>
