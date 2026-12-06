@extends('layouts.app')

@section('title', 'Daftar Tugas')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/matkul.css') }}">
    <link rel="stylesheet" href="{{ asset('css/tugas.css') }}">
@endpush

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Daftar Tugas</h1>
            <p class="page-desc">Kelola seluruh tugas kuliah, pantau tenggat waktu, dan perbarui progres pengerjaan.</p>
        </div>
        <a href="{{ route('tugas.create') }}" class="btn btn-primary">+ Tambah Tugas</a>
    </div>

    <div id="errorBox" class="alert alert-error" hidden></div>

    <section class="stat-grid">
        <div class="stat-card">
            <div class="stat-label">Total Penugasan</div>
            <div class="stat-value" id="statTotal">-</div>
        </div>
        <div class="stat-card belum">
            <div class="stat-label">Belum Dikerjakan</div>
            <div class="stat-value" id="statBelum">-</div>
        </div>
        <div class="stat-card sedang">
            <div class="stat-label">Sedang Dikerjakan</div>
            <div class="stat-value" id="statSedang">-</div>
        </div>
        <div class="stat-card selesai">
            <div class="stat-label">Tugas Selesai</div>
            <div class="stat-value" id="statSelesai">-</div>
        </div>
    </section>

    <div class="table-card">
        <div class="filter-head">
            <div class="tabs" id="tabs">
                <button type="button" class="tab active" data-status="">Semua Status <span class="count" id="cntSemua">0</span></button>
                <button type="button" class="tab" data-status="Belum Dikerjakan">Belum Dikerjakan <span class="count" id="cntBelum">0</span></button>
                <button type="button" class="tab" data-status="Sedang Dikerjakan">Sedang Dikerjakan <span class="count" id="cntSedang">0</span></button>
                <button type="button" class="tab" data-status="Selesai">Selesai <span class="count" id="cntSelesai">0</span></button>
            </div>
        </div>

        <div class="filter-row">
            <div class="search-box">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                <input type="text" id="searchInput" maxlength="100" placeholder="Cari judul tugas..." autocomplete="off">
            </div>
            <select class="filter-select" id="filterMatkul" aria-label="Filter mata kuliah">
                <option value="">Semua Mata Kuliah</option>
            </select>
            <button type="button" class="sort-btn" id="btnSort">Deadline: Terdekat</button>
            <button type="button" class="icon-btn" id="btnReset" aria-label="Reset filter" title="Reset filter">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12a9 9 0 1 1-3-6.7L21 8"/><path d="M21 3v5h-5"/></svg>
            </button>
        </div>

        <div class="table-scroll">
            <table class="data" style="min-width: 900px;">
                <thead>
                    <tr>
                        <th>Judul Tugas</th>
                        <th>Mata Kuliah</th>
                        <th>Tanggal Dibuat</th>
                        <th>Deadline</th>
                        <th>Status</th>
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

    {{-- Modal konfirmasi hapus --}}
    <div class="modal" id="deleteModal" hidden>
        <div class="modal-box" role="dialog" aria-modal="true" aria-labelledby="deleteTitle" style="max-width: 440px;">
            <h2 class="modal-title" id="deleteTitle">Hapus Tugas</h2>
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
    <script src="{{ asset('js/tugas.js') }}"></script>
@endpush