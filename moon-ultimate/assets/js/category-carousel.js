/**
 * MOON — shop category carousel.
 *
 * The track is a native scroll-snap strip, so touch swiping works without any
 * script. This only adds the desktop arrows and keeps them in sync, in both
 * LTR and RTL.
 */
(function () {
  'use strict';

  document.querySelectorAll('[data-moon-catcar]').forEach(function (root) {
    var track = root.querySelector('[data-moon-catcar-track]');
    var prev = root.querySelector('[data-moon-catcar-prev]');
    var next = root.querySelector('[data-moon-catcar-next]');

    if (!track || !prev || !next) {
      return;
    }

    var rtl = window.getComputedStyle(track).direction === 'rtl';
    var ticking = false;

    function update() {
      ticking = false;
      var max = track.scrollWidth - track.clientWidth;
      // Normalise: 0 at the start edge, `max` at the end edge, for LTR and RTL.
      var pos = Math.abs(track.scrollLeft);
      var overflow = max > 2;

      prev.hidden = !overflow || pos <= 2;
      next.hidden = !overflow || pos >= max - 2;
    }

    function step(direction) {
      var amount = track.clientWidth * 0.8 * direction * (rtl ? -1 : 1);
      track.scrollBy({ left: amount, behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth' });
    }

    prev.addEventListener('click', function () { step(-1); });
    next.addEventListener('click', function () { step(1); });

    track.addEventListener('scroll', function () {
      if (!ticking) {
        ticking = true;
        window.requestAnimationFrame(update);
      }
    }, { passive: true });

    if ('ResizeObserver' in window) {
      new window.ResizeObserver(update).observe(track);
    } else {
      window.addEventListener('resize', update);
    }

    update();

    // Bring the active category into view on load.
    var active = track.querySelector('.is-active');
    if (active && track.scrollWidth > track.clientWidth) {
      active.scrollIntoView({ block: 'nearest', inline: 'center' });
      update();
    }
  });
})();
