<?php
/**
 * Template Name: Refer a Friend
 */
get_header();
?>

<main id="main-content">

    <section class="page-hero page-hero--refer">
        <div class="container">
            <div class="page-hero-content text-center">
                <div class="section-label">Spread the Word</div>
                <h1>Refer a Healthcare Professional</h1>
                <p>Know someone looking for their next opportunity? Send them a direct invite.</p>
            </div>
        </div>
    </section>

    <section class="refer-page-section section-pad">
        <div class="container">
            <div class="refer-page-layout">

                <!-- Refer Form Card -->
                <div class="refer-form-card">
                    <div class="refer-card-icon">
                        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    </div>
                    <h2>Send a Referral</h2>
                    <p>Enter your email and your friend's email to send them a personalized invitation to explore GeniePro Healthcare opportunities.</p>

                    <form id="refer-page-form" class="refer-page-form" novalidate>
                        <div class="form-group">
                            <label for="refer-page-your-email">Your Email <span class="req">*</span></label>
                            <input type="email" id="refer-page-your-email" name="referrer"
                                value="<?php echo esc_attr( is_user_logged_in() ? wp_get_current_user()->user_email : '' ); ?>"
                                placeholder="your@email.com"
                                <?php echo is_user_logged_in() ? 'readonly class="input-readonly"' : ''; ?>
                                required>
                        </div>
                        <div class="form-group">
                            <label for="refer-page-friend-email">Friend's Email <span class="req">*</span></label>
                            <input type="email" id="refer-page-friend-email" name="referee" placeholder="friend@email.com" required>
                        </div>
                        <div class="form-group">
                            <label for="refer-page-message">Personal Note <small>(optional)</small></label>
                            <textarea id="refer-page-message" name="note" rows="3" placeholder="Add a personal note to your referral..."></textarea>
                        </div>
                        <button type="submit" class="btn btn-gradient btn-full btn-lg">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                            Send Invite
                        </button>
                    </form>
                </div>

                <!-- How It Works -->
                <div class="refer-how-col">
                    <h3>How It Works</h3>
                    <div class="refer-steps">
                        <div class="refer-step">
                            <div class="refer-step-num">1</div>
                            <div>
                                <strong>Enter your friend's email</strong>
                                <p>Enter the email address of the healthcare professional you want to refer</p>
                            </div>
                        </div>
                        <div class="refer-step">
                            <div class="refer-step-num">2</div>
                            <div>
                                <strong>We send a personalized invite</strong>
                                <p>Your friend receives a professional invitation email with a direct link to browse open roles</p>
                            </div>
                        </div>
                        <div class="refer-step">
                            <div class="refer-step-num">3</div>
                            <div>
                                <strong>Help them land their next role</strong>
                                <p>Your friend applies, interviews, and gets placed — and you helped make it happen</p>
                            </div>
                        </div>
                    </div>

                    <div class="refer-highlight-card">
                        <h4>Why Refer?</h4>
                        <ul>
                            <li>
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                                Help a colleague find meaningful work
                            </li>
                            <li>
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                                100% verified roles — no spam ever
                            </li>
                            <li>
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                                Placements happen in as little as 48 hours
                            </li>
                            <li>
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                                No redirects — apply directly on this platform
                            </li>
                        </ul>
                    </div>
                </div>

            </div>
        </div>
    </section>

</main>

<?php get_footer(); ?>
