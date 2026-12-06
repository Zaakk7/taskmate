window.TaskMate = (function () {
  'use strict';

  var csrfMeta = document.querySelector('meta[name="csrf-token"]');

  // Mencegah XSS: teks dari server di-escape sebelum dimasukkan ke HTML
  function esc(text) {
    var d = document.createElement('div');
    d.textContent = text == null ? '' : String(text);
    return d.innerHTML;
  }

  function request(method, url, body) {
    var options = {
      method: method,
      credentials: 'same-origin',
      headers: {
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
        'X-CSRF-TOKEN': csrfMeta ? csrfMeta.getAttribute('content') : ''
      }
    };
    if (body !== undefined) {
      options.headers['Content-Type'] = 'application/json';
      options.body = JSON.stringify(body);
    }

    return fetch(url, options).then(function (res) {
      // 401 = belum login, 419 = sesi / token CSRF kedaluwarsa
      if (res.status === 401 || res.status === 419) {
        window.location.href = '/login';
        return new Promise(function () {}); // hentikan proses, halaman sedang berpindah
      }
      return res.json().catch(function () { return {}; }).then(function (data) {
        if (!res.ok) {
          var message = data.message || 'Terjadi kesalahan pada server.';
          if (res.status === 403) message = 'Anda tidak memiliki akses ke data ini.';
          if (res.status === 404) message = 'Data tidak ditemukan.';
          if (res.status >= 500) message = 'Terjadi kesalahan pada server. Silakan coba lagi.';

          var err = new Error(message);
          err.status = res.status;
          err.errors = data.errors || {};
          throw err;
        }
        return data;
      });
    });
  }

  return {
    esc: esc,
    get:   function (url) { return request('GET', url); },
    post:  function (url, body) { return request('POST', url, body); },
    put:   function (url, body) { return request('PUT', url, body); },
    patch: function (url, body) { return request('PATCH', url, body); },
    del:   function (url) { return request('DELETE', url); }
  };
})();