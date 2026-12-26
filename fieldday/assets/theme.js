/* فيلد داي — interactions */
(function () {
  'use strict';
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* countdown */
  document.querySelectorAll('[data-countdown]').forEach(function (box) {
    var target = new Date(box.dataset.date || '').getTime();
    if (isNaN(target)) { return; }
    var cells = { d: box.querySelector('[data-cd="d"]'), h: box.querySelector('[data-cd="h"]'), m: box.querySelector('[data-cd="m"]'), s: box.querySelector('[data-cd="s"]') };
    function pad(n) { return String(n).padStart(2, '0'); }
    function tick() {
      var diff = target - Date.now();
      if (diff < 0) { diff = 0; }
      var d = Math.floor(diff / 86400000);
      var h = Math.floor(diff / 3600000) % 24;
      var m = Math.floor(diff / 60000) % 60;
      var s = Math.floor(diff / 1000) % 60;
      if (cells.d) { cells.d.textContent = pad(d); }
      if (cells.h) { cells.h.textContent = pad(h); }
      if (cells.m) { cells.m.textContent = pad(m); }
      if (cells.s) { cells.s.textContent = pad(s); }
    }
    tick();
    setInterval(tick, 1000);
  });

  /* reveal */
  var items = document.querySelectorAll('[data-reveal]');
  if ('IntersectionObserver' in window && !reduce) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) { if (e.isIntersecting) { e.target.classList.add('is-in'); io.unobserve(e.target); } });
    }, { threshold: 0.1, rootMargin: '0px 0px -6% 0px' });
    items.forEach(function (el) { io.observe(el); });
  } else {
    items.forEach(function (el) { el.classList.add('is-in'); });
  }

  /* hero letter drift */
  var hero = document.querySelector('[data-hero]');
  if (hero && !reduce) {
    var lines = hero.querySelectorAll('.hero-word .line');
    window.addEventListener('scroll', function () {
      var y = Math.min(window.scrollY, 700);
      lines.forEach(function (line, i) {
        line.style.transform = 'translate3d(' + (i === 0 ? -y * 0.05 : y * 0.05) + 'px,' + (-y * 0.02) + 'px,0)';
      });
    }, { passive: true });
  }

  /* menu */
  var toggle = document.querySelector('.menu-toggle');
  var nav = document.querySelector('.site-nav');
  if (toggle && nav) {
    toggle.addEventListener('click', function () {
      var open = nav.classList.toggle('is-open');
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
  }

  document.querySelectorAll('.year').forEach(function (el) { el.textContent = new Date().getFullYear(); });
})();
