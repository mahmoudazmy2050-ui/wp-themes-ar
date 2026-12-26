/* تافت — interactions */
(function () {
  'use strict';
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* age picker */
  var ages = document.querySelector('[data-ages]');
  var hint = document.querySelector('[data-age-hint]');
  if (ages) {
    ages.addEventListener('click', function (e) {
      var btn = e.target.closest('.age');
      if (!btn) { return; }
      ages.querySelectorAll('.age').forEach(function (b) { b.classList.remove('is-on'); });
      btn.classList.add('is-on');
      if (hint) { hint.textContent = 'هناكل مقاسات ' + btn.dataset.age + ': بنفصّل واسع شوية عشان الطفل يكبر فيه، والمقاسات بالسنتيمتر في جدول كل قطعة.'; }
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

  /* garments sway */
  var garments = document.querySelectorAll('.garment');
  if (garments.length && !reduce) {
    garments.forEach(function (el, i) {
      el.animate(
        [{ transform: 'rotate(' + (i % 2 ? -1.2 : 1.2) + 'deg)' }, { transform: 'rotate(' + (i % 2 ? 1.2 : -1.2) + 'deg)' }],
        { duration: 4200 + i * 420, iterations: Infinity, direction: 'alternate', easing: 'ease-in-out' }
      );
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
