(function () {
  'use strict';

  var T = window.TaskMate;
  var esc = T.esc;
  var $ = function (id) { return document.getElementById(id); };

  var STATUSES = ['Belum Dikerjakan', 'Sedang Dikerjakan', 'Selesai'];
  var STATUS_CLASS = {
    'Belum Dikerjakan': 's-belum',
    'Sedang Dikerjakan': 's-sedang',
    'Selesai': 's-selesai'
  };

  var state = {
    page: 1, search: '', matkul: '', status: '', urut: 'asc',
    rows: {}, deletingId: null
  };

  var ICON_EDIT = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"/></svg>';
  var ICON_DELETE = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M8 6V4h8v2"/><path d="M19 6l-1 14H6L5 6"/></svg>';

  function showToast(message, isError) {
    var el = $('toast');
    el.textContent = message;
    el.className = 'toast' + (isError ? ' error' : '');
    el.hidden = false;
    clearTimeout(showToast.timer);
    showToast.timer = setTimeout(function () { el.hidden = true; }, 3500);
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

  function filterAktif() {
    return !!(state.search || state.matkul || state.status);
  }

  function statusSelect(t) {
    return '<select class="status-select ' + STATUS_CLASS[t.status] + '" data-id="' + esc(t.id_tugas) + '" aria-label="Ubah status tugas">' +
      STATUSES.map(function (s) {
        return '<option value="' + esc(s) + '"' + (s === t.status ? ' selected' : '') + '>' + esc(s) + '</option>';
      }).join('') +
    '</select>';
  }

  /* ---------- Render ---------- */

  function renderStats(r) {
    $('statTotal').textContent = r.total;
    $('statBelum').textContent = r.belum_dikerjakan;
    $('statSedang').textContent = r.sedang_dikerjakan;
    $('statSelesai').textContent = r.selesai;
  }

  function renderTabCounts(j) {
    $('cntSemua').textContent = j.semua;
    $('cntBelum').textContent = j.belum_dikerjakan;
    $('cntSedang').textContent = j.sedang_dikerjakan;
    $('cntSelesai').textContent = j.selesai;
  }

  function renderRows(list) {
    var body = $('tbody');
    state.rows = {};

    if (!list.length) {
      var msg = filterAktif()
        ? 'Tidak ada tugas yang cocok dengan pencarian atau filter.'
        : 'Belum ada tugas. Klik "Tambah Tugas" untuk menambahkan.';
      body.innerHTML = '<tr class="empty-row"><td colspan="6">' + msg + '</td></tr>';
      return;
    }

    body.innerHTML = list.map(function (t) {
      state.rows[t.id_tugas] = t;
      var done = t.status === 'Selesai';
      var late = !done && t.sisa_hari < 0;
      var rel = done ? 'Telah selesai' : labelSisa(t.sisa_hari);

      return '<tr>' +
        '<td class="' + (done ? 't-done' : '') + '">' +
          '<div class="t-title">' + esc(t.judul_tugas) + '</div>' +
          (t.deskripsi ? '<div class="t-desc">' + esc(t.deskripsi) + '</div>' : '') +
        '</td>' +
        '<td><span class="chip chip-matkul">' + esc(t.nama_matkul) + '</span></td>' +
        '<td>' + esc(formatTanggal(t.tanggal_dibuat)) + '</td>' +
        '<td><div class="date-main">' + esc(formatTanggal(t.deadline)) + '</div>' +
          '<div class="date-rel' + (late ? ' late' : '') + '">' + esc(rel) + '</div></td>' +
        '<td>' + statusSelect(t) + '</td>' +
        '<td><div class="actions">' +
          '<a class="action-btn" href="/tugas/' + esc(t.id_tugas) + '/edit" aria-label="Ubah">' + ICON_EDIT + '</a>' +
          '<button type="button" class="action-btn danger" data-action="delete" data-id="' + esc(t.id_tugas) + '" aria-label="Hapus">' + ICON_DELETE + '</button>' +
        '</div></td>' +
      '</tr>';
    }).join('');
  }

  function renderPager(meta) {
    $('tableInfo').textContent = meta.total === 0
      ? 'Tidak ada data'
      : 'Menampilkan ' + meta.dari + '-' + meta.sampai + ' dari ' + meta.total + ' tugas';

    var html = '<button type="button" data-page="' + (meta.halaman - 1) + '"' +
      (meta.halaman <= 1 ? ' disabled' : '') + '>Sebelumnya</button>';
    for (var i = 1; i <= meta.halaman_terakhir; i++) {
      html += '<button type="button" data-page="' + i + '" class="' + (i === meta.halaman ? 'active' : '') + '">' + i + '</button>';
    }
    html += '<button type="button" data-page="' + (meta.halaman + 1) + '"' +
      (meta.halaman >= meta.halaman_terakhir ? ' disabled' : '') + '>Berikutnya</button>';
    $('pager').innerHTML = html;
  }

  function renderSort() {
    $('btnSort').textContent = 'Deadline: ' + (state.urut === 'asc' ? 'Terdekat' : 'Terjauh');
  }

  function renderTabsActive() {
    document.querySelectorAll('#tabs .tab').forEach(function (tab) {
      tab.classList.toggle('active', tab.getAttribute('data-status') === state.status);
    });
  }

  /* ---------- Ambil data (HTTP GET dengan parameter filter) ---------- */

  function buildUrl() {
    var p = ['page=' + state.page, 'urut=' + state.urut];
    if (state.search) p.push('search=' + encodeURIComponent(state.search));
    if (state.matkul) p.push('matkul=' + encodeURIComponent(state.matkul));
    if (state.status) p.push('status=' + encodeURIComponent(state.status));
    return '/api/tugas?' + p.join('&');
  }

  function load() {
    return T.get(buildUrl()).then(function (res) {
      if (res.data.length === 0 && state.page > 1) {
        state.page = res.meta.halaman_terakhir;
        return load();
      }
      $('errorBox').hidden = true;
      renderStats(res.ringkasan);
      renderTabCounts(res.jumlah_status);
      renderRows(res.data);
      renderPager(res.meta);
    }).catch(function () {
      $('errorBox').textContent = 'Gagal memuat data tugas. Silakan muat ulang halaman.';
      $('errorBox').hidden = false;
    });
  }

  function applyFilter() {
    state.page = 1;
    load();
  }

  /* ---------- Isi dropdown mata kuliah ---------- */

  function loadOpsiMatkul() {
    T.get('/api/opsi-mata-kuliah').then(function (res) {
      $('filterMatkul').innerHTML = '<option value="">Semua Mata Kuliah</option>' +
        res.data.map(function (m) {
          return '<option value="' + esc(m.id_matkul) + '">' + esc(m.nama_matkul) + '</option>';
        }).join('');
    }).catch(function () { /* dropdown tetap berisi "Semua Mata Kuliah" */ });
  }

  /* ---------- Event: pencarian & filter ---------- */

  var searchTimer;
  $('searchInput').addEventListener('input', function () {
    clearTimeout(searchTimer);
    var value = this.value.trim();
    searchTimer = setTimeout(function () {
      state.search = value;
      applyFilter();
    }, 300);
  });

  $('filterMatkul').addEventListener('change', function () {
    state.matkul = this.value;
    applyFilter();
  });

  $('tabs').addEventListener('click', function (e) {
    var tab = e.target.closest('.tab');
    if (!tab) return;
    state.status = tab.getAttribute('data-status');
    renderTabsActive();
    applyFilter();
  });

  $('btnSort').addEventListener('click', function () {
    state.urut = state.urut === 'asc' ? 'desc' : 'asc';
    renderSort();
    applyFilter();
  });

  $('btnReset').addEventListener('click', function () {
    state.search = ''; state.matkul = ''; state.status = ''; state.urut = 'asc';
    $('searchInput').value = '';
    $('filterMatkul').value = '';
    renderSort();
    renderTabsActive();
    applyFilter();
  });

  /* ---------- Ubah status (HTTP PATCH) ---------- */

  $('tbody').addEventListener('change', function (e) {
    var select = e.target.closest('.status-select');
    if (!select) return;

    select.disabled = true;
    T.patch('/api/tugas/' + select.getAttribute('data-id') + '/status', { status: select.value })
      .then(function (res) { showToast(res.message); })
      .catch(function (err) { showToast(err.message, true); })
      .then(load); // muat ulang agar tabel, tab, dan kartu ringkasan sesuai database
  });

  /* ---------- Hapus (HTTP DELETE) ---------- */

  $('tbody').addEventListener('click', function (e) {
    var btn = e.target.closest('[data-action="delete"]');
    if (!btn) return;
    var row = state.rows[btn.getAttribute('data-id')];
    if (!row) return;

    state.deletingId = row.id_tugas;
    $('deleteText').textContent = 'Hapus tugas "' + row.judul_tugas + '"? Tindakan ini tidak dapat dibatalkan.';
    $('deleteModal').hidden = false;
  });

  $('btnCancelDelete').addEventListener('click', function () { $('deleteModal').hidden = true; });

  $('btnConfirmDelete').addEventListener('click', function () {
    if (!state.deletingId) return;
    var btn = $('btnConfirmDelete');
    btn.disabled = true;

    T.del('/api/tugas/' + state.deletingId).then(function (res) {
      $('deleteModal').hidden = true;
      showToast(res.message);
      return load();
    }).catch(function (err) {
      $('deleteModal').hidden = true;
      showToast(err.message, true);
    }).then(function () {
      btn.disabled = false;
      state.deletingId = null;
    });
  });

  $('deleteModal').addEventListener('click', function (e) {
    if (e.target === this) this.hidden = true;
  });
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') $('deleteModal').hidden = true;
  });

  $('pager').addEventListener('click', function (e) {
    var btn = e.target.closest('button[data-page]');
    if (!btn || btn.disabled) return;
    state.page = Number(btn.getAttribute('data-page'));
    load();
  });

  // Pesan sukses dari halaman form (tambah / ubah)
  try {
    var flash = sessionStorage.getItem('tm_flash');
    if (flash) {
      sessionStorage.removeItem('tm_flash');
      showToast(flash);
    }
  } catch (e) { /* abaikan jika penyimpanan browser tidak tersedia */ }

  renderSort();
  loadOpsiMatkul();
  load();
})();