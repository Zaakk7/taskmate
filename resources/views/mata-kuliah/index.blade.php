@extends('layouts.app')

@section('title', 'Mata Kuliah')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/matkul.css') }}">
@endpush

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Mata Kuliah</h1>
            <p class="page-desc">Daftar mata kuliah yang Anda ambil semester ini.</p>
        </div>
        <button type="button" class="btn btn-primary" id="btnAdd">+ Tambah Mata Kuliah</button>
    </div>

    <div id="errorBox" class="alert alert-error" hidden></div>

    <section class="stat-grid mk-stats">
        <div class="stat-card">
            <div class="stat-label">Total Beban</div>
            <div class="stat-value" id="statSks">-</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Mata Kuliah</div>
            <div class="stat-value" id="statMatkul">-</div>
        </div>
        <div class="stat-card sedang">
            <div class="stat-label">Total Tugas Aktif</div>
            <div class="stat-value" id="statAktif">-</div>
        </div>
        <div class="stat-card selesai">
            <div class="stat-label">Tugas Selesai</div>
            <div class="stat-value" id="statSelesai">-</div>
        </div>
    </section>

    <div class="toolbar">
        <div class="search-box">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
            <input type="text" id="searchInput" placeholder="Cari kode atau nama mata kuliah..." autocomplete="off">
        </div>
        <span class="total-pill" id="totalPill">Total: -</span>
        <button type="button" class="icon-btn" id="btnRefresh" aria-label="Muat ulang">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12a9 9 0 1 1-3-6.7L21 8"/><path d="M21 3v5h-5"/></svg>
        </button>
    </div>

    <div class="table-card">
        <div class="table-scroll">
            <table class="data">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Mata Kuliah</th>
                        <th>Dosen Pengampu</th>
                        <th>SKS &amp; Jadwal</th>
                        <th>Total Tugas</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="tbody">
                    <tr class="empty-row"><td colspan="6">Memuat data...</td></tr>
                </tbody>
            </table>
        </div>
        <div class="table-foot">
            <span id="tableInfo">&nbsp;</span>
            <div class="pager" id="pager"></div>
        </div>
    </div>

    {{-- Modal tambah / ubah --}}
    <div class="modal" id="formModal" hidden>
        <div class="modal-box" role="dialog" aria-modal="true" aria-labelledby="formTitle">
            <h2 class="modal-title" id="formTitle">Tambah Mata Kuliah</h2>
            <p class="modal-desc">Lengkapi informasi mata kuliah. Tanda * wajib diisi.</p>

            <div id="formAlert" class="alert alert-error" hidden></div>

            <form id="matkulForm" novalidate>
                <div class="field-row">
                    <div class="field">
                        <label class="field-label" for="kode_matkul">Kode Mata Kuliah <span class="req">*</span></label>
                        <input type="text" class="field-input" id="kode_matkul" maxlength="20" placeholder="Contoh: IF301">
                        <p class="field-error-text" data-error-for="kode_matkul" hidden></p>
                    </div>
                    <div class="field">
                        <label class="field-label" for="sks">SKS <span class="req">*</span></label>
                        <input type="number" class="field-input" id="sks" min="1" max="6" value="3">
                        <p class="field-error-text" data-error-for="sks" hidden></p>
                    </div>
                </div>

                <div class="field">
                    <label class="field-label" for="nama_matkul">Nama Mata Kuliah <span class="req">*</span></label>
                    <input type="text" class="field-input" id="nama_matkul" maxlength="100" placeholder="Contoh: Pemrograman Web Lanjut">
                    <p class="field-error-text" data-error-for="nama_matkul" hidden></p>
                </div>

                <div class="field">
                    <label class="field-label" for="dosen">Dosen Pengampu <span class="req">*</span></label>
                    <input type="text" class="field-input" id="dosen" maxlength="100" placeholder="Contoh: Dr. Hendra Wijaya, M.T.">
                    <p class="field-error-text" data-error-for="dosen" hidden></p>
                </div>

                <div class="field">
                    <label class="field-label" for="ruang">Ruang</label>
                    <input type="text" class="field-input" id="ruang" maxlength="100" placeholder="Contoh: Ruang Teori 402, Gedung B">
                    <p class="field-error-text" data-error-for="ruang" hidden></p>
                </div>

                <div class="field">
                    <label class="field-label" for="jadwal">Jadwal</label>
                    <input type="text" class="field-input" id="jadwal" maxlength="100" placeholder="Contoh: Senin, 08:00 - 10:30 WIB">
                    <p class="field-error-text" data-error-for="jadwal" hidden></p>
                </div>

                <div class="modal-actions">
                    <button type="button" class="btn btn-secondary" id="btnCancel">Batal</button>
                    <button type="submit" class="btn btn-primary" id="btnSave">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal konfirmasi hapus --}}
    <div class="modal" id="deleteModal" hidden>
        <div class="modal-box" role="dialog" aria-modal="true" aria-labelledby="deleteTitle" style="max-width: 440px;">
            <h2 class="modal-title" id="deleteTitle">Hapus Mata Kuliah</h2>
            <p class="modal-desc" id="deleteText"></p>
            <div class="modal-actions">
                <button type="button" class="btn btn-secondary" id="btnCancelDelete">Batal</button>
                <button type="button" class="btn btn-danger" id="btnConfirmDelete">Ya, Hapus</button>
            </div>
        </div>
    </div>

    <div class="toast" id="toast" hidden></div>
@endsection

@push('scripts')
    <script src="{{ asset('js/api.js') }}"></script>
    <script src="{{ asset('js/matkul.js') }}"></script>
@endpush