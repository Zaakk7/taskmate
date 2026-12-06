@extends('layouts.app')

@section('title', $idTugas ? 'Ubah Tugas' : 'Tambah Tugas')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/tugas.css') }}">
@endpush

@section('content')
    <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="{{ route('tugas.index') }}">Daftar Tugas</a>
        <span>/</span>
        <span class="current">{{ $idTugas ? 'Ubah Tugas' : 'Tambah Tugas Baru' }}</span>
    </nav>

    <h1 class="page-title">{{ $idTugas ? 'Ubah Tugas' : 'Tambah Tugas Baru' }}</h1>
    <p class="page-desc">
        {{ $idTugas ? 'Perbarui rincian tugas kuliah Anda.' : 'Isi rincian tugas kuliah untuk menambahkannya ke TaskMate.' }}
    </p>

    <div class="form-layout">
        <form class="form-card" id="tugasForm" data-id="{{ $idTugas }}" novalidate>
            <div id="formAlert" class="alert alert-error" hidden></div>

            <div id="noMatkul" class="alert alert-error" hidden>
                Anda belum memiliki mata kuliah. Tambahkan dulu di menu
                <a href="{{ route('mata-kuliah.index') }}">Mata Kuliah</a>.
            </div>

            <div class="field">
                <label class="field-label" for="judul_tugas">Judul Tugas <span class="req">*</span></label>
                <input type="text" class="field-input" id="judul_tugas" maxlength="150"
                       placeholder="Contoh: Implementasi REST API Authentication">
                <p class="field-hint">Gunakan judul spesifik sesuai instruksi di silabus mata kuliah.</p>
                <p class="field-error-text" data-error-for="judul_tugas" hidden></p>
            </div>

            <div class="field">
                <label class="field-label" for="id_matkul">Mata Kuliah <span class="req">*</span></label>
                <select class="field-input" id="id_matkul">
                    <option value="">Memuat...</option>
                </select>
                <p class="field-error-text" data-error-for="id_matkul" hidden></p>
            </div>

            <div class="field">
                <label class="field-label" for="deskripsi">Deskripsi Tugas</label>
                <textarea class="field-input" id="deskripsi" maxlength="5000"
                          placeholder="Tuliskan instruksi tugas, format pengumpulan, dan catatan penting dari dosen..."></textarea>
                <p class="field-error-text" data-error-for="deskripsi" hidden></p>
            </div>

            <div class="date-row">
                <div class="field">
                    <label class="field-label" for="tanggal_dibuat">Tanggal Dibuat <span class="req">*</span></label>
                    <input type="date" class="field-input" id="tanggal_dibuat">
                    <p class="field-error-text" data-error-for="tanggal_dibuat" hidden></p>
                </div>
                <div class="field">
                    <label class="field-label" for="deadline">Tenggat Waktu (Deadline) <span class="req">*</span></label>
                    <input type="date" class="field-input" id="deadline">
                    <p class="field-error-text" data-error-for="deadline" hidden></p>
                </div>
            </div>

            <div class="field">
                <span class="field-label">Status Pengerjaan</span>
                <div class="radio-group">
                    <label class="radio-card">
                        <input type="radio" name="status" value="Belum Dikerjakan" checked>
                        <span class="radio-body"><strong>Belum Dikerjakan</strong><small>Baru direncanakan</small></span>
                    </label>
                    <label class="radio-card">
                        <input type="radio" name="status" value="Sedang Dikerjakan">
                        <span class="radio-body"><strong>Sedang Dikerjakan</strong><small>Dalam proses</small></span>
                    </label>
                    <label class="radio-card">
                        <input type="radio" name="status" value="Selesai">
                        <span class="radio-body"><strong>Selesai</strong><small>Tuntas dikerjakan</small></span>
                    </label>
                </div>
                <p class="field-error-text" data-error-for="status" hidden></p>
            </div>

            <div class="form-actions">
                <a href="{{ route('tugas.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary" id="btnSave">Simpan Tugas</button>
            </div>
        </form>

        <aside class="tips-card">
            <h2 class="tips-title">Tips Manajemen Waktu</h2>
            <div class="tip"><strong>Tentukan deadline semu</strong>Targetkan pengumpulan 24 jam lebih awal dari jadwal asli dosen.</div>
            <div class="tip"><strong>Prioritaskan tugas berbobot besar</strong>Dahulukan tugas dengan bobot SKS terbesar dan tingkat kompleksitas tinggi.</div>
            <div class="tip"><strong>Pecah sub-tugas</strong>Bagi proyek besar menjadi checkpoint harian: perancangan, implementasi, pengujian, dan laporan.</div>
        </aside>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('js/api.js') }}"></script>
    <script src="{{ asset('js/tugas-form.js') }}"></script>
@endpush