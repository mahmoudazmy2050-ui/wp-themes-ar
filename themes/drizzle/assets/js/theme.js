/* درِزل — colour drag + dots */
(function () {
  'use strict';
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var hero = document.querySelector('[data-hero]');
  if (hero) {
    var stage = hero.querySelector('[data-drag]');
    var dots = hero.querySelectorAll('.dot');

    function apply(bg, coat, coat2) {
      hero.style.setProperty('--bg', bg);
      hero.style.setProperty('--coat', coat);
      hero.style.setProperty('--coat2', coat2);
    }

    dots.forEach(function (d, i) {
      d.addEventListener('click', function () {
        dots.forEach(function (x) { x.classList.remove('is-on'); });
        d.classList.add('is-on');
        apply(d.dataset.bg, d.dataset.coat, d.dataset.coat2);
      });
    });

    if (stage) {
      var sx = null, index = 0;
      function pick(i) {
        index = (i + dots.length) % dots.length;
        var d = dots[index];
        dots.forEach(function (x) { x.classList.remove('is-on'); });
        d.classList.add('is-on');
        apply(d.dataset.bg, d.dataset.coat, d.dataset.coat2);
      }
      stage.addEventListener('pointerdown', function (e) { sx = e.clientX; });
      stage.addEventListener('pointerup', function (e) {
        if (sx === null) { return; }
        var dx = e.clientX - sx;
        sx = null;
        if (Math.abs(dx) > 40) { pick(index + (dx < 0 ? 1 : -1)); }
      });
      stage.addEventListener('pointercancel', function () { sx = null; });
      stage.addEventListener('keydown', function (e) {
        if (e.key === 'ArrowLeft') { pick(index - 1); }
        if (e.key === 'ArrowRight') { pick(index + 1); }
      });
    }
  }

  var toggle = document.querySelector('.menu-toggle');
  var nav = document.querySelector('.site-nav');
  if (toggle && nav) {
    toggle.addEventListener('click', function () {
      var open = nav.classList.toggle('is-open');
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
  }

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
