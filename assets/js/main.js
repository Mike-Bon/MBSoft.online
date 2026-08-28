/**
 * MBSoft — Site interactions
 * Vanilla JS, no dependencies.
 */
(function () {
  'use strict';

  /* ---------- Sticky header shadow ---------- */
  var header = document.querySelector('.site-header');
  if (header) {
    var onScroll = function () {
      header.style.boxShadow = window.scrollY > 8 ? '0 8px 24px rgba(0,0,0,0.3)' : 'none';
    };
    document.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
  }

  /* ---------- Mobile menu ---------- */
  var toggle = document.querySelector('.nav-toggle');
  var mobileMenu = document.querySelector('.mobile-menu');
  if (toggle && mobileMenu) {
    toggle.addEventListener('click', function () {
      var isOpen = mobileMenu.classList.toggle('open');
      toggle.setAttribute('aria-expanded', String(isOpen));
      document.body.style.overflow = isOpen ? 'hidden' : '';
    });
    mobileMenu.querySelectorAll('a').forEach(function (link) {
      link.addEventListener('click', function () {
        mobileMenu.classList.remove('open');
        toggle.setAttribute('aria-expanded', 'false');
        document.body.style.overflow = '';
      });
    });
  }

  /* ---------- Scroll reveal ---------- */
  var revealEls = document.querySelectorAll('[data-reveal]');
  if (revealEls.length && 'IntersectionObserver' in window) {
    var io = new IntersectionObserver(
      function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            entry.target.classList.add('in-view');
            io.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.12, rootMargin: '0px 0px -40px 0px' }
    );
    revealEls.forEach(function (el) { io.observe(el); });
  } else {
    revealEls.forEach(function (el) { el.classList.add('in-view'); });
  }

  /* ---------- Portfolio filter ---------- */
  var filterBar = document.querySelector('.filter-bar');
  if (filterBar) {
    var filterBtns = filterBar.querySelectorAll('.filter-btn');
    var projectCards = document.querySelectorAll('[data-category]');
    filterBtns.forEach(function (btn) {
      btn.addEventListener('click', function () {
        filterBtns.forEach(function (b) { b.classList.remove('active'); });
        btn.classList.add('active');
        var filter = btn.getAttribute('data-filter');
        projectCards.forEach(function (card) {
          var cats = (card.getAttribute('data-category') || '').split(' ');
          var show = filter === 'all' || cats.indexOf(filter) !== -1;
          card.style.display = show ? '' : 'none';
        });
      });
    });
  }

  /* ---------- Testimonial carousel ---------- */
  var carousel = document.querySelector('.testimonial-carousel');
  if (carousel) {
    var track = carousel.querySelector('.testimonial-slides');
    var slides = carousel.querySelectorAll('.testimonial-slide');
    var dotsWrap = carousel.querySelector('.carousel-dots');
    var prevBtn = carousel.querySelector('.carousel-prev');
    var nextBtn = carousel.querySelector('.carousel-next');
    var index = 0;
    var total = slides.length;
    var timer;

    slides.forEach(function (_, i) {
      var dot = document.createElement('button');
      dot.className = 'carousel-dot' + (i === 0 ? ' active' : '');
      dot.setAttribute('aria-label', 'Go to testimonial ' + (i + 1));
      dot.addEventListener('click', function () { goTo(i); });
      dotsWrap.appendChild(dot);
    });
    var dots = dotsWrap.querySelectorAll('.carousel-dot');

    function goTo(i) {
      index = (i + total) % total;
      track.style.transform = 'translateX(-' + (index * 100) + '%)';
      dots.forEach(function (d, di) { d.classList.toggle('active', di === index); });
    }
    function next() { goTo(index + 1); }
    function prev() { goTo(index - 1); }
    function restart() {
      clearInterval(timer);
      timer = setInterval(next, 6000);
    }

    if (nextBtn) nextBtn.addEventListener('click', function () { next(); restart(); });
    if (prevBtn) prevBtn.addEventListener('click', function () { prev(); restart(); });
    restart();
  }

  /* ---------- Contact form ---------- */
  var form = document.getElementById('contact-form');
  if (form) {
    var statusBox = document.getElementById('form-status');

    var validators = {
      name: function (v) { return v.trim().length >= 2; },
      email: function (v) { return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v.trim()); },
      phone: function (v) { return v.trim() === '' || /^[0-9+()\-.\s]{7,20}$/.test(v.trim()); },
      message: function (v) { return v.trim().length >= 10; }
    };

    function setFieldState(field, valid) {
      var wrap = field.closest('.field');
      if (!wrap) return;
      wrap.classList.toggle('invalid', !valid);
    }

    function validateForm() {
      var ok = true;
      Object.keys(validators).forEach(function (name) {
        var field = form.querySelector('[name="' + name + '"]');
        if (!field) return;
        var valid = validators[name](field.value);
        setFieldState(field, valid);
        if (!valid) ok = false;
      });
      var industry = form.querySelector('[name="industry"]');
      var projectType = form.querySelector('[name="project_type"]');
      [industry, projectType].forEach(function (field) {
        if (field && field.hasAttribute('required')) {
          var valid = field.value !== '';
          setFieldState(field, valid);
          if (!valid) ok = false;
        }
      });
      return ok;
    }

    form.addEventListener('submit', function (e) {
      e.preventDefault();
      statusBox.className = 'form-status';

      if (!validateForm()) {
        statusBox.textContent = 'Please review the highlighted fields and try again.';
        statusBox.classList.add('show', 'error');
        return;
      }

      var submitBtn = form.querySelector('[type="submit"]');
      var originalLabel = submitBtn.textContent;
      submitBtn.disabled = true;
      submitBtn.textContent = 'Sending…';

      fetch('api/contact.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: new URLSearchParams(new FormData(form))
      })
        .then(function (res) { return res.json().catch(function () { return { success: false }; }); })
        .then(function (data) {
          if (data.success) {
            statusBox.textContent = data.message || 'Thank you — your message has been sent. Our team will reach out within one business day.';
            statusBox.classList.add('show', 'success');
            form.reset();
          } else {
            statusBox.textContent = data.message || 'Something went wrong. Please try again or reach us by phone.';
            statusBox.classList.add('show', 'error');
          }
        })
        .catch(function () {
          statusBox.textContent = 'We could not reach the server. Please check your connection and try again.';
          statusBox.classList.add('show', 'error');
        })
        .finally(function () {
          submitBtn.disabled = false;
          submitBtn.textContent = originalLabel;
          statusBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
        });
    });
  }

  /* ---------- Current year in footer ---------- */
  var yearEl = document.getElementById('year');
  if (yearEl) yearEl.textContent = new Date().getFullYear();

  /* ---------- Cursor glitter (minimal gold sparkle trail) ---------- */
  var glitterCanvas = document.getElementById('glitter-canvas');
  var prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var hasFinePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;

  if (glitterCanvas && !prefersReducedMotion && hasFinePointer && glitterCanvas.getContext) {
    var ctx = glitterCanvas.getContext('2d');
    var particles = [];
    var dpr = Math.min(window.devicePixelRatio || 1, 2);
    var lastX = null, lastY = null;
    var goldTones = ['212,175,55', '232,199,102', '245,217,152', '201,154,46'];

    function resizeGlitter() {
      glitterCanvas.width = window.innerWidth * dpr;
      glitterCanvas.height = window.innerHeight * dpr;
      glitterCanvas.style.width = window.innerWidth + 'px';
      glitterCanvas.style.height = window.innerHeight + 'px';
      ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
    }
    resizeGlitter();
    window.addEventListener('resize', resizeGlitter);

    document.addEventListener('mousemove', function (e) {
      var x = e.clientX, y = e.clientY;
      var moved = lastX === null || Math.hypot(x - lastX, y - lastY) > 4;
      if (moved && particles.length < 90) {
        var count = 1 + Math.floor(Math.random() * 2);
        for (var i = 0; i < count; i++) {
          particles.push({
            x: x + (Math.random() - 0.5) * 10,
            y: y + (Math.random() - 0.5) * 10,
            vx: (Math.random() - 0.5) * 0.4,
            vy: -Math.random() * 0.5 - 0.1,
            size: Math.random() * 1.6 + 0.6,
            life: 0,
            maxLife: 500 + Math.random() * 400,
            tone: goldTones[Math.floor(Math.random() * goldTones.length)]
          });
        }
      }
      lastX = x; lastY = y;
    }, { passive: true });

    var lastFrame = performance.now();
    (function tick(now) {
      var dt = Math.min(now - lastFrame, 48);
      lastFrame = now;
      ctx.clearRect(0, 0, window.innerWidth, window.innerHeight);

      for (var i = particles.length - 1; i >= 0; i--) {
        var p = particles[i];
        p.life += dt;
        if (p.life >= p.maxLife) { particles.splice(i, 1); continue; }
        p.x += p.vx * dt * 0.06;
        p.y += p.vy * dt * 0.06;

        var t = p.life / p.maxLife;
        var alpha = t < 0.15 ? t / 0.15 : 1 - (t - 0.15) / 0.85;
        alpha = Math.max(0, Math.min(1, alpha));

        ctx.beginPath();
        ctx.arc(p.x, p.y, p.size, 0, Math.PI * 2);
        ctx.fillStyle = 'rgba(' + p.tone + ',' + (alpha * 0.9).toFixed(2) + ')';
        ctx.shadowColor = 'rgba(' + p.tone + ',' + (alpha * 0.8).toFixed(2) + ')';
        ctx.shadowBlur = 6;
        ctx.fill();
      }
      requestAnimationFrame(tick);
    })(performance.now());
  }
})();
