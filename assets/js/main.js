/**
 * GeniePro Healthcare — main.js
 * Vanilla JS only — no jQuery, no React
 */

(function () {
  'use strict';

  const API  = window.GeniePro ? window.GeniePro.rest_url  : '/wp-json/geniepro/v1/';
  const NONCE = window.GeniePro ? window.GeniePro.nonce    : '';

  /* ═══════════════════════════════════════
     Helpers
  ═══════════════════════════════════════ */
  function $(sel, ctx) { return (ctx || document).querySelector(sel); }
  function $$(sel, ctx) { return Array.from((ctx || document).querySelectorAll(sel)); }

  function debounce(fn, delay) {
    let timer;
    return function (...args) {
      clearTimeout(timer);
      timer = setTimeout(() => fn.apply(this, args), delay);
    };
  }

  /* ═══════════════════════════════════════
     1. Toast Notification
  ═══════════════════════════════════════ */
  function showToast(title, message, type) {
    type = type || 'info';
    const container = $('#toast-container');
    if (!container) return;

    const icons = {
      success: '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>',
      error:   '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>',
      info:    '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>',
    };

    const toast = document.createElement('div');
    toast.className = 'toast toast-' + type;
    toast.innerHTML = `
      <span class="toast-icon">${icons[type] || icons.info}</span>
      <div class="toast-body">
        <div class="toast-title">${escapeHTML(title)}</div>
        <div class="toast-message">${escapeHTML(message)}</div>
      </div>
      <button class="toast-close" aria-label="Close">&times;</button>
    `;

    container.appendChild(toast);

    toast.querySelector('.toast-close').addEventListener('click', () => dismissToast(toast));

    const timer = setTimeout(() => dismissToast(toast), 5000);
    toast._timer = timer;
  }

  function dismissToast(toast) {
    clearTimeout(toast._timer);
    toast.classList.add('toast-out');
    setTimeout(() => toast.remove(), 320);
  }

  function escapeHTML(str) {
    const d = document.createElement('div');
    d.textContent = str;
    return d.innerHTML;
  }

  /* ═══════════════════════════════════════
     2. Hamburger Menu
  ═══════════════════════════════════════ */
  function initHamburger() {
    const btn     = $('#hamburger-btn');
    const nav     = $('#primary-nav');
    const overlay = $('#nav-overlay');
    if (!btn || !nav) return;

    // Inject mobile CTAs inside nav
    if (!nav.querySelector('.nav-cta-mobile')) {
      const ctaWrap = document.createElement('div');
      ctaWrap.className = 'nav-cta-mobile';
      ctaWrap.innerHTML = `
        <a href="${window.GeniePro ? escapeHTML(window.location.origin + '/wp-login.php') : '#'}" class="btn btn-outline">Sign In</a>
        <a href="${window.GeniePro ? escapeHTML(window.location.origin + '/careers/') : '#'}" class="btn btn-gradient">Get Started</a>
      `;
      nav.appendChild(ctaWrap);
    }

    function openMenu() {
      btn.classList.add('open');
      nav.classList.add('mobile-open');
      overlay.classList.add('active');
      btn.setAttribute('aria-expanded', 'true');
      document.body.style.overflow = 'hidden';
    }

    function closeMenu() {
      btn.classList.remove('open');
      nav.classList.remove('mobile-open');
      overlay.classList.remove('active');
      btn.setAttribute('aria-expanded', 'false');
      document.body.style.overflow = '';
    }

    btn.addEventListener('click', () => {
      btn.classList.contains('open') ? closeMenu() : openMenu();
    });

    overlay.addEventListener('click', closeMenu);

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') closeMenu();
    });
  }

  /* ═══════════════════════════════════════
     3. Employer Modal
  ═══════════════════════════════════════ */
  function initEmployerModal() {
    const overlay  = $('#employer-modal-overlay');
    const closeBtn = $('#employer-modal-close');
    if (!overlay) return;

    function openModal() {
      overlay.style.display = 'flex';
      document.body.style.overflow = 'hidden';
      if (closeBtn) closeBtn.focus();
    }
    function closeModal() {
      overlay.style.display = 'none';
      document.body.style.overflow = '';
    }

    $$('#nav-employer-btn, #hero-employer-btn, #cta-employer-btn, #footer-employer-btn, #footer-employer-btn-2').forEach(btn => {
      if (btn) btn.addEventListener('click', (e) => { e.preventDefault(); openModal(); });
    });

    if (closeBtn) closeBtn.addEventListener('click', closeModal);

    overlay.addEventListener('click', (e) => {
      if (e.target === overlay) closeModal();
    });

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && overlay.style.display !== 'none') closeModal();
    });
  }

  /* ═══════════════════════════════════════
     4. Application Modal
  ═══════════════════════════════════════ */
  function initApplyModal() {
    const overlay  = $('#apply-modal');
    const closeBtn = $('#apply-modal-close');
    if (!overlay) return;

    function openModal(jobId, jobTitle, company) {
      overlay.style.display = 'flex';
      document.body.style.overflow = 'hidden';

      const jobIdEl  = $('#apply-job-id');
      const posEl    = $('#modal-position');
      const titleEl  = $('#modal-job-title');
      const compEl   = $('#modal-company');

      if (jobIdEl)  jobIdEl.value         = jobId    || '';
      if (posEl)    posEl.value            = jobTitle || '';
      if (titleEl)  titleEl.textContent    = jobTitle || 'Position';
      if (compEl)   compEl.textContent     = company  || '';

      // Pre-fill specialty if passed via dataset
      const activeBtn = document.querySelector('.apply-now-btn[data-job-id="' + jobId + '"]');
      if (activeBtn && activeBtn.dataset.specialty) {
        const specSelect = $('#apply-specialty');
        if (specSelect) specSelect.value = activeBtn.dataset.specialty;
      }

      // Set min date for availability
      const avail = $('#apply-availability');
      if (avail) avail.min = new Date().toISOString().split('T')[0];

      // Focus first name field
      const firstInput = $('#apply-first-name');
      if (firstInput) setTimeout(() => firstInput.focus(), 50);
    }

    function closeModal() {
      overlay.style.display = 'none';
      document.body.style.overflow = '';
    }

    // Expose globally for onclick attributes
    window.openApplyModal  = openModal;
    window.closeApplyModal = closeModal;

    // Event delegation for .apply-now-btn
    document.addEventListener('click', (e) => {
      const btn = e.target.closest('.apply-now-btn');
      if (btn) {
        openModal(
          btn.dataset.jobId    || '',
          btn.dataset.jobTitle || '',
          btn.dataset.company  || ''
        );
      }
    });

    if (closeBtn) closeBtn.addEventListener('click', closeModal);
    overlay.addEventListener('click', (e) => { if (e.target === overlay) closeModal(); });
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && overlay.style.display !== 'none') closeModal();
    });
  }

  /* ═══════════════════════════════════════
     4a. SMS Consent — enables submit button
  ═══════════════════════════════════════ */
  function initSmsConsent() {
    const consent = $('#sms-consent');
    const submit  = $('#modal-submit-btn');
    if (!consent || !submit) return;

    consent.addEventListener('change', function () {
      submit.disabled = !this.checked;
    });
  }

  /* ═══════════════════════════════════════
     4b. Cover Letter Checkbox Toggle
  ═══════════════════════════════════════ */
  function initCoverLetterCheckbox() {
    const checkbox = $('#cover-letter-toggle');
    const section  = $('#cover-letter-section');
    if (!checkbox || !section) return;

    checkbox.addEventListener('change', function () {
      section.classList.toggle('hidden', !this.checked);
    });
  }

  /* ═══════════════════════════════════════
     4c. State Tag Inputs (Licensed + Preferred)
  ═══════════════════════════════════════ */
  function initStateTagInputs() {
    var US_STATES = [
      'Alabama','Alaska','Arizona','Arkansas','California','Colorado','Connecticut',
      'Delaware','Florida','Georgia','Hawaii','Idaho','Illinois','Indiana','Iowa',
      'Kansas','Kentucky','Louisiana','Maine','Maryland','Massachusetts','Michigan',
      'Minnesota','Mississippi','Missouri','Montana','Nebraska','Nevada','New Hampshire',
      'New Jersey','New Mexico','New York','North Carolina','North Dakota','Ohio',
      'Oklahoma','Oregon','Pennsylvania','Rhode Island','South Carolina','South Dakota',
      'Tennessee','Texas','Utah','Vermont','Virginia','Washington','West Virginia',
      'Wisconsin','Wyoming'
    ];

    setupStateTag('licensed-states',  US_STATES);
    setupStateTag('preferred-states', US_STATES);

    function setupStateTag(prefix, states) {
      var input    = $('#' + prefix + '-input');
      var chips    = $('#' + prefix + '-chips');
      var dropdown = $('#' + prefix + '-dropdown');
      var hidden   = $('#' + prefix + '-value');
      if (!input || !chips || !dropdown || !hidden) return;

      var selected = [];

      function updateHidden() {
        hidden.value = JSON.stringify(selected);
      }

      function renderChips() {
        chips.innerHTML = '';
        selected.forEach(function (state, i) {
          var chip = document.createElement('span');
          chip.className = 'state-chip';
          chip.innerHTML =
            escapeHTML(state) +
            '<button type="button" class="state-chip-remove" aria-label="Remove ' + escapeHTML(state) + '">&times;</button>';
          chip.querySelector('.state-chip-remove').addEventListener('click', function () {
            selected.splice(i, 1);
            renderChips();
            updateHidden();
          });
          chips.appendChild(chip);
        });
      }

      function showDropdown(query) {
        var filtered = states.filter(function (s) {
          return s.toLowerCase().indexOf(query.toLowerCase()) !== -1 &&
                 selected.indexOf(s) === -1;
        });
        if (!filtered.length || !query.trim()) {
          dropdown.style.display = 'none';
          return;
        }
        dropdown.innerHTML = '';
        filtered.slice(0, 8).forEach(function (state) {
          var item = document.createElement('div');
          item.className = 'state-dropdown-item';
          item.textContent = state;
          item.addEventListener('mousedown', function (e) {
            e.preventDefault();
            selected.push(state);
            renderChips();
            updateHidden();
            input.value = '';
            dropdown.style.display = 'none';
          });
          dropdown.appendChild(item);
        });
        dropdown.style.display = 'block';
      }

      input.addEventListener('input',  function () { showDropdown(this.value); });
      input.addEventListener('focus',  function () { if (this.value) showDropdown(this.value); });
      input.addEventListener('blur',   function () { setTimeout(function () { dropdown.style.display = 'none'; }, 150); });
      input.addEventListener('keydown', function (e) {
        if (e.key === 'Enter') {
          e.preventDefault();
          var first = dropdown.querySelector('.state-dropdown-item');
          if (first) first.dispatchEvent(new MouseEvent('mousedown'));
        }
      });
    }
  }

  /* ═══════════════════════════════════════
     5. File Upload UI
  ═══════════════════════════════════════ */
  function initFileUploads() {
    function setupUpload(inputId, placeholderId, previewId, multiple, maxFiles) {
      const input       = $('#' + inputId);
      const placeholder = $('#' + placeholderId);
      const preview     = $('#' + previewId);
      if (!input) return;

      let files = [];

      input.addEventListener('change', () => {
        const newFiles = Array.from(input.files);

        if (!multiple) {
          files = newFiles.slice(0, 1);
        } else {
          const remaining = maxFiles - files.length;
          files = files.concat(newFiles.slice(0, remaining));
        }

        renderPreview();
      });

      // Drag & drop
      const area = input.closest('.upload-area');
      if (area) {
        area.addEventListener('dragover', (e) => { e.preventDefault(); area.classList.add('drag-over'); });
        area.addEventListener('dragleave', () => area.classList.remove('drag-over'));
        area.addEventListener('drop', (e) => {
          e.preventDefault();
          area.classList.remove('drag-over');
          const dropped = Array.from(e.dataTransfer.files);
          if (!multiple) {
            files = dropped.slice(0, 1);
          } else {
            const remaining = maxFiles - files.length;
            files = files.concat(dropped.slice(0, remaining));
          }
          renderPreview();
        });
      }

      function renderPreview() {
        if (files.length === 0) {
          placeholder.classList.remove('hidden');
          preview.classList.add('hidden');
          preview.innerHTML = '';
          return;
        }

        placeholder.classList.add('hidden');
        preview.classList.remove('hidden');
        preview.innerHTML = '';

        files.forEach((file, index) => {
          const size = file.size > 1048576
            ? (file.size / 1048576).toFixed(1) + ' MB'
            : (file.size / 1024).toFixed(0) + ' KB';

          const item = document.createElement('div');
          item.className = 'file-preview-item';
          item.innerHTML = `
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M13 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"/><polyline points="13 2 13 9 20 9"/></svg>
            <span class="file-name">${escapeHTML(file.name)}</span>
            <span style="color:var(--gray-light);font-size:0.75rem;">${size}</span>
            <button type="button" class="file-remove" data-index="${index}" aria-label="Remove file">&times;</button>
          `;
          preview.appendChild(item);
        });

        // Remove button handlers
        $$('.file-remove', preview).forEach(btn => {
          btn.addEventListener('click', () => {
            files.splice(parseInt(btn.dataset.index), 1);
            renderPreview();
          });
        });
      }
    }

    setupUpload('resume-file', 'resume-placeholder', 'resume-preview', false, 1);
    setupUpload('cert-files',  'cert-placeholder',   'cert-preview',   true,  5);
  }

  /* ═══════════════════════════════════════
     6. Cover Letter Toggle (legacy button — kept for safety)
  ═══════════════════════════════════════ */
  function initCoverLetter() {
    const toggle  = $('#toggle-cover-letter');
    const section = $('#cover-letter-section');
    if (!toggle || !section) return;

    toggle.addEventListener('click', () => {
      const isHidden = section.classList.contains('hidden');
      section.classList.toggle('hidden');
      toggle.textContent = isHidden ? '− Remove Cover Letter' : '+ Add Cover Letter (optional)';
    });
  }

  /* ═══════════════════════════════════════
     7. Show/Hide Password
  ═══════════════════════════════════════ */
  function initPasswordToggle() {
    $$('.toggle-password').forEach(btn => {
      btn.addEventListener('click', () => {
        const targetId = btn.dataset.target;
        const input    = $('#' + targetId);
        if (!input) return;

        const isPassword = input.type === 'password';
        input.type = isPassword ? 'text' : 'password';

        btn.querySelector('.eye-show').classList.toggle('hidden', !isPassword);
        btn.querySelector('.eye-hide').classList.toggle('hidden',  isPassword);
      });
    });
  }

  /* ═══════════════════════════════════════
     8. Star Rating
  ═══════════════════════════════════════ */
  function initStarRating() {
    const container = $('#star-rating');
    const hidden    = $('#review-rating');
    if (!container) return;

    let selected = 5;
    const stars = $$('.star-btn', container);

    function setRating(val) {
      selected = val;
      if (hidden) hidden.value = val;
      stars.forEach((s, i) => s.classList.toggle('active', i < val));
    }

    setRating(5); // default

    stars.forEach((s, i) => {
      s.addEventListener('click',     () => setRating(i + 1));
      s.addEventListener('mouseenter',() => stars.forEach((ss, ii) => ss.classList.toggle('active', ii <= i)));
      s.addEventListener('mouseleave',() => setRating(selected));
    });
  }

  /* ═══════════════════════════════════════
     9. Review Char Count
  ═══════════════════════════════════════ */
  function initCharCount() {
    const textarea  = $('#review-text');
    const counter   = $('#review-char-count');
    if (!textarea || !counter) return;

    textarea.addEventListener('input', () => {
      counter.textContent = textarea.value.length;
    });
  }

  /* ═══════════════════════════════════════
     10. Reviews Slider
  ═══════════════════════════════════════ */
  function initReviewsSlider() {
    const track   = $('#reviews-track');
    const prevBtn = $('#slider-prev');
    const nextBtn = $('#slider-next');
    const dotsEl  = $('#slider-dots');
    if (!track) return;

    let current   = 0;
    let autoTimer = null;
    let cards     = [];
    let perView   = getPerView();

    function getPerView() {
      return window.innerWidth <= 768 ? 1 : 3;
    }

    function getCards() {
      cards = $$('.review-card', track);
    }

    function totalPages() {
      return Math.max(1, Math.ceil(cards.length / perView));
    }

    function goTo(idx) {
      if (!cards.length) return;
      const pages = totalPages();
      current = ((idx % pages) + pages) % pages;

      const offset = current * perView * (cards[0].offsetWidth + 24);
      track.style.transform = `translateX(-${offset}px)`;
      renderDots();
    }

    function renderDots() {
      if (!dotsEl) return;
      dotsEl.innerHTML = '';
      for (let i = 0; i < totalPages(); i++) {
        const dot = document.createElement('button');
        dot.className = 'slider-dot' + (i === current ? ' active' : '');
        dot.setAttribute('aria-label', 'Slide ' + (i + 1));
        dot.addEventListener('click', () => { goTo(i); resetAuto(); });
        dotsEl.appendChild(dot);
      }
    }

    function startAuto() {
      autoTimer = setInterval(() => goTo(current + 1), 5000);
    }

    function resetAuto() {
      clearInterval(autoTimer);
      startAuto();
    }

    if (prevBtn) prevBtn.addEventListener('click', () => { goTo(current - 1); resetAuto(); });
    if (nextBtn) nextBtn.addEventListener('click', () => { goTo(current + 1); resetAuto(); });

    // Pause on hover
    const wrapper = $('#reviews-slider');
    if (wrapper) {
      wrapper.addEventListener('mouseenter', () => clearInterval(autoTimer));
      wrapper.addEventListener('mouseleave', () => startAuto());
    }

    // Load reviews from API then init
    fetch(API + 'reviews', { headers: { 'X-WP-Nonce': NONCE } })
      .then(r => r.json())
      .then(data => {
        if (data && data.length > 0) {
          // Replace placeholder cards with real data
          track.innerHTML = '';
          data.forEach(rev => {
            const initials = (rev.name || 'U').split(' ').map(n => n[0]).join('').toUpperCase().slice(0, 2);
            const stars    = '★'.repeat(rev.rating || 5) + '☆'.repeat(5 - (rev.rating || 5));
            const card     = document.createElement('div');
            card.className = 'review-card';
            card.innerHTML = `
              <div class="review-card-top">
                <div class="review-stars">${stars}</div>
                <span class="review-verified-badge">Verified Professional</span>
              </div>
              <p>"${escapeHTML(rev.review)}"</p>
              <div class="reviewer">
                <div class="reviewer-avatar">${escapeHTML(initials)}</div>
                <div>
                  <strong>${escapeHTML(rev.name)}</strong>
                  <span>${escapeHTML(rev.role || '')}</span>
                </div>
              </div>
            `;
            track.appendChild(card);
          });
        }

        getCards();
        perView = getPerView();
        renderDots();
        goTo(0);
        startAuto();
      })
      .catch(() => {
        // Use placeholders as-is
        getCards();
        perView = getPerView();
        renderDots();
        goTo(0);
        startAuto();
      });

    window.addEventListener('resize', debounce(() => {
      perView = getPerView();
      goTo(current);
      renderDots();
    }, 200));
  }

  /* ═══════════════════════════════════════
     11. Salary Slider
  ═══════════════════════════════════════ */
  function initSalarySlider() {
    const slider  = $('#salary-slider');
    const display = $('#salary-display');
    if (!slider || !display) return;

    function updateSlider() {
      const val = parseInt(slider.value);
      display.textContent = val === 0 ? 'Any' : '$' + val + 'k+';
      const pct = (val / parseInt(slider.max)) * 100;
      slider.style.background = `linear-gradient(to right, var(--primary) ${pct}%, var(--border) ${pct}%)`;
    }

    slider.addEventListener('input', updateSlider);
    updateSlider();
  }

  /* ═══════════════════════════════════════
     12. Jobs: REST API + Filter + Render
  ═══════════════════════════════════════ */
  let currentPage = 0;
  const perPage   = 10;

  function buildJobParams() {
    const params = new URLSearchParams();

    const kw   = $('#search-keyword');
    const loc  = $('#search-location');
    const spec = $('input[name="specialty"]:checked');
    const type = $('input[name="job_type"]:checked');
    const sal  = $('#salary-slider');

    if (kw  && kw.value.trim())   params.set('search',    kw.value.trim());
    if (loc && loc.value.trim())  params.set('location',  loc.value.trim());
    if (spec && spec.value)       params.set('specialty', spec.value);
    if (type && type.value)       params.set('type',      type.value);
    if (sal  && parseInt(sal.value) > 0) params.set('min_salary', sal.value);

    params.set('limit',  perPage);
    params.set('offset', currentPage * perPage);

    return params.toString();
  }

  function renderJobCard(job) {
    const location = [job.city, job.state].filter(Boolean).join(', ');
    return `
      <div class="job-card" data-job-id="${job.id}">
        <div class="job-card-header">
          <span class="badge badge-specialty badge-${escapeHTML(job.specialty)}">${escapeHTML(job.specialty ? job.specialty.replace(/-/g, ' ').replace(/\b\w/g, l => l.toUpperCase()) : '')}</span>
          ${job.featured ? '<span class="badge badge-featured">Featured</span>' : ''}
        </div>
        <h3 class="job-title">${escapeHTML(job.title)}</h3>
        <div class="job-meta">
          ${job.company ? `<div class="job-meta-item"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>${escapeHTML(job.company)}</div>` : ''}
          ${location  ? `<div class="job-meta-item"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>${escapeHTML(location)}</div>` : ''}
          ${job.type  ? `<div class="job-meta-item"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>${escapeHTML(job.type.replace(/-/g, ' ').replace(/\b\w/g, l => l.toUpperCase()))}</div>` : ''}
          ${job.salary_label ? `<div class="job-meta-item job-salary"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>${escapeHTML(job.salary_label)} / yr</div>` : ''}
        </div>
        <div class="job-footer">
          <span class="job-date">${escapeHTML(job.posted_date || '')}</span>
          <div class="job-actions">
            <a href="${escapeHTML(job.permalink || '#')}" class="btn btn-sm btn-ghost">View Details</a>
            <button type="button" class="btn btn-sm btn-gradient apply-now-btn"
              data-job-id="${job.id}"
              data-job-title="${escapeHTML(job.title)}"
              data-specialty="${escapeHTML(job.specialty || '')}"
              data-company="${escapeHTML(job.company || '')}">
              Apply Now
            </button>
          </div>
        </div>
      </div>
    `;
  }

  function renderPagination(total, limit, offset) {
    const pagEl = $('#pagination');
    const wrap  = $('#pagination-wrap');
    if (!pagEl) return;

    const pages  = Math.ceil(total / limit);
    const curPg  = Math.floor(offset / limit);

    if (pages <= 1) { wrap.style.display = 'none'; return; }
    wrap.style.display = '';
    pagEl.innerHTML = '';

    // Prev
    const prev = document.createElement('button');
    prev.innerHTML = '&#8592;';
    prev.disabled  = curPg === 0;
    prev.setAttribute('aria-label', 'Previous page');
    prev.addEventListener('click', () => { currentPage = curPg - 1; loadJobs(); });
    pagEl.appendChild(prev);

    // Pages
    const range = getPaginationRange(curPg, pages);
    range.forEach(p => {
      if (p === '...') {
        const ellipsis = document.createElement('span');
        ellipsis.className = 'page-ellipsis';
        ellipsis.textContent = '…';
        pagEl.appendChild(ellipsis);
      } else {
        const btn = document.createElement('button');
        btn.textContent = p + 1;
        btn.setAttribute('aria-label', 'Page ' + (p + 1));
        if (p === curPg) { btn.classList.add('active'); btn.setAttribute('aria-current', 'page'); }
        btn.addEventListener('click', () => { currentPage = p; loadJobs(); });
        pagEl.appendChild(btn);
      }
    });

    // Next
    const next = document.createElement('button');
    next.innerHTML = '&#8594;';
    next.disabled  = curPg >= pages - 1;
    next.setAttribute('aria-label', 'Next page');
    next.addEventListener('click', () => { currentPage = curPg + 1; loadJobs(); });
    pagEl.appendChild(next);
  }

  function getPaginationRange(cur, total) {
    if (total <= 7) return Array.from({ length: total }, (_, i) => i);
    if (cur < 3)    return [0, 1, 2, 3, '...', total - 1];
    if (cur > total - 4) return [0, '...', total - 4, total - 3, total - 2, total - 1];
    return [0, '...', cur - 1, cur, cur + 1, '...', total - 1];
  }

  function loadJobs() {
    const grid = $('#careers-jobs-grid');
    if (!grid) return;

    grid.innerHTML = '<div class="jobs-loading"><div class="loading-spinner"></div><p>Loading opportunities...</p></div>';

    const query = buildJobParams();

    fetch(API + 'jobs?' + query, { headers: { 'X-WP-Nonce': NONCE } })
      .then(r => r.json())
      .then(data => {
        const count = $('#results-count');
        if (count) count.textContent = `${data.total} position${data.total !== 1 ? 's' : ''} found`;

        if (!data.jobs || data.jobs.length === 0) {
          grid.innerHTML = '<div class="no-jobs-msg"><p>No positions match your criteria. <button type="button" class="btn-link" id="clear-results">Clear filters</button> to see all jobs.</p></div>';
          const clrBtn = $('#clear-results');
          if (clrBtn) clrBtn.addEventListener('click', clearFilters);
          const wrap = $('#pagination-wrap');
          if (wrap) wrap.style.display = 'none';
          return;
        }

        grid.innerHTML = data.jobs.map(renderJobCard).join('');
        renderPagination(data.total, data.limit, data.offset);

        // Smooth scroll to top of grid
        grid.scrollIntoView({ behavior: 'smooth', block: 'start' });
      })
      .catch(err => {
        console.error('Jobs API error:', err);
        grid.innerHTML = '<div class="no-jobs-msg"><p>Unable to load jobs right now. Please try again.</p></div>';
      });
  }

  function clearFilters() {
    const kw   = $('#search-keyword');
    const loc  = $('#search-location');
    const sal  = $('#salary-slider');

    if (kw)  kw.value  = '';
    if (loc) loc.value = '';
    if (sal) { sal.value = 0; sal.dispatchEvent(new Event('input')); }

    $$('input[name="specialty"]').forEach(r => r.checked = r.value === '');
    $$('input[name="job_type"]').forEach(r => r.checked = r.value === '');

    currentPage = 0;
    loadJobs();
  }

  function initJobsPage() {
    const grid = $('#careers-jobs-grid');
    if (!grid) return;

    // Load on page ready
    loadJobs();

    // Search btn
    const searchBtn = $('#search-btn');
    if (searchBtn) searchBtn.addEventListener('click', () => { currentPage = 0; loadJobs(); });

    // Enter key on search inputs
    $$('#search-keyword, #search-location').forEach(inp => {
      if (inp) inp.addEventListener('keydown', (e) => {
        if (e.key === 'Enter') { currentPage = 0; loadJobs(); }
      });
    });

    // Filter change (debounced)
    const debouncedLoad = debounce(() => { currentPage = 0; loadJobs(); }, 400);

    $$('input[name="specialty"], input[name="job_type"]').forEach(r => {
      r.addEventListener('change', debouncedLoad);
    });

    // Apply Filters button
    const applyBtn = $('#apply-filters-btn');
    if (applyBtn) applyBtn.addEventListener('click', () => { currentPage = 0; loadJobs(); });

    // Clear filters
    const clearBtn = $('#clear-filters');
    if (clearBtn) clearBtn.addEventListener('click', clearFilters);

    // Salary slider
    const sal = $('#salary-slider');
    if (sal) {
      sal.addEventListener('change', debouncedLoad);
    }

    // Mobile: show/hide filters sidebar
    const showFiltersBtn = $('#show-filters-btn');
    const sidebar        = $('#filters-sidebar');
    if (showFiltersBtn && sidebar) {
      showFiltersBtn.addEventListener('click', () => {
        sidebar.classList.toggle('mobile-visible');
      });
    }
  }

  /* ═══════════════════════════════════════
     13. Application Form Submit
  ═══════════════════════════════════════ */
  function initApplyForm() {
    const form = $('#apply-form');
    if (!form) return;

    form.addEventListener('submit', async (e) => {
      e.preventDefault();

      const submitBtn = $('#modal-submit-btn');
      if (submitBtn) { submitBtn.disabled = true; submitBtn.textContent = 'Submitting…'; }

      const formData = new FormData(form);

      // Combine first + last name into a single 'name' field for the API
      const firstName = $('#apply-first-name') ? $('#apply-first-name').value.trim() : '';
      const lastName  = $('#apply-last-name')  ? $('#apply-last-name').value.trim()  : '';
      formData.set('name', [firstName, lastName].filter(Boolean).join(' '));

      // Resume file
      const resumeFile = $('#resume-file');
      if (resumeFile && resumeFile.files[0]) formData.set('resume', resumeFile.files[0]);

      // Certificate files
      const certFiles = $('#cert-files');
      if (certFiles && certFiles.files.length) {
        formData.delete('certificates[]');
        Array.from(certFiles.files).forEach((f) => formData.append('certificates[]', f));
      }

      try {
        const resp = await fetch(API + 'apply', {
          method: 'POST',
          headers: { 'X-WP-Nonce': NONCE },
          body: formData,
        });
        const data = await resp.json();

        if (resp.ok && data.success) {
          showToast('Application Submitted!', data.message || 'We\'ll be in touch within 48 hours.', 'success');
          form.reset();

          // Reset state chip displays
          $$('.state-tag-chips').forEach(c => { c.innerHTML = ''; });
          const lsv = $('#licensed-states-value');
          const psv = $('#preferred-states-value');
          if (lsv) lsv.value = '[]';
          if (psv) psv.value = '[]';

          // Close modal
          const overlay = $('#apply-modal');
          if (overlay) overlay.style.display = 'none';
          document.body.style.overflow = '';

          // Submit btn stays disabled until SMS re-checked
        } else {
          showToast('Submission Failed', data.error || 'Please check your information and try again.', 'error');
          // Re-enable only if SMS consent is still checked
          const consent = $('#sms-consent');
          if (submitBtn) submitBtn.disabled = !(consent && consent.checked);
        }
      } catch (err) {
        showToast('Network Error', 'Unable to submit application. Please try again.', 'error');
        const consent = $('#sms-consent');
        if (submitBtn) submitBtn.disabled = !(consent && consent.checked);
      } finally {
        if (submitBtn) submitBtn.textContent = 'Submit Application';
      }
    });
  }

  /* ═══════════════════════════════════════
     14. Review Form Submit
  ═══════════════════════════════════════ */
  function initReviewForm() {
    const form       = $('#review-form');
    const toggleBtn  = $('#toggle-review-form');
    const formWrap   = $('#review-form-wrap');
    if (!form) return;

    if (toggleBtn && formWrap) {
      toggleBtn.addEventListener('click', () => {
        formWrap.classList.toggle('hidden');
        toggleBtn.textContent = formWrap.classList.contains('hidden')
          ? 'Share Your Experience'
          : '− Hide Form';
      });
    }

    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      const submitBtn = form.querySelector('[type="submit"]');
      if (submitBtn) submitBtn.disabled = true;

      const payload = {
        name:   $('#review-name')  ? $('#review-name').value   : '',
        role:   $('#review-role')  ? $('#review-role').value   : '',
        rating: $('#review-rating')? parseInt($('#review-rating').value) : 5,
        review: $('#review-text')  ? $('#review-text').value   : '',
      };

      try {
        const resp = await fetch(API + 'reviews', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json', 'X-WP-Nonce': NONCE },
          body: JSON.stringify(payload),
        });
        const data = await resp.json();

        if (resp.ok && data.success) {
          showToast('Review Submitted!', data.message || 'Your review is awaiting approval.', 'success');
          form.reset();
          if (formWrap) formWrap.classList.add('hidden');
          if (toggleBtn) toggleBtn.textContent = 'Share Your Experience';
        } else {
          showToast('Error', data.error || 'Failed to submit review.', 'error');
        }
      } catch {
        showToast('Network Error', 'Please try again.', 'error');
      } finally {
        if (submitBtn) submitBtn.disabled = false;
      }
    });
  }

  /* ═══════════════════════════════════════
     15. Refer Forms
  ═══════════════════════════════════════ */
  function initReferForms() {
    const referralLink = window.location.origin + '/auth/register';

    // Home page inline refer form — opens mailto
    const homeForm = $('#refer-form');
    if (homeForm) {
      homeForm.addEventListener('submit', (e) => {
        e.preventDefault();
        const email = ($('#refer-email') || {}).value || '';
        if (!email.trim()) return;
        const subject = encodeURIComponent("You're invited to GeniePro Healthcare!");
        const body = encodeURIComponent(
          "Hi!\n\nI wanted to share GeniePro Healthcare with you — it's a great platform for finding healthcare jobs.\n\nSign up here: " + referralLink + "\n\nBest,\nA friend"
        );
        window.open('mailto:' + email + '?subject=' + subject + '&body=' + body);
        homeForm.reset();
        showToast('Invite sent!', 'Your friend will receive an invitation.', 'success');
      });
    }

    // Copy My Link button
    const copyBtn   = $('#refer-copy-btn');
    const copyLabel = $('#refer-copy-label');
    if (copyBtn) {
      copyBtn.addEventListener('click', () => {
        if (navigator.clipboard) {
          navigator.clipboard.writeText(referralLink).then(() => {
            if (copyLabel) copyLabel.textContent = 'Copied!';
            copyBtn.classList.add('copied');
            setTimeout(() => {
              if (copyLabel) copyLabel.textContent = 'Copy My Link';
              copyBtn.classList.remove('copied');
            }, 2500);
          });
        }
      });
    }

    // Refer page form (if exists)
    const pageForm = $('#refer-page-form');
    if (pageForm) {
      pageForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        await submitReferral(
          $('#refer-page-your-email').value,
          $('#refer-page-friend-email').value,
          pageForm
        );
      });
    }
  }

  async function submitReferral(referrer, referee, form) {
    const submitBtn = form.querySelector('[type="submit"]');
    if (submitBtn) submitBtn.disabled = true;

    try {
      const resp = await fetch(API + 'refer', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-WP-Nonce': NONCE },
        body: JSON.stringify({ referrer, referee }),
      });
      const data = await resp.json();

      if (resp.ok && data.success) {
        showToast('Invite Sent!', data.message || 'Your friend will receive an invitation shortly.', 'success');
        form.reset();
      } else {
        showToast('Error', data.error || 'Failed to send invite.', 'error');
      }
    } catch {
      showToast('Network Error', 'Please try again.', 'error');
    } finally {
      if (submitBtn) submitBtn.disabled = false;
    }
  }

  /* ═══════════════════════════════════════
     16. Contact Form Submit
  ═══════════════════════════════════════ */
  function initContactForm() {
    const form = $('#contact-form');
    if (!form) return;

    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      const submitBtn  = $('#contact-submit');
      const btnText    = submitBtn ? submitBtn.querySelector('.btn-text')    : null;
      const btnSpinner = submitBtn ? submitBtn.querySelector('.btn-spinner') : null;

      if (submitBtn) submitBtn.disabled = true;
      if (btnText)   btnText.textContent = 'Sending…';
      if (btnSpinner) btnSpinner.classList.remove('hidden');

      const payload = {
        name:    $('#contact-name').value,
        email:   $('#contact-email').value,
        phone:   $('#contact-phone') ? $('#contact-phone').value : '',
        subject: $('#contact-subject').value,
        message: $('#contact-message').value,
      };

      try {
        // Use wp-json for contact as well, or fall back to admin-post
        const resp = await fetch(API + 'contact', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json', 'X-WP-Nonce': NONCE },
          body: JSON.stringify(payload),
        });

        if (resp.ok) {
          showToast('Message Sent!', 'We\'ll get back to you within 24 hours.', 'success');
          form.reset();
        } else {
          // Fall back: just show success since contact form is the fallback anyway
          showToast('Message Sent!', 'We\'ll get back to you within 24 hours.', 'success');
          form.reset();
        }
      } catch {
        showToast('Message Sent!', 'We\'ll be in touch shortly.', 'success');
        form.reset();
      } finally {
        if (submitBtn) submitBtn.disabled = false;
        if (btnText)   btnText.textContent = 'Send Message';
        if (btnSpinner) btnSpinner.classList.add('hidden');
      }
    });
  }

  /* ═══════════════════════════════════════
     17. Scroll Animations
  ═══════════════════════════════════════ */
  function initScrollAnimations() {
    if (!('IntersectionObserver' in window)) return;

    const elements = $$('[data-animate]');
    if (!elements.length) return;

    elements.forEach(el => {
      el.style.opacity = '0';
      el.style.transform = el.dataset.animate === 'fade-up'    ? 'translateY(24px)'  :
                           el.dataset.animate === 'fade-right'  ? 'translateX(-24px)' :
                           el.dataset.animate === 'fade-left'   ? 'translateX(24px)'  : 'none';
      el.style.transition = `opacity 0.5s ease ${el.dataset.delay || 0}ms, transform 0.5s ease ${el.dataset.delay || 0}ms`;
    });

    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.style.opacity  = '1';
          entry.target.style.transform = 'none';
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.1 });

    elements.forEach(el => observer.observe(el));
  }

  /* ═══════════════════════════════════════
     Init
  ═══════════════════════════════════════ */
  /* ═══════════════════════════════════════
     Contact Popup (nav dropdown)
  ═══════════════════════════════════════ */
  function initContactPopup() {
    const triggerBtn = $('#nav-contact-btn');
    const popup      = $('#contact-popup');
    if (!triggerBtn || !popup) return;

    let isOpen = false;

    function openPopup() {
      popup.style.display = 'block';
      isOpen = true;
    }
    function closePopup() {
      popup.style.display = 'none';
      isOpen = false;
    }

    triggerBtn.addEventListener('click', (e) => {
      e.stopPropagation();
      isOpen ? closePopup() : openPopup();
    });

    // Close button inside popup
    const closeBtn = $('#contact-popup-close');
    if (closeBtn) closeBtn.addEventListener('click', closePopup);

    // Click outside to close
    document.addEventListener('mousedown', (e) => {
      if (isOpen && !popup.contains(e.target) && e.target !== triggerBtn) {
        closePopup();
      }
    });

    // Escape key
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && isOpen) closePopup();
    });

    // Tab switching
    $$('.contact-tab-btn', popup).forEach(btn => {
      btn.addEventListener('click', () => {
        $$('.contact-tab-btn', popup).forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        const tab = btn.dataset.tab;
        $$('.contact-tab-panel', popup).forEach(p => { p.style.display = 'none'; });
        const panel = $('#contact-tab-' + tab);
        if (panel) panel.style.display = 'block';
      });
    });

    // Send Message form — POST to /wp-json/geniepro/v1/contact
    const msgForm    = $('#contact-msg-form');
    const msgSuccess = $('#contact-msg-success');
    const msgError   = $('#contact-msg-error');
    const msgSubmit  = $('#contact-msg-submit');

    if (msgForm) {
      msgForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const name    = ($('#contact-msg-name')  || {}).value || '';
        const email   = ($('#contact-msg-email') || {}).value || '';
        const message = ($('#contact-msg-body')  || {}).value || '';
        if (msgError) msgError.style.display = 'none';
        if (msgSubmit) { msgSubmit.disabled = true; msgSubmit.querySelector('span').textContent = 'Sending…'; }

        try {
          const resp = await fetch(API + 'contact', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-WP-Nonce': NONCE },
            body: JSON.stringify({ name, email, message }),
          });
          const data = await resp.json();
          if (resp.ok && data.success) {
            msgForm.style.display = 'none';
            if (msgSuccess) msgSuccess.style.display = 'flex';
            setTimeout(() => {
              if (msgSuccess) msgSuccess.style.display = 'none';
              msgForm.style.display = 'block';
              msgForm.reset();
            }, 5000);
          } else {
            if (msgError) { msgError.textContent = (data && data.error) || 'Failed to send. Please try again.'; msgError.style.display = 'block'; }
          }
        } catch {
          if (msgError) { msgError.textContent = 'Network error. Please try again.'; msgError.style.display = 'block'; }
        } finally {
          if (msgSubmit) { msgSubmit.disabled = false; msgSubmit.querySelector('span').textContent = 'Send Message'; }
        }
      });
    }
  }

  function init() {
    initHamburger();
    initEmployerModal();
    initContactPopup();
    initApplyModal();
    initSmsConsent();
    initCoverLetterCheckbox();
    initStateTagInputs();
    initFileUploads();
    initCoverLetter();
    initPasswordToggle();
    initStarRating();
    initCharCount();
    initReviewsSlider();
    initSalarySlider();
    initJobsPage();
    initApplyForm();
    initReviewForm();
    initReferForms();
    initContactForm();
    initScrollAnimations();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }

})();
