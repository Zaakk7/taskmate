<?php

namespace App\Http\Controllers;

use App\Models\Tugas;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    // Halaman dashboard (HTML)
    public function index(): View
    {
        return view('dashboard');
    }

    // Endpoint REST API: GET /api/dashboard (JSON)
    public function summary(Request $request): JsonResponse
    {
        $mahasiswa = $request->user();
        $idMahasiswa = $mahasiswa->id_mahasiswa;

        // Semua tugas HANYA milik mahasiswa yang sedang login
        $tugasSaya = Tugas::whereHas('mataKuliah', function ($q) use ($idMahasiswa) {
            $q->where('id_mahasiswa', $idMahasiswa);
        });

        $ringkasan = [
            'total'             => (clone $tugasSaya)->count(),
            'belum_dikerjakan'  => (clone $tugasSaya)->where('status', 'Belum Dikerjakan')->count(),
            'sedang_dikerjakan' => (clone $tugasSaya)->where('status', 'Sedang Dikerjakan')->count(),
            'selesai'           => (clone $tugasSaya)->where('status', 'Selesai')->count(),
        ];

        // 5 tugas belum selesai dengan deadline terdekat (yang terlambat tampil paling atas)
        $mendekatiDeadline = (clone $tugasSaya)
            ->with('mataKuliah:id_matkul,nama_matkul')
            ->where('status', '!=', 'Selesai')
            ->orderBy('deadline')
            ->limit(5)
            ->get()
            ->map(fn ($t) => [
                'id_tugas'    => $t->id_tugas,
                'judul_tugas' => $t->judul_tugas,
                'nama_matkul' => $t->mataKuliah->nama_matkul,
                'deadline'    => $t->deadline->toDateString(),
                'sisa_hari'   => (int) today()->diffInDays($t->deadline, false),
                'status'      => $t->status,
            ])
            ->values();

        $mataKuliah = $mahasiswa->mataKuliah()
            ->withCount('tugas')
            ->orderBy('nama_matkul')
            ->get();

        return response()->json([
            'mahasiswa' => [
                'nama'  => $mahasiswa->nama,
                'kelas' => $mahasiswa->kelas,
            ],
            'ringkasan'                => $ringkasan,
            'tugas_mendekati_deadline' => $mendekatiDeadline,
            'total_mata_kuliah'        => $mataKuliah->count(),
            'total_sks'                => (int) $mataKuliah->sum('sks'),
            'mata_kuliah'              => $mataKuliah->take(5)->map(fn ($mk) => [
                'id_matkul'    => $mk->id_matkul,
                'kode_matkul'  => $mk->kode_matkul,
                'nama_matkul'  => $mk->nama_matkul,
                'dosen'        => $mk->dosen,
                'sks'          => (int) $mk->sks,
                'jumlah_tugas' => $mk->tugas_count,
            ])->values(),
        ]);
    }
}