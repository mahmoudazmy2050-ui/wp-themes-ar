/* أُتساف — interactions */
(function () {
  'use strict';
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* occasion switcher */
  var hero = document.querySelector('[data-occasion]');
  if (hero) {
    var title = hero.querySelector('[data-hero-title]');
    var note = hero.querySelector('[data-hero-note]');
    var btn = hero.querySelector('.btn-ink');
    hero.querySelectorAll('.occ').forEach(function (o) {
      o.addEventListener('click', function () {
        hero.querySelectorAll('.occ').forEach(function (x) { x.classList.remove('is-on'); });
        o.classList.add('is-on');
        hero.style.setProperty('--accent', o.dataset.acc);
        if (title && o.dataset.title) { title.textContent = o.dataset.title; }
        if (note && o.dataset.note) { note.textContent = o.dataset.note; }
        if (btn) { btn.style.background = o.dataset.acc; }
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
