/* كِت آند مورو — interactions */
(function () {
  'use strict';
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* configurator */
  var cfg = document.querySelector('[data-config]');
  if (cfg) {
    var jacket = cfg.querySelector('.jacket');
    var patch = cfg.querySelector('[data-patch]');
    var letters = cfg.querySelector('.j-letters');
    var map = { body: '--c-body', sleeve: '--c-sleeve', trim: '--c-trim' };

    cfg.querySelectorAll('[data-group]').forEach(function (group) {
      var key = group.dataset.group;
      group.addEventListener('click', function (e) {
        var btn = e.target.closest('.swatch');
        if (!btn) { return; }
        group.querySelectorAll('.swatch').forEach(function (s) { s.classList.remove('is-on'); });
        btn.classList.add('is-on');
        if (jacket && map[key]) { jacket.style.setProperty(map[key], btn.dataset.color); }
      });
    });

    var sizes = cfg.querySelectorAll('.size');
    sizes.forEach(function (btn) {
      btn.addEventListener('click', function () {
        sizes.forEach(function (s) { s.classList.remove('is-on'); });
        btn.classList.add('is-on');
      });
    });

    if (patch && letters) {
      patch.addEventListener('input', function () {
        var v = patch.value.replace(/[^A-Za-zء-ي]/g, '').slice(0, 3).toUpperCase();
        patch.value = v;
        letters.textContent = v || 'KM';
      });
    }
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

  /* year */
  document.querySelectorAll('.year').forEach(function (el) { el.textContent = new Date().getFullYear(); });
})();
