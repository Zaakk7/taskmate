(function () {
  'use strict';

  var STATUS_CLASS = {
    'Belum Dikerjakan': 'badge-belum',
    'Sedang Dikerjakan': 'badge-sedang',
    'Selesai': 'badge-selesai'
  };

  // Mencegah XSS: semua teks dari server di-escape sebelum masuk ke HTML
  function esc(text) {
    var d = document.createElement('div');
    d.textContent = text == null ? '' : String(text);
    return d.innerHTML;
  }

  function formatTanggal(iso) {
    var p = iso.split('-');
    return new Date(p[0], p[1] - 1, p[2]).toLocaleDateString('id-ID', {
      day: 'numeric', month: 'short', year: 'numeric'
    });
  }

  function labelSisa(n) {
    if (n < 0) return 'Terlambat ' + Math.abs(n) + ' hari';
    if (n === 0) return 'Hari ini';
    if (n === 1) return 'Besok';
    return n + ' hari lagi';
  }

  function renderRingkasan(r) {
    document.getElementById('statTotal').textContent = r.total;
    document.getElementById('statBelum').textContent = r.belum_dikerjakan;
    document.getElementById('statSedang').textContent = r.sedang_dikerjakan;
    document.getElementById('statSelesai').textContent = r.selesai;
  }

  function renderTugas(list) {
    var box = document.getElementById('taskList');
    if (!list.length) {
      box.innerHTML = '<p class="empty-state">Tidak ada tugas yang menunggu. Kerja bagus!</p>';
      return;
    }
    box.innerHTML = list.map(function (t) {
      var urgent = t.sisa_hari <= 1 ? ' urgent' : '';
      return '<div class="task-item">' +
        '<div>' +
          '<div class="task-meta">' +
            '<span class="chip chip-matkul">' + esc(t.nama_matkul) + '</span>' +
            '<span class="chip chip-due' + urgent + '">' + esc(labelSisa(t.sisa_hari)) + ' &middot; ' + esc(formatTanggal(t.deadline)) + '</span>' +
          '</div>' +
          '<div class="task-title">' + esc(t.judul_tugas) + '</div>' +
        '</div>' +
        '<span class="badge ' + (STATUS_CLASS[t.status] || '') + '">' + esc(t.status) + '</span>' +
      '</div>';
    }).join('');
  }

    function renderMatkul(data) {
    var sub = document.getElementById('matkulSub');
    var box = document.getElementById('matkulList');
    sub.textContent = data.total_mata_kuliah + ' mata kuliah \u00B7 ' + data.total_sks + ' SKS';

    if (!data.mata_kuliah.length) {
      box.innerHTML = '<p class="empty-state">Belum ada mata kuliah.</p>';
      return;
    }
    box.innerHTML = data.mata_kuliah.map(function (m) {
      return '<div class="matkul-item">' +
        '<div><div class="matkul-name">' + esc(m.nama_matkul) + '</div>' +
        '<div class="matkul-sub">' + esc(m.kode_matkul) + ' &middot; ' + esc(m.jumlah_tugas) + ' tugas</div></div>' +
        '<span class="matkul-count">' + esc(m.sks) + ' SKS</span>' +
      '</div>';
    }).join('');
  }

  function showError(message) {
    var el = document.getElementById('errorBox');
    el.textContent = message;
    el.hidden = false;
    document.getElementById('taskList').innerHTML = '';
    document.getElementById('matkulList').innerHTML = '';
  }

  // HTTP GET ke REST API
  fetch('/api/dashboard', {
    method: 'GET',
    credentials: 'same-origin',
    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
  })
    .then(function (res) {
      if (res.status === 401) { window.location.href = '/login'; return null; }
      if (!res.ok) throw new Error('HTTP ' + res.status);
      return res.json();
    })
    .then(function (data) {
      if (!data) return;
      renderRingkasan(data.ringkasan);
      renderTugas(data.tugas_mendekati_deadline);
      renderMatkul(data);
    })
    .catch(function () {
      showError('Gagal memuat data dashboard. Silakan muat ulang halaman.');
    });
})();