/* رِفت — zipper hero */
(function () {
  'use strict';
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  var hero = document.querySelector('[data-zip]');
  var slider = document.querySelector('[data-zip-slider]');
  if (hero && slider) {
    var open = 0;
    var dragging = false;
    var startY = 0;
    var startOpen = 0;

    function set(v) {
      open = Math.max(0, Math.min(1, v));
      hero.style.setProperty('--open', open.toFixed(3));
      slider.setAttribute('aria-valuenow', Math.round(open * 100));
    }

    function yOf(e) { return e.touches ? e.touches[0].clientY : e.clientY; }

    function down(e) {
      dragging = true;
      startY = yOf(e);
      startOpen = open;
      slider.setPointerCapture && e.pointerId !== undefined && slider.setPointerCapture(e.pointerId);
      e.preventDefault();
    }

    function move(e) {
      if (!dragging) { return; }
      var h = hero.getBoundingClientRect().height || 600;
      set(startOpen + (yOf(e) - startY) / (h * 0.62));
      e.preventDefault();
    }

    function up() { dragging = false; }

    slider.addEventListener('pointerdown', down);
    slider.addEventListener('pointermove', move);
    slider.addEventListener('pointerup', up);
    slider.addEventListener('pointercancel', up);
    /* touch fallback for older browsers */
    slider.addEventListener('touchstart', down, { passive: false });
    slider.addEventListener('touchmove', move, { passive: false });
    slider.addEventListener('touchend', up);

    /* click / keyboard toggle */
    slider.addEventListener('click', function () {
      if (dragging) { return; }
      set(open > 0.5 ? 0 : 1);
    });
    slider.addEventListener('keydown', function (e) {
      if (e.key === 'ArrowDown' || e.key === 'Enter' || e.key === ' ') { set(open + 0.2); e.preventDefault(); }
      if (e.key === 'ArrowUp') { set(open - 0.2); e.preventDefault(); }
    });

    /* gentle first hint */
    if (!reduce) {
      setTimeout(function () { set(0.14); setTimeout(function () { set(0); }, 900); }, 1400);
    }
  }

  /* mobile nav */
  var toggle = document.querySelector('.menu-toggle');
  var nav = document.querySelector('.site-nav');
  if (toggle && nav) {
    toggle.addEventListener('click', function () {
      var isOpen = nav.classList.toggle('is-open');
      toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    });
  }

  /* reveal */
  var items = document.querySelectorAll('[data-reveal]');
  if ('IntersectionObserver' in window && !reduce) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) { if (e.isIntersecting) { e.target.classList.add('is-in'); io.unobserve(e.target); } });
    }, { threshold: 0.12, rootMargin: '0px 0px -6% 0px' });
    items.forEach(function (el) { io.observe(el); });
  } else {
    items.forEach(function (el) { el.classList.add('is-in'); });
  }

  document.querySelectorAll('.year').forEach(function (el) { el.textContent = new Date().getFullYear(); });
})();
