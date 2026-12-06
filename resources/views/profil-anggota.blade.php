@extends('layouts.app')

@section('title', 'Profil Anggota')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/profil-anggota.css') }}">
@endpush

@section('content')
    <div class="page-head profile-page-head">
        <div>
            <h1 class="page-title">Profil Anggota</h1>
            <p class="page-desc">Kenali tim di balik pengembangan TaskMate.</p>
        </div>
        <span class="team-count">4 Anggota Kelompok</span>
    </div>

    <section class="team-intro">
        <div class="team-intro-mark">T</div>
        <div>
            <p class="team-eyebrow">OUR TEAM</p>
            <h2>Tim Pengembang TaskMate</h2>
            <p>TaskMate dikembangkan sebagai aplikasi pendukung mahasiswa untuk mengelola mata kuliah dan tugas akademik dengan lebih teratur.</p>
        </div>
    </section>

    <section class="member-grid" aria-label="Daftar anggota kelompok">
        <article class="member-card">
            <div class="member-card-top"><span class="member-number">01</span><span class="member-dot"></span></div>
            <div class="member-avatar avatar-blue">ZH</div>
            <h3>Zaki Hamdani</h3>
            <p class="member-nim">103112400089</p>
            <span class="member-role">Anggota Kelompok</span>
        </article>

        <article class="member-card">
            <div class="member-card-top"><span class="member-number">02</span><span class="member-dot"></span></div>
            <div class="member-avatar avatar-indigo">RW</div>
            <h3>Rizki Widodo</h3>
            <p class="member-nim">103112400136</p>
            <span class="member-role">Anggota Kelompok</span>
        </article>

        <article class="member-card">
            <div class="member-card-top"><span class="member-number">03</span><span class="member-dot"></span></div>
            <div class="member-avatar avatar-cyan">RE</div>
            <h3>Radithia Erlangga</h3>
            <p class="member-nim">103112400096</p>
            <span class="member-role">Anggota Kelompok</span>
        </article>

        <article class="member-card">
            <div class="member-card-top"><span class="member-number">04</span><span class="member-dot"></span></div>
            <div class="member-avatar avatar-slate">AS</div>
            <h3>Asshiddiqie Syabana Putra</h3>
            <p class="member-nim">103112400129</p>
            <span class="member-role">Anggota Kelompok</span>
        </article>
    </section>

    <section class="team-note">
        <div class="team-note-icon">i</div>
        <p><strong>Kolaborasi Tim</strong><br>Setiap anggota berkontribusi dalam pengembangan TaskMate sebagai bagian dari proyek kelompok.</p>
    </section>
@endsection
