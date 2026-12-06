<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - TaskMate</title>
    <link rel="stylesheet" href="{{ asset('css/base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>
<body class="login-page">
    <main class="login-card">
        <div class="login-logo">
            <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
        </div>
        <h1 class="login-title">TaskMate</h1>
        <p class="login-subtitle">Sistem Manajemen Tugas Mahasiswa</p>
        <p class="login-welcome">Selamat Datang! Silakan masuk dengan akun mahasiswa Anda.</p>

        @error('login')
            <div class="alert alert-error">{{ $message }}</div>
        @enderror

        <form method="POST" action="{{ route('login.process') }}" novalidate>
            @csrf

            <div class="form-group">
                <label class="form-label" for="email">Email Mahasiswa</label>
                <div class="input-wrap">
                    <span class="icon-left">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/></svg>
                    </span>
                    <input type="email" id="email" name="email"
                           class="form-input @error('email') is-invalid @enderror"
                           value="{{ old('email') }}" placeholder="nama@student.ac.id"
                           autocomplete="email" autofocus>
                </div>
                @error('email')
                    <p class="field-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="password">Kata Sandi</label>
                <div class="input-wrap">
                    <span class="icon-left">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                    </span>
                    <input type="password" id="password" name="password"
                           class="form-input @error('password') is-invalid @enderror"
                           placeholder="Masukkan kata sandi" autocomplete="current-password">
                    <button type="button" id="togglePassword" class="toggle-password" aria-label="Tampilkan kata sandi">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                    </button>
                </div>
                @error('password')
                    <p class="field-error">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary btn-block">Masuk ke TaskMate &rarr;</button>
        </form>

        <div class="divider">AKSES TERDAFTAR</div>

        <div class="demo-box">
            <strong>DEMO AKUN MAHASISWA</strong>
            Email: farhan@student.ac.id<br>
            Sandi: rahasia123
        </div>

        <p class="login-footer">&copy; 2026 TaskMate</p>
    </main>

    <script src="{{ asset('js/login.js') }}"></script>
</body>
</html>