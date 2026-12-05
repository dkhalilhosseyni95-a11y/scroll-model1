/**
 * MOON — account screens: password visibility toggle.
 *
 * Progressive enhancement only: every form works without this script. The
 * toggle never touches form submission, names or values.
 */
(function () {
  'use strict';

  var LABEL_SHOW = 'نمایش رمز عبور';
  var LABEL_HIDE = 'پنهان کردن رمز عبور';
  var ICON_SHOW = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"/><circle cx="12" cy="12" r="3"/></svg>';
  var ICON_HIDE = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M10.733 5.076a10.744 10.744 0 0 1 11.205 6.575 1 1 0 0 1 0 .696 10.747 10.747 0 0 1-1.444 2.49"/><path d="M14.084 14.158a3 3 0 0 1-4.242-4.242"/><path d="M17.479 17.499a10.75 10.75 0 0 1-15.417-5.151 1 1 0 0 1 0-.696 10.75 10.75 0 0 1 4.446-5.143"/><path d="m2 2 20 20"/></svg>';

  function enhance(input) {
    if (input.dataset.moonPw || !input.parentNode) {
      return;
    }

    input.dataset.moonPw = '1';

    var wrap = document.createElement('span');
    wrap.className = 'moon-password';
    input.parentNode.insertBefore(wrap, input);
    wrap.appendChild(input);

    var button = document.createElement('button');
    button.type = 'button';
    button.className = 'moon-password__toggle';
    button.setAttribute('aria-label', LABEL_SHOW);
    button.setAttribute('aria-pressed', 'false');
    button.innerHTML = ICON_SHOW;

    button.addEventListener('click', function () {
      var visible = input.type === 'password';
      input.type = visible ? 'text' : 'password';
      button.setAttribute('aria-pressed', visible ? 'true' : 'false');
      button.setAttribute('aria-label', visible ? LABEL_HIDE : LABEL_SHOW);
      button.innerHTML = visible ? ICON_HIDE : ICON_SHOW;
    });

    wrap.appendChild(button);
  }

  function init() {
    document.querySelectorAll('.moon-account input[type="password"], .moon-auth input[type="password"]').forEach(enhance);
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
