(function () {
  'use strict';
  var article = document.querySelector('[data-moon-reading]');
  if (!article) return;
  var bar = document.querySelector('[data-moon-reading-progress]');
  var ticking = false;
  function update() {
    ticking = false;
    if (!bar) return;
    var rect = article.getBoundingClientRect();
    var top = window.pageYOffset + rect.top;
    var total = Math.max(1, article.offsetHeight - window.innerHeight);
    var progress = Math.min(1, Math.max(0, (window.pageYOffset - top) / total));
    bar.style.transform = 'scaleX(' + progress + ')';
  }
  function onScroll() {
    if (!ticking) {
      ticking = true;
      window.requestAnimationFrame(update);
    }
  }
  window.addEventListener('scroll', onScroll, { passive: true });
  window.addEventListener('resize', onScroll);
  update();
  document.addEventListener('click', function (event) {
    var button = event.target.closest('[data-moon-copy-link]');
    if (!button) return;
    var url = button.getAttribute('data-moon-copy-link');
    if (navigator.clipboard && navigator.clipboard.writeText) {
      navigator.clipboard.writeText(url).then(function () {
        button.textContent = 'کپی شد';
      }).catch(function () { window.prompt('لینک مقاله:', url); });
    } else {
      window.prompt('لینک مقاله:', url);
    }
  });
})();
