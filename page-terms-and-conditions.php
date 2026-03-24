<?php
/**
 * Template Name: Terms and Conditions
 */
get_header();
?>

<main id="main-content">
    <section class="page-hero page-hero--legal">
        <div class="container">
            <div class="page-hero-content">
                <div class="section-label">Legal</div>
                <h1>Terms &amp; Conditions</h1>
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

                <h2>1. Acceptance of Terms</h2>
                <p>By accessing and using the GeniePro Healthcare platform, you accept and agree to be bound by these Terms and Conditions. If you do not agree, please do not use our services.</p>

                <h2>2. Use of Platform</h2>
                <p>You agree to use GeniePro Healthcare solely for lawful purposes related to employment opportunities in the healthcare sector. You may not:</p>
                <ul>
                    <li>Submit false or misleading information</li>
                    <li>Impersonate any person or entity</li>
                    <li>Use the platform to spam or harass others</li>
                    <li>Attempt to gain unauthorized access to any part of the platform</li>
                </ul>

                <h2>3. Job Applications</h2>
                <p>When you submit a job application through our platform, you authorize GeniePro Healthcare to share your application materials with the relevant healthcare employer. All applications are subject to the employer's hiring process and decisions.</p>

                <h2>4. Account Responsibility</h2>
                <p>You are responsible for maintaining the confidentiality of your account credentials and for all activities that occur under your account.</p>

                <h2>5. Intellectual Property</h2>
                <p>All content on this platform, including text, graphics, logos, and software, is the property of GeniePro Healthcare and is protected by applicable intellectual property laws.</p>

                <h2>6. Disclaimer of Warranties</h2>
                <p>GeniePro Healthcare provides the platform "as is" without any warranties, express or implied. We do not guarantee job placement or employment outcomes.</p>

                <h2>7. Limitation of Liability</h2>
                <p>GeniePro Healthcare shall not be liable for any indirect, incidental, special, or consequential damages arising from your use of our platform.</p>

                <h2>8. Changes to Terms</h2>
                <p>We reserve the right to modify these terms at any time. Continued use of the platform after changes constitutes acceptance of the new terms.</p>

                <h2>9. Contact</h2>
                <p>Questions about these Terms? Contact us at:<br>
                Email: <a href="mailto:<?php echo esc_attr( geniepro_get_email() ); ?>"><?php echo esc_html( geniepro_get_email() ); ?></a><br>
                Phone: <?php echo esc_html( geniepro_get_phone() ); ?></p>

                <?php endif; ?>
            </div>
        </div>
    </section>
</main>

<?php get_footer(); ?>
