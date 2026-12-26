/* مِتّي — interactions */
(function () {
  'use strict';
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* flavour switcher */
  var hero = document.querySelector('[data-flavour]');
  if (hero) {
    var ghost = hero.querySelector('[data-ghost]');
    var label = hero.querySelector('[data-jar-label]');
    var title = hero.querySelector('.hero-title');
    hero.querySelectorAll('.flavour').forEach(function (btn) {
      btn.addEventListener('click', function () {
        hero.querySelectorAll('.flavour').forEach(function (b) { b.classList.remove('is-on'); });
        btn.classList.add('is-on');
        var word = btn.dataset.word || '';
        hero.style.setProperty('--accent', btn.dataset.color || '#E39B2E');
        if (ghost) { ghost.textContent = word; }
        if (label) { label.textContent = btn.dataset.label || word; }
        if (title) { title.textContent = word; }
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

  /* add to cart feedback */
  document.querySelectorAll('.add').forEach(function (btn) {
    btn.addEventListener('click', function () {
      btn.textContent = '✓';
      setTimeout(function () { btn.textContent = '+'; }, 1200);
    });
  });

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
