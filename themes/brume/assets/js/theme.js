/* بْروم — interactions */
(function () {
  'use strict';

  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* hero entrance */
  var hero = document.querySelector('[data-hero]');
  if (hero) {
    var arch = hero.querySelector('[data-arch]');
    var bottle = hero.querySelector('[data-bottle]');
    requestAnimationFrame(function () {
      hero.classList.add('is-ready');
      if (!reduce) {
        if (arch) { arch.style.transition = 'transform 1.1s cubic-bezier(.2,.7,.2,1)'; arch.style.transform = 'scaleY(1)'; }
        if (bottle) { bottle.style.transition = 'opacity 1s ease .25s, transform 1.2s cubic-bezier(.2,.7,.2,1) .25s'; bottle.style.opacity = '1'; bottle.style.transform = 'none'; }
      }
    });
    if (!reduce) {
      if (arch) { arch.style.transform = 'scaleY(.72)'; }
      if (bottle) { bottle.style.opacity = '0'; bottle.style.transform = 'translateY(26px)'; }
    }
  }

  /* shade swatches: arch colour + label + bottle tint */
  var swatches = document.querySelectorAll('.swatch');
  var label = document.querySelector('[data-swatch-label]');
  swatches.forEach(function (btn) {
    btn.addEventListener('click', function () {
      swatches.forEach(function (b) { b.classList.remove('is-active'); });
      btn.classList.add('is-active');
      var root = document.documentElement;
      if (btn.dataset.arch) root.style.setProperty('--arch', btn.dataset.arch);
      if (btn.dataset.tint) root.style.setProperty('--liquid', btn.dataset.tint);
      if (label && btn.dataset.label) label.textContent = btn.dataset.label;
      var img = document.querySelector('.hero-bottle img');
      if (img) {
        img.style.transition = 'filter .6s ease';
        img.style.filter = 'hue-rotate(' + (btn.dataset.tint === '#E8B4A0' ? '-14deg' : btn.dataset.tint === '#9DB39A' ? '58deg' : btn.dataset.tint === '#D9A93B' ? '18deg' : btn.dataset.tint === '#B7A6D6' ? '-46deg' : '0deg') + ')';
      }
    });
  });

  /* reveal on scroll */
  var items = document.querySelectorAll('[data-reveal]');
  if ('IntersectionObserver' in window && items.length) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) {
        if (e.isIntersecting) { e.target.classList.add('is-in'); io.unobserve(e.target); }
      });
    }, { threshold: 0.12, rootMargin: '0px 0px -8% 0px' });
    items.forEach(function (el) { io.observe(el); });
  } else {
    items.forEach(function (el) { el.classList.add('is-in'); });
  }
  if (reduce) { items.forEach(function (el) { el.classList.add('is-in'); }); }

  /* mobile menu */
  var toggle = document.querySelector('.menu-toggle');
  var nav = document.querySelector('.site-nav');
  if (toggle && nav) {
    toggle.addEventListener('click', function () {
      var open = nav.classList.toggle('is-open');
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
  }

  /* year */
  document.querySelectorAll('.year').forEach(function (el) { el.textContent = new Date().getFullYear(); });
})();
