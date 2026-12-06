<?php

namespace App\Http\Controllers;

use App\Models\Tugas;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TugasController extends Controller
{
    private const PER_PAGE = 6;
    private const STATUS = ['Belum Dikerjakan', 'Sedang Dikerjakan', 'Selesai'];

    /* ---------- Halaman HTML ---------- */

    public function index(): View
    {
        return view('tugas.index');
    }

    public function create(): View
    {
        return view('tugas.form', ['idTugas' => null]);
    }

    public function edit(Request $request, int $id): View
    {
        $this->milikSaya($request)->findOrFail($id); // bukan milik sendiri = 404
        return view('tugas.form', ['idTugas' => $id]);
    }

    /* ---------- REST API (JSON) ---------- */

    // GET /api/opsi-mata-kuliah  (isi dropdown di form)
    public function opsiMataKuliah(Request $request): JsonResponse
    {
        $data = $request->user()->mataKuliah()
            ->orderBy('nama_matkul')
            ->get(['id_matkul', 'kode_matkul', 'nama_matkul']);

        return response()->json(['data' => $data]);
    }

    // GET /api/tugas?page=1
        // GET /api/tugas?page=1&search=api&matkul=2&status=Selesai&urut=asc
    public function list(Request $request): JsonResponse
    {
        $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'matkul' => ['nullable', 'integer'],
            'status' => ['nullable', Rule::in(self::STATUS)],
            'urut'   => ['nullable', Rule::in(['asc', 'desc'])],
        ]);

        $search = trim((string) $request->query('search', ''));
        $matkul = $request->query('matkul');
        $status = $request->query('status');
        $urut   = $request->query('urut') === 'desc' ? 'desc' : 'asc';

        // Filter dasar: pencarian judul + mata kuliah.
        // Dipakai juga untuk menghitung jumlah di setiap tab status.
        $dasar = $this->milikSaya($request);

        if ($search !== '') {
            // karakter khusus LIKE (% _ \) di-escape agar dicari apa adanya
            $like = '%' . addcslashes($search, '%_\\') . '%';
            $dasar->where('judul_tugas', 'like', $like);
        }
        if ($matkul) {
            $dasar->where('id_matkul', (int) $matkul);
        }

        // Daftar yang ditampilkan: filter dasar + status (jika dipilih)
        $daftar = clone $dasar;
        if ($status) {
            $daftar->where('status', $status);
        }

        $page = $daftar
            ->with('mataKuliah:id_matkul,nama_matkul')
            ->orderBy('deadline', $urut)
            ->orderBy('id_tugas')
            ->paginate(self::PER_PAGE);

        // Kartu ringkasan: selalu seluruh tugas milik mahasiswa (tanpa filter)
        $semua = $this->milikSaya($request);

        return response()->json([
            'ringkasan' => [
                'total'             => (clone $semua)->count(),
                'belum_dikerjakan'  => (clone $semua)->where('status', 'Belum Dikerjakan')->count(),
                'sedang_dikerjakan' => (clone $semua)->where('status', 'Sedang Dikerjakan')->count(),
                'selesai'           => (clone $semua)->where('status', 'Selesai')->count(),
            ],
            // Jumlah di tab status: mengikuti pencarian dan filter mata kuliah
            'jumlah_status' => [
                'semua'             => (clone $dasar)->count(),
                'belum_dikerjakan'  => (clone $dasar)->where('status', 'Belum Dikerjakan')->count(),
                'sedang_dikerjakan' => (clone $dasar)->where('status', 'Sedang Dikerjakan')->count(),
                'selesai'           => (clone $dasar)->where('status', 'Selesai')->count(),
            ],
            'data' => collect($page->items())->map(fn ($t) => $this->format($t))->values(),
            'meta' => [
                'halaman'          => $page->currentPage(),
                'halaman_terakhir' => $page->lastPage(),
                'total'            => $page->total(),
                'dari'             => $page->firstItem(),
                'sampai'           => $page->lastItem(),
            ],
        ]);
    }

    // GET /api/tugas/{id}  (mengisi form ubah)
    public function show(Request $request, int $id): JsonResponse
    {
        $tugas = $this->milikSaya($request)
            ->with('mataKuliah:id_matkul,nama_matkul')
            ->findOrFail($id);

        return response()->json(['data' => $this->format($tugas)]);
    }

    // POST /api/tugas
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate($this->rules($request), $this->messages(), $this->attributes());

        $tugas = Tugas::create($data);
        $tugas->load('mataKuliah:id_matkul,nama_matkul');

        return response()->json([
            'message' => 'Tugas berhasil ditambahkan.',
            'data'    => $this->format($tugas),
        ], 201);
    }

    // PUT /api/tugas/{id}
    public function update(Request $request, int $id): JsonResponse
    {
        $tugas = $this->milikSaya($request)->findOrFail($id);

        $data = $request->validate($this->rules($request), $this->messages(), $this->attributes());

        $tugas->update($data);
        $tugas->load('mataKuliah:id_matkul,nama_matkul');

        return response()->json([
            'message' => 'Tugas berhasil diperbarui.',
            'data'    => $this->format($tugas),
        ]);
    }

    // PATCH /api/tugas/{id}/status
    public function updateStatus(Request $request, int $id): JsonResponse
    {
        $tugas = $this->milikSaya($request)->findOrFail($id);

        $data = $request->validate(
            ['status' => ['required', Rule::in(self::STATUS)]],
            $this->messages(),
            $this->attributes()
        );

        $tugas->update(['status' => $data['status']]);
        $tugas->load('mataKuliah:id_matkul,nama_matkul');

        return response()->json([
            'message' => 'Status tugas diperbarui menjadi "' . $data['status'] . '".',
            'data'    => $this->format($tugas),
        ]);
    }

    // DELETE /api/tugas/{id}
    public function destroy(Request $request, int $id): JsonResponse
    {
        $this->milikSaya($request)->findOrFail($id)->delete();

        return response()->json(['message' => 'Tugas berhasil dihapus.']);
    }

    /* ---------- Pembantu ---------- */

    // Query dasar: HANYA tugas dari mata kuliah milik mahasiswa yang login
    private function milikSaya(Request $request): Builder
    {
        $idMahasiswa = $request->user()->id_mahasiswa;

        return Tugas::whereHas('mataKuliah', function ($q) use ($idMahasiswa) {
            $q->where('id_mahasiswa', $idMahasiswa);
        });
    }

    private function rules(Request $request): array
    {
        $idMahasiswa = $request->user()->id_mahasiswa;

        return [
            'judul_tugas'    => ['required', 'string', 'max:150'],
            // mata kuliah harus ada DAN milik mahasiswa yang login
            'id_matkul'      => ['required', 'integer',
                Rule::exists('mata_kuliah', 'id_matkul')->where('id_mahasiswa', $idMahasiswa)],
            'deskripsi'      => ['nullable', 'string', 'max:5000'],
            'tanggal_dibuat' => ['required', 'date_format:Y-m-d'],
            'deadline'       => ['required', 'date_format:Y-m-d', 'after_or_equal:tanggal_dibuat'],
            'status'         => ['required', Rule::in(self::STATUS)],
        ];
    }

    private function messages(): array
    {
        return [
            'required'       => ':attribute wajib diisi.',
            'max'            => ':attribute maksimal :max karakter.',
            'integer'        => ':attribute tidak valid.',
            'exists'         => ':attribute tidak valid.',
            'in'             => ':attribute tidak valid.',
            'date_format'    => ':attribute harus berupa tanggal yang valid.',
            'after_or_equal' => ':attribute tidak boleh sebelum tanggal dibuat.',
        ];
    }

    private function attributes(): array
    {
        return [
            'judul_tugas'    => 'Judul tugas',
            'id_matkul'      => 'Mata kuliah',
            'deskripsi'      => 'Deskripsi',
            'tanggal_dibuat' => 'Tanggal dibuat',
            'deadline'       => 'Deadline',
            'status'         => 'Status',
        ];
    }

    private function format(Tugas $t): array
    {
        return [
            'id_tugas'       => $t->id_tugas,
            'judul_tugas'    => $t->judul_tugas,
            'deskripsi'      => $t->deskripsi,
            'id_matkul'      => $t->id_matkul,
            'nama_matkul'    => $t->mataKuliah->nama_matkul ?? '-',
            'tanggal_dibuat' => $t->tanggal_dibuat->toDateString(),
            'deadline'       => $t->deadline->toDateString(),
            'sisa_hari'      => (int) today()->diffInDays($t->deadline, false),
            'status'         => $t->status,
        ];
    }
}