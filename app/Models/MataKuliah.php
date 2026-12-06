<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MataKuliah extends Model
{
    protected $table = 'mata_kuliah';
    protected $primaryKey = 'id_matkul';
    public $timestamps = false;

    protected $fillable = [
        'id_mahasiswa', 'kode_matkul', 'nama_matkul', 'dosen',
        'sks', 'ruang', 'jadwal',
    ];

    public function mahasiswa(): BelongsTo
    {
        return $this->belongsTo(Mahasiswa::class, 'id_mahasiswa', 'id_mahasiswa');
    }

    public function tugas(): HasMany
    {
        return $this->hasMany(Tugas::class, 'id_matkul', 'id_matkul');
    }
}