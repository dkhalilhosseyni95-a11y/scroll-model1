/*!
 * MOON — one-click demo import.
 *
 * Runs the importer step by step over AJAX so the browser never waits on one
 * long request, and reports progress as each step comes back.
 */
(function () {
  'use strict';

  var root = document.querySelector('[data-moon-demo]');

  if (!root || typeof window.MoonDemo === 'undefined') {
    return;
  }

  var button = root.querySelector('[data-moon-demo-run]');
  var progress = root.querySelector('[data-moon-demo-progress]');
  var bar = root.querySelector('[data-moon-demo-bar]');
  var status = root.querySelector('[data-moon-demo-status]');
  var log = root.querySelector('[data-moon-demo-log]');
  var replace = root.querySelector('[name="replace"]');
  var resetDesign = root.querySelector('[name="reset_design"]');
  var running = false;

  function say(message, tone) {
    status.textContent = message;
    status.className = 'moon-demo__status' + (tone ? ' is-' + tone : '');
  }

  function addLog(message) {
    var item = document.createElement('li');
    item.textContent = message;
    log.appendChild(item);
    log.scrollTop = log.scrollHeight;
  }

  function request(step) {
    var body = new URLSearchParams();
    body.append('action', 'moon_demo_import');
    body.append('nonce', window.MoonDemo.nonce);
    body.append('step', step);
    body.append('replace', replace && replace.checked ? '1' : '0');
    body.append('reset_design', resetDesign && resetDesign.checked ? '1' : '0');

    return fetch(window.MoonDemo.ajaxUrl, {
      method: 'POST',
      credentials: 'same-origin',
      body: body
    }).then(function (response) {
      return response.json();
    }).then(function (json) {
      if (!json || !json.success) {
        throw new Error((json && json.data && json.data.message) || window.MoonDemo.error);
      }

      return json.data;
    });
  }

  function run() {
    if (running) {
      return;
    }

    if (!window.confirm(window.MoonDemo.confirm)) {
      return;
    }

    running = true;
    button.disabled = true;
    progress.hidden = false;
    log.textContent = '';
    bar.style.width = '0%';
    say('در حال آماده‌سازی…');

    var step = 'prepare';
    var guard = 0;

    function next() {
      if (guard++ > 60) {
        throw new Error(window.MoonDemo.error);
      }

      return request(step).then(function (data) {
        if (data.message) {
          addLog(data.message);
        }

        var total = Number(data.total) || 1;
        var done = Number(data.done) || 0;
        bar.style.width = Math.min(100, Math.round((done / total) * 100)) + '%';

        if (data.finished) {
          bar.style.width = '100%';
          say(data.message || 'ایمپورت کامل شد.', 'success');
          running = false;
          button.disabled = false;

          if (data.counts) {
            ['products', 'posts'].forEach(function (key) {
              var cell = document.querySelector('[data-moon-demo-count="' + key + '"]');

              if (cell && typeof data.counts[key] !== 'undefined') {
                cell.textContent = Number(data.counts[key]).toLocaleString('fa-IR');
              }
            });
          }

          return;
        }

        say('در حال ایمپورت… ' + Math.min(100, Math.round((done / total) * 100)) + '٪');
        step = data.next;

        return next();
      });
    }

    next().catch(function (error) {
      running = false;
      button.disabled = false;
      say(error.message || window.MoonDemo.error, 'error');
    });
  }

  button.addEventListener('click', run);
})();
