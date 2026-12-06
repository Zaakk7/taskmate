(function () {
  'use strict';

  var T = window.TaskMate;
  var esc = T.esc;
  var $ = function (id) { return document.getElementById(id); };

  var state = { page: 1, search: '', editingId: null, deletingId: null, rows: {} };

  var ICON_EDIT = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"/></svg>';
  var ICON_DELETE = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M8 6V4h8v2"/><path d="M19 6l-1 14H6L5 6"/></svg>';

  // Inisial dosen, mengabaikan gelar (kata yang mengandung titik)
  function initials(name) {
    var words = String(name).split(/\s+/)
      .map(function (w) { return w.replace(/,+$/, ''); })
      .filter(function (w) { return w && w.indexOf('.') === -1; });
    var out = (words[0] || '?').charAt(0) + (words[1] ? words[1].charAt(0) : '');
    return out.toUpperCase();
  }

  function showToast(message, isError) {
    var el = $('toast');
    el.textContent = message;
    el.className = 'toast' + (isError ? ' error' : '');
    el.hidden = false;
    clearTimeout(showToast.timer);
    showToast.timer = setTimeout(function () { el.hidden = true; }, 3500);
  }

  function showPageError(message) {
    var el = $('errorBox');
    el.textContent = message;
    el.hidden = false;
  }

  /* ---------- Render ---------- */

  function renderStats(r) {
    $('statSks').textContent = r.total_sks + ' SKS';
    $('statMatkul').textContent = r.total_matkul + ' Kelas';
    $('statAktif').textContent = r.tugas_aktif + ' Tugas';
    $('statSelesai').textContent = r.tugas_selesai + ' Tugas';
    $('totalPill').textContent = 'Total: ' + r.total_matkul + ' Mata Kuliah (' + r.total_sks + ' SKS)';
  }

  function renderRows(list) {
    var body = $('tbody');
    state.rows = {};

    if (!list.length) {
      var msg = state.search
        ? 'Tidak ada mata kuliah yang cocok dengan pencarian.'
        : 'Belum ada mata kuliah. Klik "Tambah Mata Kuliah" untuk menambahkan.';
      body.innerHTML = '<tr class="empty-row"><td colspan="6">' + msg + '</td></tr>';
      return;
    }

    body.innerHTML = list.map(function (m) {
      state.rows[m.id_matkul] = m;
      return '<tr>' +
        '<td><span class="code-chip">' + esc(m.kode_matkul) + '</span></td>' +
        '<td><div class="mk-name">' + esc(m.nama_matkul) + '</div>' +
          (m.ruang ? '<div class="mk-room">' + esc(m.ruang) + '</div>' : '') + '</td>' +
        '<td><div class="dosen"><span class="dosen-avatar">' + esc(initials(m.dosen)) + '</span>' +
          '<span>' + esc(m.dosen) + '</span></div></td>' +
        '<td><div class="jadwal-main">' + esc(m.jadwal || '-') + '</div>' +
          '<div class="jadwal-sks">' + esc(m.sks) + ' SKS</div></td>' +
        '<td><span class="tugas-pill">' + esc(m.jumlah_tugas) + ' Tugas</span></td>' +
        '<td><div class="actions">' +
          '<button type="button" class="action-btn" data-action="edit" data-id="' + esc(m.id_matkul) + '" aria-label="Ubah">' + ICON_EDIT + '</button>' +
          '<button type="button" class="action-btn danger" data-action="delete" data-id="' + esc(m.id_matkul) + '" aria-label="Hapus">' + ICON_DELETE + '</button>' +
        '</div></td>' +
      '</tr>';
    }).join('');
  }

  function renderPager(meta) {
    $('tableInfo').textContent = meta.total === 0
      ? 'Tidak ada data'
      : 'Menampilkan ' + meta.dari + '-' + meta.sampai + ' dari ' + meta.total + ' mata kuliah terdaftar';

    var html = '<button type="button" data-page="' + (meta.halaman - 1) + '"' +
      (meta.halaman <= 1 ? ' disabled' : '') + '>Sebelumnya</button>';
    for (var i = 1; i <= meta.halaman_terakhir; i++) {
      html += '<button type="button" data-page="' + i + '" class="' + (i === meta.halaman ? 'active' : '') + '">' + i + '</button>';
    }
    html += '<button type="button" data-page="' + (meta.halaman + 1) + '"' +
      (meta.halaman >= meta.halaman_terakhir ? ' disabled' : '') + '>Selanjutnya</button>';
    $('pager').innerHTML = html;
  }

  /* ---------- Ambil data (HTTP GET) ---------- */

  function load() {
    var url = '/api/mata-kuliah?page=' + state.page +
      (state.search ? '&search=' + encodeURIComponent(state.search) : '');

    return T.get(url).then(function (res) {
      // Halaman terakhir baru saja kosong (misalnya setelah hapus): mundur satu halaman
      if (res.data.length === 0 && state.page > 1) {
        state.page = res.meta.halaman_terakhir;
        return load();
      }
      $('errorBox').hidden = true;
      renderStats(res.ringkasan);
      renderRows(res.data);
      renderPager(res.meta);
    }).catch(function () {
      showPageError('Gagal memuat data mata kuliah. Silakan muat ulang halaman.');
    });
  }

  /* ---------- Modal ---------- */

  function openModal(id) { $(id).hidden = false; }
  function closeModal(id) { $(id).hidden = true; }

  function clearErrors() {
    $('formAlert').hidden = true;
    document.querySelectorAll('[data-error-for]').forEach(function (p) {
      p.hidden = true; p.textContent = '';
    });
    document.querySelectorAll('.field-input').forEach(function (i) { i.classList.remove('is-invalid'); });
  }

  function showFieldErrors(errors) {
    Object.keys(errors).forEach(function (field) {
      var p = document.querySelector('[data-error-for="' + field + '"]');
      var input = $(field);
      if (p) { p.textContent = errors[field][0]; p.hidden = false; }
      if (input) { input.classList.add('is-invalid'); }
    });
  }

  function openForm(row) {
    clearErrors();
    state.editingId = row ? row.id_matkul : null;
    $('formTitle').textContent = row ? 'Ubah Mata Kuliah' : 'Tambah Mata Kuliah';
    $('kode_matkul').value = row ? row.kode_matkul : '';
    $('sks').value = row ? row.sks : 3;
    $('nama_matkul').value = row ? row.nama_matkul : '';
    $('dosen').value = row ? row.dosen : '';
    $('ruang').value = row ? (row.ruang || '') : '';
    $('jadwal').value = row ? (row.jadwal || '') : '';
    openModal('formModal');
    $('kode_matkul').focus();
  }

  /* ---------- Simpan (POST / PUT) ---------- */

  $('matkulForm').addEventListener('submit', function (e) {
    e.preventDefault();
    clearErrors();

    var payload = {
      kode_matkul: $('kode_matkul').value.trim(),
      nama_matkul: $('nama_matkul').value.trim(),
      dosen:       $('dosen').value.trim(),
      sks:         $('sks').value === '' ? null : Number($('sks').value),
      ruang:       $('ruang').value.trim(),
      jadwal:      $('jadwal').value.trim()
    };

    var btn = $('btnSave');
    btn.disabled = true;

    var req = state.editingId
      ? T.put('/api/mata-kuliah/' + state.editingId, payload)
      : T.post('/api/mata-kuliah', payload);

    req.then(function (res) {
      closeModal('formModal');
      showToast(res.message);
      return load();
    }).catch(function (err) {
      if (err.status === 422) {
        showFieldErrors(err.errors);
      } else {
        $('formAlert').textContent = err.message;
        $('formAlert').hidden = false;
      }
    }).then(function () {
      btn.disabled = false;
    });
  });

  /* ---------- Hapus (DELETE) ---------- */

  $('btnConfirmDelete').addEventListener('click', function () {
    if (!state.deletingId) return;
    var btn = $('btnConfirmDelete');
    btn.disabled = true;

    T.del('/api/mata-kuliah/' + state.deletingId).then(function (res) {
      closeModal('deleteModal');
      showToast(res.message);
      return load();
    }).catch(function (err) {
      closeModal('deleteModal');
      showToast(err.message, true);
    }).then(function () {
      btn.disabled = false;
      state.deletingId = null;
    });
  });

  /* ---------- Event ---------- */

  $('btnAdd').addEventListener('click', function () { openForm(null); });
  $('btnCancel').addEventListener('click', function () { closeModal('formModal'); });
  $('btnCancelDelete').addEventListener('click', function () { closeModal('deleteModal'); });

  $('btnRefresh').addEventListener('click', function () {
    load().then(function () { showToast('Data dimuat ulang.'); });
  });

  $('tbody').addEventListener('click', function (e) {
    var btn = e.target.closest('[data-action]');
    if (!btn) return;
    var row = state.rows[btn.getAttribute('data-id')];
    if (!row) return;

    if (btn.getAttribute('data-action') === 'edit') {
      openForm(row);
    } else {
      state.deletingId = row.id_matkul;
      $('deleteText').textContent = 'Hapus mata kuliah "' + row.nama_matkul + '"?' +
        (row.jumlah_tugas > 0 ? ' ' + row.jumlah_tugas + ' tugas di dalamnya juga akan ikut terhapus.' : '') +
        ' Tindakan ini tidak dapat dibatalkan.';
      openModal('deleteModal');
    }
  });

  $('pager').addEventListener('click', function (e) {
    var btn = e.target.closest('button[data-page]');
    if (!btn || btn.disabled) return;
    state.page = Number(btn.getAttribute('data-page'));
    load();
  });

  var searchTimer;
  $('searchInput').addEventListener('input', function () {
    clearTimeout(searchTimer);
    var value = this.value.trim();
    searchTimer = setTimeout(function () {
      state.search = value;
      state.page = 1;
      load();
    }, 300);
  });

  // Klik latar gelap atau tekan Esc menutup modal
  ['formModal', 'deleteModal'].forEach(function (id) {
    $(id).addEventListener('click', function (e) {
      if (e.target === this) closeModal(id);
    });
  });
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') { closeModal('formModal'); closeModal('deleteModal'); }
  });

  load();
})();