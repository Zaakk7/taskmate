# TaskMate Frontend (Vercel)

Frontend terpisah berbasis Vite + JavaScript vanilla. Tampilan menggunakan stylesheet asli TaskMate agar identitas visual (sidebar, navbar, kartu statistik, dan halaman profil) tetap konsisten.

## Menjalankan secara lokal

```bash
cd frontend
npm install
npm run dev
```

## Build untuk Vercel

- Root Directory: `frontend`
- Framework Preset: `Vite`
- Build Command: `npm run build`
- Output Directory: `dist`

File `vercel.json` mengarahkan seluruh route SPA ke `index.html`.

## Mode preview dan backend

Secara default `VITE_DEMO_MODE=true`, sehingga halaman bisa dipreview tanpa backend. Login pada mode ini hanya simulasi tampilan dan data dashboard/tugas/mata kuliah adalah data contoh; bukan autentikasi sungguhan dan tidak menyimpan perubahan ke database.

Untuk mengatur URL API:

1. Salin `.env.example` menjadi `.env.local`.
2. Isi `VITE_API_BASE_URL` dengan URL backend Laravel, misalnya `https://api.domain-anda.com`.
3. Setelah backend siap, ubah `VITE_DEMO_MODE=false`.

## Catatan integrasi backend (belum selesai)

Backend Laravel saat ini masih memakai autentikasi web berbasis session (`Auth::attempt`) dan route API dilindungi middleware `auth`. Itu belum cukup untuk frontend Vercel pada domain berbeda. Sebelum mode demo dimatikan, backend harus disiapkan untuk autentikasi SPA lintas origin (misalnya Laravel Sanctum), konfigurasi CORS yang membatasi origin frontend, cookie/session yang aman, endpoint CSRF/login/logout yang mengembalikan JSON, serta pengujian endpoint API. Jangan memasukkan kredensial rahasia ke variabel `VITE_*` karena nilainya ikut dikirim ke browser.

API adapter dasar ada di `src/api.js`. Saat ini adapter memakai `credentials: 'include'`; integrasi autentikasi belum dianggap selesai sampai konfigurasi backend di atas dibuat dan diuji.
