/* ڤيلو — bike configurator */
(function () {
  'use strict';
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var root = document.querySelector('[data-velo]');

  if (root) {
    var BASE = 8500;
    var priceEl = root.querySelector('[data-price]');
    var rack = 450;

    function fmt(n) {
      var s = String(n).replace(/\B(?=(\d{3})+(?!\d))/g, '٬');
      return s.replace(/[0-9]/g, function (d) { return '٠١٢٣٤٥٦٧٨٩'[+d]; }) + ' ج.م';
    }
    function update() {
      if (priceEl) {
        priceEl.textContent = fmt(BASE + rack);
        priceEl.style.color = '#1F3A93';
        setTimeout(function () { priceEl.style.color = ''; }, 400);
      }
    }

    root.querySelectorAll('[data-group="frame"] .sw').forEach(function (b) {
      b.addEventListener('click', function () {
        root.querySelectorAll('[data-group="frame"] .sw').forEach(function (x) { x.classList.remove('is-on'); });
        b.classList.add('is-on');
        root.style.setProperty('--frame', b.dataset.val);
      });
    });

    root.querySelectorAll('[data-group="saddle"] .sw').forEach(function (b) {
      b.addEventListener('click', function () {
        root.querySelectorAll('[data-group="saddle"] .sw').forEach(function (x) { x.classList.remove('is-on'); });
        b.classList.add('is-on');
        root.style.setProperty('--saddle', b.dataset.val);
      });
    });

    root.querySelectorAll('[data-group="extra"] .extra').forEach(function (b) {
      b.addEventListener('click', function () {
        root.querySelectorAll('[data-group="extra"] .extra').forEach(function (x) { x.classList.remove('is-on'); });
        b.classList.add('is-on');
        rack = parseInt(b.dataset.add || '0', 10);
        root.style.setProperty('--rack', b.dataset.rack || '0');
        update();
      });
    });

    update();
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
