/* png-multi.js
   Helper kecil untuk memanggil endpoint PNG (mode=json) dan mengunduh semua halaman.
   Tidak membentuk filter/kolom — filter harus dikirim dari pemanggil.
*/
(function (global) {
  function toQS(obj) {
    return Object.keys(obj || {}).map(function (k) {
      return encodeURIComponent(k) + '=' + encodeURIComponent(obj[k] == null ? '' : obj[k]);
    }).join('&');
  }

  function triggerDownloads(urls, gapMs) {
    if (!urls || !urls.length) return;
    urls.forEach(function (u, i) {
      setTimeout(function () {
        var a = document.createElement('a');
        a.href = u;
        a.download = '';   // biar pakai nama file dari server
        a.rel = 'noopener';
        document.body.appendChild(a);
        a.click();
        a.remove();
      }, i * (gapMs || 300));
    });
  }

  function downloadAll(opts) {
    // opts: { endpoint, filters, rowsPerPage=10, onStart, onDone, onError }
    var endpoint    = (opts && opts.endpoint) || '';
    var filters     = (opts && opts.filters) || {};
    var rowsPerPage = (opts && opts.rowsPerPage) || 10;
    var onStart     = (opts && opts.onStart) || function(){};
    var onDone      = (opts && opts.onDone) || function(){};
    var onError     = (opts && opts.onError) || function(){};

    if (!endpoint) { onError('Endpoint kosong'); return; }

    var url = endpoint + '?mode=json&rows_per_page=' + encodeURIComponent(rowsPerPage) + '&' + toQS(filters);

    onStart();
    fetch(url, { credentials: 'include' })
      .then(function (r) { return r.json(); })
      .then(function (res) {
        onDone();

        if (!res || !res.ok) { onError((res && res.error) || 'Gagal membuat PNG'); return; }

        var urls = [];
        if (Array.isArray(res.http_urls) && res.http_urls.length) urls = res.http_urls;
        else if (Array.isArray(res.file_urls) && res.file_urls.length) urls = res.file_urls;
        else if (res.http_url || res.file_url) urls = [res.http_url || res.file_url];

        if (!urls.length) { onError('Tidak ada file untuk diunduh.'); return; }

        triggerDownloads(urls, 300);

        if (res.pages && res.pages > 1) {
          // opsional: log
          console.log('PNG multipage:', res.pages, 'file dibuat', urls);
        }
      })
      .catch(function (err) {
        onDone();
        console.error(err);
        onError('Terjadi kesalahan saat menghubungi server.');
      });
  }

  // expose ke global
  global.PngMulti = { downloadAll: downloadAll };
})(window);
