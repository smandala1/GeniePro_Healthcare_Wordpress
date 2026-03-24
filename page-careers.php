<?php
/**
 * Template Name: Find Jobs
 * Page template for the careers / job listings page
 */
get_header();
?>

<main class="careers-page" id="main-content">

    <!-- Page Hero -->
    <section class="page-hero">
        <div class="container">
            <div class="page-hero-content">
                <div class="section-label">Open Positions</div>
                <h1>Find Your Next Healthcare Role</h1>
                <p>Browse verified opportunities across nursing, allied health, nonclinical, and pharma</p>
            </div>
        </div>
    </section>

    <div class="container careers-container">
        <!-- Search Bar -->
        <div class="search-bar-wrap">
            <div class="search-bar">
                <div class="search-field">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    <input type="text" id="search-keyword" placeholder="Job title, keyword..." aria-label="Search keywords">
                </div>
                <div class="search-divider"></div>
                <div class="search-field">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                    <input type="text" id="search-location" placeholder="City, State..." aria-label="Location">
                </div>
                <button type="button" class="btn btn-gradient search-btn" id="search-btn">
                    Search Jobs
                </button>
            </div>
        </div>

        <div class="careers-layout">
            <!-- Sidebar Filters -->
            <aside class="filters-sidebar" id="filters-sidebar">
                <div class="filters-header">
                    <h3>Filters</h3>
                    <button type="button" class="btn-link" id="clear-filters">Clear All</button>
                </div>

                <!-- Specialty Filter -->
                <div class="filter-group">
                    <h4>Specialty</h4>
                    <div class="filter-options">
                        <label class="filter-option">
                            <input type="radio" name="specialty" value="" checked> All Specialties
                        </label>
                        <label class="filter-option">
                            <input type="radio" name="specialty" value="nursing"> Nursing
                        </label>
                        <label class="filter-option">
                            <input type="radio" name="specialty" value="allied-health"> Allied Health
                        </label>
                        <label class="filter-option">
                            <input type="radio" name="specialty" value="nonclinical"> Nonclinical
                        </label>
                        <label class="filter-option">
                            <input type="radio" name="specialty" value="pharma"> Pharma
                        </label>
                    </div>
                </div>

                <!-- Job Type Filter -->
                <div class="filter-group">
                    <h4>Job Type</h4>
                    <div class="filter-options">
                        <label class="filter-option">
                            <input type="radio" name="job_type" value="" checked> All Types
                        </label>
                        <label class="filter-option">
                            <input type="radio" name="job_type" value="full-time"> Full-Time
                        </label>
                        <label class="filter-option">
                            <input type="radio" name="job_type" value="part-time"> Part-Time
                        </label>
                        <label class="filter-option">
                            <input type="radio" name="job_type" value="contract"> Contract
                        </label>
                        <label class="filter-option">
                            <input type="radio" name="job_type" value="travel"> Travel
                        </label>
                        <label class="filter-option">
                            <input type="radio" name="job_type" value="per-diem"> Per Diem
                        </label>
                    </div>
                </div>

                <!-- Salary Slider -->
                <div class="filter-group">
                    <h4>Minimum Salary</h4>
                    <div class="salary-slider-wrap">
                        <input type="range" id="salary-slider" min="0" max="200" value="0" step="5" class="salary-slider" aria-label="Minimum salary">
                        <div class="salary-labels">
                            <span>$0</span>
                            <span id="salary-display" class="salary-value">$0k+</span>
                            <span>$200k</span>
                        </div>
                    </div>
                </div>

                <button type="button" class="btn btn-gradient btn-full mt-3" id="apply-filters-btn">Apply Filters</button>
            </aside>

            <!-- Jobs Content -->
            <div class="jobs-content">
                <!-- Results header -->
                <div class="results-header">
                    <p id="results-count" class="results-count">Loading...</p>
                    <button type="button" class="btn btn-sm btn-ghost show-filters-btn" id="show-filters-btn">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="4" y1="6" x2="20" y2="6"/><line x1="8" y1="12" x2="16" y2="12"/><line x1="11" y1="18" x2="13" y2="18"/></svg>
                        Filters
                    </button>
                </div>

                <!-- Jobs Grid -->
                <div class="jobs-grid jobs-grid--full" id="careers-jobs-grid">
                    <div class="jobs-loading">
                        <div class="loading-spinner"></div>
                        <p>Loading opportunities...</p>
                    </div>
                </div>

                <!-- Pagination -->
                <div class="pagination-wrap" id="pagination-wrap">
                    <div class="pagination" id="pagination"></div>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
// Pre-filter from URL params
(function() {
    const params = new URLSearchParams(window.location.search);
    const specialty = params.get('specialty');
    const type = params.get('type');
    if (specialty) {
        const radio = document.querySelector('input[name="specialty"][value="' + specialty + '"]');
        if (radio) radio.checked = true;
    }
    if (type) {
        const radio = document.querySelector('input[name="job_type"][value="' + type + '"]');
        if (radio) radio.checked = true;
    }
})();
</script>

<?php get_footer(); ?>
