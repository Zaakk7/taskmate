@extends('layouts.app')

@section('title', 'Dashboard')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
@endpush

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Selamat Datang kembali, {{ auth()->user()->nama }}!</h1>
            <p class="page-desc">Kelola mata kuliah dan tugas akademik Anda dengan lebih teratur dan disiplin.</p>
        </div>
        <a href="{{ route('tugas.create') }}" class="btn btn-primary">+ Tambah Tugas Baru</a>
    </div>

    <div id="errorBox" class="alert alert-error" hidden></div>

    <section class="stat-grid">
        <div class="stat-card">
            <div class="stat-label">Total Tugas</div>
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
            <div class="stat-label">Selesai</div>
            <div class="stat-value" id="statSelesai">-</div>
        </div>
    </section>

    <div class="panel-grid">
        <section class="panel">
            <div class="panel-head">
                <div>
                    <h2 class="panel-title">Tugas yang Mendekati Deadline</h2>
                    <p class="panel-sub">Tugas yang belum selesai, diurutkan dari deadline terdekat.</p>
                </div>
                <a href="{{ route('tugas.index') }}" class="link-more">Lihat Semua Tugas &rarr;</a>
            </div>
            <div id="taskList"><p class="loading-state">Memuat data...</p></div>
        </section>

        <section class="panel">
            <div class="panel-head">
                <div>
                    <h2 class="panel-title">Mata Kuliah</h2>
                    <p class="panel-sub" id="matkulSub">&nbsp;</p>
                </div>
                <a href="{{ route('mata-kuliah.index') }}" class="link-more">Kelola &rarr;</a>
            </div>
            <div id="matkulList"><p class="loading-state">Memuat data...</p></div>
        </section>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('js/dashboard.js') }}"></script>
@endpush