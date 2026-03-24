<!-- ═══════════════════════════════════════
     SITE FOOTER
═══════════════════════════════════════ -->
<footer class="site-footer" role="contentinfo">
    <div class="footer-top">
        <div class="container">
            <div class="footer-grid">

                <!-- Brand Column -->
                <div class="footer-brand">
                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="footer-logo">
                        <?php if ( has_custom_logo() ) : the_custom_logo();
                        else : ?>
                            <span class="logo-text">
                                <span class="logo-genie">Genie</span><span class="logo-pro">Pro</span>
                                <span class="logo-tag">Healthcare</span>
                            </span>
                        <?php endif; ?>
                    </a>
                    <p class="footer-tagline">Connecting healthcare talent with opportunity — nationwide.</p>
                    <div class="footer-social">
                        <a href="#" aria-label="LinkedIn" class="social-link">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"/><rect x="2" y="9" width="4" height="12"/><circle cx="4" cy="4" r="2"/></svg>
                        </a>
                        <a href="#" aria-label="Twitter / X" class="social-link">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                        </a>
                        <a href="#" aria-label="Facebook" class="social-link">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
                        </a>
                    </div>
                </div>

                <!-- For Job Seekers -->
                <div class="footer-col">
                    <h4>For Job Seekers</h4>
                    <ul>
                        <li><a href="<?php echo esc_url( home_url( '/careers/' ) ); ?>">Find Jobs</a></li>
                        <li><a href="<?php echo esc_url( home_url( '/careers/?specialty=NURSING' ) ); ?>">Nursing Jobs</a></li>
                        <li><a href="<?php echo esc_url( home_url( '/careers/?specialty=ALLIED_HEALTH' ) ); ?>">Allied Health</a></li>
                        <li><a href="<?php echo esc_url( home_url( '/careers/?specialty=NONCLINICAL' ) ); ?>">Nonclinical</a></li>
                        <li><a href="<?php echo esc_url( home_url( '/careers/?specialty=PHARMA' ) ); ?>">Pharma</a></li>
                    </ul>
                </div>

                <!-- For Employers -->
                <div class="footer-col">
                    <h4>For Employers</h4>
                    <ul>
                        <li><a href="#" id="footer-employer-btn">Post a Job</a></li>
                        <li><a href="#" id="footer-employer-btn-2">Hiring Solutions</a></li>
                        <li><a href="mailto:hiring@genieprohealthcare.com">Contact Hiring Team</a></li>
                    </ul>
                </div>

                <!-- Contact -->
                <div class="footer-col">
                    <h4>Contact</h4>
                    <ul class="footer-contact-list">
                        <li>
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                            <a href="mailto:info@genieprohealthcare.com">info@genieprohealthcare.com</a>
                        </li>
                        <li>
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 13 19.79 19.79 0 0 1 1.61 4.32 2 2 0 0 1 3.6 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 9.91a16 16 0 0 0 6.09 6.09l.91-.91a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                            <a href="tel:+14702972727">(470) 297-2727</a>
                        </li>
                        <li>
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                            <span>925 North Point Pkwy. Ste 130,<br>Alpharetta, GA 30005</span>
                        </li>
                    </ul>
                </div>

            </div>
        </div>
    </div>

    <!-- Footer Bottom -->
    <div class="footer-bottom">
        <div class="container">
            <div class="footer-bottom-inner">
                <p>&copy; <?php echo date( 'Y' ); ?> <?php bloginfo( 'name' ); ?>. All rights reserved.</p>
                <div class="footer-legal-links">
                    <a href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>">Privacy Policy</a>
                    <a href="<?php echo esc_url( home_url( '/terms-and-conditions/' ) ); ?>">Terms &amp; Conditions</a>
                </div>
            </div>
        </div>
    </div>
</footer>

<!-- ═══════════════════════════════════════
     APPLICATION MODAL
═══════════════════════════════════════ -->
<div id="apply-modal" role="dialog" aria-modal="true" aria-labelledby="modal-job-title" style="display:none">
    <div class="apply-modal-card">

        <!-- Sticky Header -->
        <div class="modal-sticky-header">
            <div class="modal-header-info">
                <span class="modal-applying-label">Applying For</span>
                <h2 id="modal-job-title" class="modal-job-title-text">Position</h2>
                <p id="modal-company" class="modal-company-text"></p>
            </div>
            <button type="button" class="modal-close-btn" id="apply-modal-close" aria-label="Close">&times;</button>
        </div>

        <form id="apply-form" class="apply-form" novalidate>
            <input type="hidden" id="apply-job-id" name="job_id" value="">

            <!-- PERSONAL INFORMATION -->
            <div class="modal-section-label">Personal Information</div>

            <div class="modal-form-row-2">
                <div class="modal-field-group">
                    <label for="apply-first-name" class="modal-field-label">First Name <span class="req">*</span></label>
                    <input type="text" id="apply-first-name" name="first_name" placeholder="Jane" required class="modal-input">
                </div>
                <div class="modal-field-group">
                    <label for="apply-last-name" class="modal-field-label">Last Name <span class="req">*</span></label>
                    <input type="text" id="apply-last-name" name="last_name" placeholder="Smith" required class="modal-input">
                </div>
            </div>

            <div class="modal-field-group">
                <label for="apply-email" class="modal-field-label">Email Address <span class="req">*</span></label>
                <input type="email" id="apply-email" name="email" placeholder="you@example.com" required class="modal-input">
            </div>

            <div class="modal-field-group">
                <label for="apply-phone" class="modal-field-label">Phone Number <span class="req">*</span></label>
                <input type="tel" id="apply-phone" name="phone" placeholder="+1 (555) 000-0000" required class="modal-input">
            </div>

            <div class="modal-divider"></div>

            <!-- APPLICATION DETAILS -->
            <div class="modal-section-label">Application Details</div>

            <div class="modal-field-group">
                <label for="modal-position" class="modal-field-label">Position Applying For</label>
                <input type="text" id="modal-position" name="position" readonly class="modal-input modal-input-readonly">
            </div>

            <div class="modal-form-row-2">
                <div class="modal-field-group">
                    <label for="apply-profession" class="modal-field-label">Profession / Role</label>
                    <select id="apply-profession" name="profession" class="modal-input">
                        <option value="">Select profession...</option>
                        <option value="rn">Registered Nurse (RN)</option>
                        <option value="lpn">LPN</option>
                        <option value="cna">CNA / Nursing Assistant</option>
                        <option value="allied">Allied Health Professional</option>
                        <option value="pt">Physical Therapist</option>
                        <option value="ot">Occupational Therapist</option>
                        <option value="rad">Radiologic Technologist</option>
                        <option value="sw">Social Worker</option>
                        <option value="np">NP</option>
                        <option value="pa">PA</option>
                        <option value="nonclinical">Non-Clinical / Administrative</option>
                        <option value="other">Other</option>
                    </select>
                </div>
                <div class="modal-field-group">
                    <label for="apply-specialty" class="modal-field-label">Specialty</label>
                    <select id="apply-specialty" name="specialty" class="modal-input">
                        <option value="">Select specialty...</option>
                        <option value="nursing">Nursing</option>
                        <option value="allied-health">Allied Health</option>
                        <option value="nonclinical">Nonclinical</option>
                        <option value="pharma">Pharma</option>
                    </select>
                </div>
            </div>

            <div class="modal-form-row-2">
                <div class="modal-field-group">
                    <label for="apply-experience" class="modal-field-label">Years of Experience</label>
                    <input type="number" id="apply-experience" name="experience" placeholder="e.g. 3" min="0" class="modal-input">
                </div>
                <div class="modal-field-group">
                    <label for="apply-availability" class="modal-field-label">Availability / Start Date</label>
                    <input type="date" id="apply-availability" name="availability" class="modal-input">
                </div>
            </div>

            <!-- Licensed States Tag Input -->
            <div class="modal-field-group">
                <label class="modal-field-label">States Licensed to Practice <span class="req">*</span></label>
                <div class="state-tag-wrap" id="licensed-states-wrap">
                    <div class="state-tag-chips" id="licensed-states-chips"></div>
                    <input type="text" id="licensed-states-input" placeholder="Type a state name..." autocomplete="off" class="modal-input state-tag-input">
                    <div class="state-dropdown" id="licensed-states-dropdown"></div>
                </div>
                <input type="hidden" id="licensed-states-value" name="licensed_states" value="[]">
            </div>

            <!-- Preferred Destination States -->
            <div class="modal-field-group">
                <label class="modal-field-label">Preferred Work Locations <span class="modal-field-optional">(optional)</span></label>
                <div class="state-tag-wrap" id="preferred-states-wrap">
                    <div class="state-tag-chips" id="preferred-states-chips"></div>
                    <input type="text" id="preferred-states-input" placeholder="Type a state name..." autocomplete="off" class="modal-input state-tag-input">
                    <div class="state-dropdown" id="preferred-states-dropdown"></div>
                </div>
                <input type="hidden" id="preferred-states-value" name="preferred_states" value="[]">
            </div>

            <!-- Compact License -->
            <div class="modal-checkbox-group">
                <label class="modal-checkbox-label">
                    <input type="checkbox" id="apply-compact-license" name="compact_license" value="1">
                    <span>I hold a Compact Nursing License (NLC)</span>
                </label>
                <p class="modal-helper-text">Allows practice in 40+ states without separate licensure</p>
            </div>

            <div class="modal-divider"></div>

            <!-- UPLOAD DOCUMENTS -->
            <div class="modal-section-label">Upload Documents</div>

            <div class="upload-area" id="resume-upload-area">
                <input type="file" id="resume-file" name="resume" accept=".pdf,.doc,.docx" class="file-input" aria-label="Upload resume">
                <div class="upload-placeholder" id="resume-placeholder">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                    <strong>Upload Resume / CV</strong>
                    <span>PDF, DOC, DOCX · Max 5MB</span>
                </div>
                <div id="resume-preview" class="file-preview hidden"></div>
            </div>

            <div class="upload-area mt-3" id="cert-upload-area">
                <input type="file" id="cert-files" name="certificates[]" accept=".pdf,.jpg,.jpeg,.png" multiple class="file-input" aria-label="Upload certificates">
                <div class="upload-placeholder" id="cert-placeholder">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="2" y="2" width="20" height="20" rx="2" ry="2"/><path d="M7 8h10M7 12h10M7 16h6"/></svg>
                    <strong>Upload Certificates <span class="modal-field-optional">(optional)</span></strong>
                    <span>Nursing license, BLS, ACLS, specialty certifications</span>
                    <span>PDF, JPG, PNG · Max 5 files</span>
                </div>
                <div id="cert-preview" class="file-preview hidden"></div>
            </div>

            <!-- Cover Letter Checkbox Toggle -->
            <div class="modal-checkbox-group mt-3">
                <label class="modal-checkbox-label">
                    <input type="checkbox" id="cover-letter-toggle">
                    <span>Add a cover letter (optional)</span>
                </label>
            </div>
            <div id="cover-letter-section" class="hidden">
                <div class="modal-field-group">
                    <textarea id="apply-cover-letter" name="cover_letter" placeholder="Tell us why you're a great fit..." class="modal-textarea"></textarea>
                </div>
            </div>

            <div class="modal-divider"></div>

            <!-- ACCOUNT PASSWORD -->
            <div class="modal-section-label">Create Your Account Password</div>

            <div class="modal-field-group">
                <label for="apply-password" class="modal-field-label">Password <span class="modal-field-optional">(min. 8 characters)</span></label>
                <div class="password-input-wrap">
                    <input type="password" id="apply-password" name="password" placeholder="Min. 8 characters" minlength="8" class="modal-input">
                    <button type="button" class="toggle-password" data-target="apply-password" aria-label="Show/hide password">
                        <svg class="eye-show" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                        <svg class="eye-hide hidden" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
                    </button>
                </div>
            </div>

            <!-- SMS Consent (required) -->
            <div class="modal-checkbox-group">
                <label class="modal-checkbox-label">
                    <input type="checkbox" id="sms-consent" name="sms_consent" value="1">
                    <span>I agree to receive SMS messages from GeniePro Healthcare about job opportunities and updates. Msg &amp; data rates may apply. Reply STOP to unsubscribe. See our <a href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>" target="_blank">Privacy Policy</a>.</span>
                </label>
            </div>

            <!-- Sticky Footer -->
            <div class="modal-sticky-footer">
                <a href="<?php echo esc_url( wp_login_url() ); ?>" class="modal-signin-link">Already have an account? Sign in</a>
                <button type="submit" id="modal-submit-btn" class="modal-submit-btn" disabled>
                    Submit Application
                </button>
            </div>

        </form>
    </div>
</div>

<!-- Toast Container -->
<div id="toast-container" aria-live="polite" aria-atomic="true"></div>

<?php wp_footer(); ?>
</body>
</html>
