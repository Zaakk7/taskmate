<?php

namespace App\Http\Controllers;

use App\Models\MataKuliah;
use App\Models\Tugas;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MataKuliahController extends Controller
{
    private const PER_PAGE = 5;

    // Halaman HTML
    public function index(): View
    {
        return view('mata-kuliah.index');
    }

    // GET /api/mata-kuliah?page=1&search=web
    public function list(Request $request): JsonResponse
    {
        $mahasiswa = $request->user();
        $idMahasiswa = $mahasiswa->id_mahasiswa;
        $search = trim((string) $request->query('search', ''));

        $query = $mahasiswa->mataKuliah()->withCount('tugas')->orderBy('kode_matkul');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('kode_matkul', 'like', "%{$search}%")
                  ->orWhere('nama_matkul', 'like', "%{$search}%");
            });
        }

        $page = $query->paginate(self::PER_PAGE);

        $tugasSaya = Tugas::whereHas('mataKuliah', function ($q) use ($idMahasiswa) {
            $q->where('id_mahasiswa', $idMahasiswa);
        });

        return response()->json([
            'ringkasan' => [
                'total_sks'     => (int) $mahasiswa->mataKuliah()->sum('sks'),
                'total_matkul'  => $mahasiswa->mataKuliah()->count(),
                'tugas_aktif'   => (clone $tugasSaya)->where('status', '!=', 'Selesai')->count(),
                'tugas_selesai' => (clone $tugasSaya)->where('status', 'Selesai')->count(),
            ],
            'data' => collect($page->items())->map(fn ($m) => $this->format($m))->values(),
            'meta' => [
                'halaman'          => $page->currentPage(),
                'halaman_terakhir' => $page->lastPage(),
                'total'            => $page->total(),
                'dari'             => $page->firstItem(),
                'sampai'           => $page->lastItem(),
            ],
        ]);
    }

    // POST /api/mata-kuliah
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate(
            $this->rules($request),
            $this->messages(),
            $this->attributes()
        );

        $mk = $request->user()->mataKuliah()->create($data);
        $mk->loadCount('tugas');

        return response()->json([
            'message' => 'Mata kuliah berhasil ditambahkan.',
            'data'    => $this->format($mk),
        ], 201);
    }

    // PUT /api/mata-kuliah/{id}
    public function update(Request $request, int $id): JsonResponse
    {
        // findOrFail pada relasi = hanya milik mahasiswa yang login (selain itu 404)
        $mk = $request->user()->mataKuliah()->findOrFail($id);

        $data = $request->validate(
            $this->rules($request, $mk->id_matkul),
            $this->messages(),
            $this->attributes()
        );

        $mk->update($data);
        $mk->loadCount('tugas');

        return response()->json([
            'message' => 'Mata kuliah berhasil diperbarui.',
            'data'    => $this->format($mk),
        ]);
    }

    // DELETE /api/mata-kuliah/{id}
    public function destroy(Request $request, int $id): JsonResponse
    {
        $mk = $request->user()->mataKuliah()->findOrFail($id);
        $mk->delete(); // tugas di dalamnya ikut terhapus (ON DELETE CASCADE)

        return response()->json(['message' => 'Mata kuliah berhasil dihapus.']);
    }

    private function rules(Request $request, ?int $ignoreId = null): array
    {
        // Kode mata kuliah harus unik, tapi hanya di antara mata kuliah milik mahasiswa ini
        $unique = Rule::unique('mata_kuliah', 'kode_matkul')
            ->where('id_mahasiswa', $request->user()->id_mahasiswa);

        if ($ignoreId) {
            $unique->ignore($ignoreId, 'id_matkul');
        }

        return [
            'kode_matkul' => ['required', 'string', 'max:20', $unique],
            'nama_matkul' => ['required', 'string', 'max:100'],
            'dosen'       => ['required', 'string', 'max:100'],
            'sks'         => ['required', 'integer', 'between:1,6'],
            'ruang'       => ['nullable', 'string', 'max:100'],
            'jadwal'      => ['nullable', 'string', 'max:100'],
        ];
    }

    private function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'max'      => ':attribute maksimal :max karakter.',
            'integer'  => ':attribute harus berupa angka bulat.',
            'between'  => ':attribute harus antara :min sampai :max.',
            'unique'   => ':attribute sudah terdaftar.',
        ];
    }

    private function attributes(): array
    {
        return [
            'kode_matkul' => 'Kode mata kuliah',
            'nama_matkul' => 'Nama mata kuliah',
            'dosen'       => 'Dosen pengampu',
            'sks'         => 'SKS',
            'ruang'       => 'Ruang',
            'jadwal'      => 'Jadwal',
        ];
    }

    private function format(MataKuliah $m): array
    {
        return [
            'id_matkul'    => $m->id_matkul,
            'kode_matkul'  => $m->kode_matkul,
            'nama_matkul'  => $m->nama_matkul,
            'dosen'        => $m->dosen,
            'sks'          => (int) $m->sks,
            'ruang'        => $m->ruang,
            'jadwal'       => $m->jadwal,
            'jumlah_tugas' => (int) ($m->tugas_count ?? 0),
        ];
    }
}