(function () {
  'use strict';
  var button = document.getElementById('moon-sample-products-start');
  if (!button || typeof MoonSampleProducts === 'undefined') return;

  var progress = document.getElementById('moon-sample-products-progress');
  var bar = document.getElementById('moon-sample-products-bar');
  var status = document.getElementById('moon-sample-products-status');
  var createdEl = document.getElementById('moon-sample-products-created');
  var skippedEl = document.getElementById('moon-sample-products-skipped');
  var failedEl = document.getElementById('moon-sample-products-failed');
  var counts = { created: 0, skipped: 0, failed: 0 };
  var running = false;

  function faNumber(value) {
    return String(value).replace(/[0-9]/g, function (digit) { return '۰۱۲۳۴۵۶۷۸۹'[Number(digit)]; });
  }
  function renderCounts() {
    createdEl.textContent = faNumber(counts.created);
    skippedEl.textContent = faNumber(counts.skipped);
    failedEl.textContent = faNumber(counts.failed);
  }
  function stop(message, isError) {
    running = false;
    button.disabled = false;
    button.textContent = 'اجرای دوباره / تکمیل محصولات';
    status.textContent = message;
    status.classList.toggle('is-error', !!isError);
  }
  function run(index, total) {
    var body = new FormData();
    body.append('action', 'moon_sample_products_import');
    body.append('nonce', MoonSampleProducts.nonce);
    body.append('index', String(index));
    fetch(MoonSampleProducts.ajaxUrl, { method: 'POST', credentials: 'same-origin', body: body })
      .then(function (response) {
        if (!response.ok) throw new Error('HTTP ' + response.status);
        return response.json();
      })
      .then(function (payload) {
        if (!payload || !payload.success || !payload.data) throw new Error((payload && payload.data && payload.data.message) || MoonSampleProducts.error);
        var data = payload.data;
        total = Number(data.total || total || 24);
        counts.created += Number(data.created || 0);
        counts.skipped += Number(data.skipped || 0);
        counts.failed += Number(data.failed || 0);
        renderCounts();
        var current = Number(data.index || 0);
        var percent = total ? Math.min(100, Math.round(current / total * 100)) : 100;
        bar.style.width = percent + '%';
        status.textContent = data.message || (faNumber(current) + ' از ' + faNumber(total));
        if (data.complete) {
          stop('تمام شد. محصولات افزوده‌شده را از بخش مدیریت محصولات بررسی کنید.', Number(data.failed || 0) > 0);
          bar.style.width = '100%';
          return;
        }
        run(current, total);
      })
      .catch(function () {
        stop(MoonSampleProducts.error + ' با فشردن دکمه می‌توانید دوباره از محل باقی‌مانده ادامه دهید.', true);
      });
  }

  button.addEventListener('click', function () {
    if (running) return;
    running = true;
    counts = { created: 0, skipped: 0, failed: 0 };
    renderCounts();
    bar.style.width = '0%';
    status.classList.remove('is-error');
    status.textContent = 'در حال بررسی محصولات…';
    progress.hidden = false;
    button.disabled = true;
    button.textContent = 'در حال افزودن…';
    run(0, 24);
  });
})();
