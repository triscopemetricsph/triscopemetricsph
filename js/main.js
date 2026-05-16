/**
 * THESIS PROGRESS WEBSITE — main.js
 * Handles: sticky nav, hamburger, scroll animations, progress bars, gallery filter, form validation
 */

(function () {
  'use strict';

  /* ── Sticky nav shadow on scroll ── */
  const nav = document.querySelector('.topnav');
  if (nav) {
    window.addEventListener('scroll', () => {
      nav.style.boxShadow = window.scrollY > 10
        ? '0 4px 24px rgba(26,30,50,.12)'
        : '0 2px 8px rgba(26,30,50,.06)';
    });
  }

  /* ── Hamburger toggle ── */
  const hamburger  = document.querySelector('.nav-hamburger');
  const navLinks   = document.querySelector('.nav-links');
  if (hamburger && navLinks) {
    hamburger.addEventListener('click', () => {
      navLinks.classList.toggle('open');
      hamburger.setAttribute('aria-expanded', navLinks.classList.contains('open'));
    });
    /* Close when a link is clicked */
    navLinks.querySelectorAll('a').forEach(link => {
      link.addEventListener('click', () => navLinks.classList.remove('open'));
    });
  }

  /* ── Scroll fade-in observer ── */
  const fadeEls = document.querySelectorAll('.fade-in');
  if (fadeEls.length) {
    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('visible');
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.12 });
    fadeEls.forEach(el => observer.observe(el));
  }

  /* ── Animate progress bars when visible ── */
  const bars = document.querySelectorAll('.progress-bar-fill[data-width]');
  if (bars.length) {
    const barObserver = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          const bar = entry.target;
          bar.style.width = bar.dataset.width + '%';
          barObserver.unobserve(bar);
        }
      });
    }, { threshold: 0.3 });
    bars.forEach(bar => {
      bar.style.width = '0';
      barObserver.observe(bar);
    });
  }

  /* ── Gallery filter ── */
  const filterBtns = document.querySelectorAll('.filter-btn');
  const galleryItems = document.querySelectorAll('.gallery-item');
  if (filterBtns.length && galleryItems.length) {
    filterBtns.forEach(btn => {
      btn.addEventListener('click', () => {
        filterBtns.forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        const cat = btn.dataset.filter;
        galleryItems.forEach(item => {
          const show = cat === 'all' || item.dataset.category === cat;
          item.style.display = show ? 'block' : 'none';
          if (show) item.style.animation = 'fadeInUp .4s ease both';
        });
      });
    });
  }

  /* ── Contact form validation ── */
  const form = document.getElementById('contactForm');
  if (form) {
    form.addEventListener('submit', (e) => {
      let valid = true;
      const fields = ['name', 'email', 'message'];
      fields.forEach(id => {
        const input = document.getElementById(id);
        const errEl = document.getElementById(id + 'Error');
        if (!input) return;
        const val = input.value.trim();
        let errMsg = '';
        if (!val) {
          errMsg = 'This field is required.';
        } else if (id === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val)) {
          errMsg = 'Please enter a valid email address.';
        }
        if (errMsg) {
          valid = false;
          input.classList.add('error');
          if (errEl) errEl.textContent = errMsg;
        } else {
          input.classList.remove('error');
          if (errEl) errEl.textContent = '';
        }
      });
      if (!valid) e.preventDefault();
    });

    /* Clear error on input */
    form.querySelectorAll('input, textarea').forEach(input => {
      input.addEventListener('input', () => {
        input.classList.remove('error');
        const err = document.getElementById(input.id + 'Error');
        if (err) err.textContent = '';
      });
    });
  }

  /* ── Smooth active nav link highlight ── */
  const currentPage = window.location.pathname.split('/').pop() || 'index.php';
  document.querySelectorAll('.nav-links a').forEach(a => {
    const href = a.getAttribute('href') || '';
    if (href === currentPage || (currentPage === '' && href === 'index.php')) {
      a.classList.add('active');
    }
  });

})();
