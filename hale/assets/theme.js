/* هيل — interactions: draggable clothing rail */
(function () {
  'use strict';
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  var rail = document.querySelector('[data-track]');
  if (rail) {
    var down = false, startX = 0, startScroll = 0, moved = 0;

    rail.addEventListener('pointerdown', function (e) {
      if (e.pointerType === 'mouse' && e.button !== 0) { return; }
      down = true; moved = 0;
      startX = e.clientX;
      startScroll = rail.scrollLeft;
      rail.classList.add('is-drag');
    });

    rail.addEventListener('pointermove', function (e) {
      if (!down) { return; }
      var dx = e.clientX - startX;
      moved = Math.max(moved, Math.abs(dx));
      rail.scrollLeft = startScroll - dx;
      if (Math.abs(dx) > 6) { e.preventDefault(); }
    });

    function end() {
      down = false;
      rail.classList.remove('is-drag');
    }
    rail.addEventListener('pointerup', end);
    rail.addEventListener('pointercancel', end);
    rail.addEventListener('pointerleave', end);

    /* keyboard scroll */
    rail.addEventListener('keydown', function (e) {
      if (e.key === 'ArrowLeft') { rail.scrollLeft -= 180; }
      if (e.key === 'ArrowRight') { rail.scrollLeft += 180; }
    });

    /* select a hanger */
    var dTitle = document.querySelector('[data-d-title]');
    var dNote = document.querySelector('[data-d-note]');
    var dPrice = document.querySelector('[data-d-price]');
    rail.querySelectorAll('.hanger').forEach(function (item) {
      item.addEventListener('click', function () {
        if (moved > 10) { return; }
        rail.querySelectorAll('.hanger').forEach(function (x) { x.classList.remove('is-on'); });
        item.classList.add('is-on');
        if (dTitle) { dTitle.textContent = item.dataset.title || ''; }
        if (dNote) { dNote.textContent = item.dataset.note || ''; }
        if (dPrice) { dPrice.textContent = item.dataset.price || ''; }
        var r = item.getBoundingClientRect(), rr = rail.getBoundingClientRect();
        rail.scrollTo({ left: rail.scrollLeft + (r.left - rr.left) - (rr.width - r.width) / 2, behavior: reduce ? 'auto' : 'smooth' });
      });
    });
  }

  /* mobile nav */
  var toggle = document.querySelector('.menu-toggle');
  var nav = document.querySelector('.site-nav');
  if (toggle && nav) {
    toggle.addEventListener('click', function () {
      var open = nav.classList.toggle('is-open');
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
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
