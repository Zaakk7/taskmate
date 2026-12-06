# Catatan Pemisahan TaskMate

- `frontend/` adalah aplikasi Vite mandiri yang akan di-deploy ke Vercel.
- Folder Laravel di root repository tetap menjadi backend yang akan di-host terpisah.
- Frontend menggunakan ulang stylesheet CSS TaskMate dari `public/css` Laravel.
- Halaman profil empat anggota dipertahankan dengan data yang telah diberikan.
- Mode preview default menggunakan data demo agar URL Vercel dapat menampilkan frontend sebelum backend siap.
- Mode demo bukan backend aktif. Integrasi API dan autentikasi lintas domain masih memerlukan konfigurasi Laravel (CORS + autentikasi SPA/session atau token) dan pengujian.
