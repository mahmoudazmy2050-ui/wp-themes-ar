/* مارجيناليا — mood picker */
(function () {
  'use strict';
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var HINTS = {
    'هدوء': 'هدوء: روايات بطيئة، وصف كتير، وأحداث قليلة. اختار مزاج تاني لو مش ده اللي في دماغك.',
    'سفر': 'سفر: رحلات ويوميات ومذكرات من بلاد تانية، وخرايط في أول الكتاب.',
    'شتا': 'شتا: حاجات تقيلة ومظلمة، بتتقري تحت بطانية.',
    'حاجة تقيلة': 'حاجة تقيلة: فلسفة وتاريخ ومقالات طويلة، على راحتك.',
    'حاجة خفيفة': 'حاجة خفيفة: مقالات قصيرة وشعر، تخلصها في مشوار.'
  };

  var hero = document.querySelector('[data-moods]');
  var hint = document.querySelector('[data-mood-hint]');
  if (hero) {
    hero.querySelectorAll('.mood').forEach(function (b) {
      b.addEventListener('click', function () {
        hero.querySelectorAll('.mood').forEach(function (x) { x.classList.remove('is-on'); });
        b.classList.add('is-on');
        if (hint) { hint.textContent = HINTS[b.dataset.mood] || ''; }
        hero.querySelectorAll('.shelf-books .bk').forEach(function (bk, i) {
          bk.style.transform = 'translateY(-' + (4 + (i % 3) * 5) + 'px)';
          setTimeout(function () { bk.style.transform = ''; }, 320);
        });
      });
    });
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
