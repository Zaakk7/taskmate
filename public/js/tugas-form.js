(function () {
  'use strict';

  var T = window.TaskMate;
  var esc = T.esc;
  var $ = function (id) { return document.getElementById(id); };

  var form = $('tugasForm');
  var idTugas = form.getAttribute('data-id'); // kosong = mode tambah

  function todayStr() {
    var d = new Date();
    var m = ('0' + (d.getMonth() + 1)).slice(-2);
    var day = ('0' + d.getDate()).slice(-2);
    return d.getFullYear() + '-' + m + '-' + day;
  }

  function getStatus() {
    var checked = form.querySelector('input[name="status"]:checked');
    return checked ? checked.value : '';
  }

  function setStatus(value) {
    var radio = form.querySelector('input[name="status"][value="' + value + '"]');
    if (radio) radio.checked = true;
  }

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

  function showAlert(message) {
    $('formAlert').textContent = message;
    $('formAlert').hidden = false;
  }

  /* ---------- Muat dropdown mata kuliah (+ data tugas jika mode ubah) ---------- */

  function init() {
    $('btnSave').disabled = true;

    T.get('/api/opsi-mata-kuliah').then(function (res) {
      var select = $('id_matkul');

      if (!res.data.length) {
        $('noMatkul').hidden = false;
        return null;
      }

      select.innerHTML = '<option value="">Pilih Mata Kuliah</option>' + res.data.map(function (m) {
        return '<option value="' + esc(m.id_matkul) + '">' + esc(m.kode_matkul) + ' - ' + esc(m.nama_matkul) + '</option>';
      }).join('');
      $('btnSave').disabled = false;

      if (idTugas) {
        return T.get('/api/tugas/' + idTugas).then(function (r) {
          var t = r.data;
          $('judul_tugas').value = t.judul_tugas;
          select.value = t.id_matkul;
          $('deskripsi').value = t.deskripsi || '';
          $('tanggal_dibuat').value = t.tanggal_dibuat;
          $('deadline').value = t.deadline;
          setStatus(t.status);
        });
      }

      $('tanggal_dibuat').value = todayStr();
      setStatus('Belum Dikerjakan');
      return null;
    }).catch(function () {
      showAlert('Gagal memuat data form. Silakan muat ulang halaman.');
    });
  }

  /* ---------- Simpan (POST / PUT) ---------- */

  form.addEventListener('submit', function (e) {
    e.preventDefault();
    clearErrors();

    var payload = {
      judul_tugas:    $('judul_tugas').value.trim(),
      id_matkul:      $('id_matkul').value === '' ? null : Number($('id_matkul').value),
      deskripsi:      $('deskripsi').value.trim(),
      tanggal_dibuat: $('tanggal_dibuat').value,
      deadline:       $('deadline').value,
      status:         getStatus()
    };

    var btn = $('btnSave');
    btn.disabled = true;

    var req = idTugas
      ? T.put('/api/tugas/' + idTugas, payload)
      : T.post('/api/tugas', payload);

    req.then(function (res) {
      try { sessionStorage.setItem('tm_flash', res.message); } catch (e) { /* abaikan */ }
      window.location.href = '/tugas';
    }).catch(function (err) {
      if (err.status === 422) {
        showFieldErrors(err.errors);
      } else {
        showAlert(err.message);
      }
      btn.disabled = false;
    });
  });

  init();
})();