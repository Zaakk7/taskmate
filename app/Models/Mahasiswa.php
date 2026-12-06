<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Mahasiswa extends Authenticatable
{
    protected $table = 'mahasiswa';
    protected $primaryKey = 'id_mahasiswa';
    public $timestamps = false;

    protected $fillable = ['nama', 'email', 'kelas', 'password'];
    protected $hidden = ['password'];

    protected $casts = [
        'password' => 'hashed', // password otomatis di-hash saat disimpan
    ];

    // Tabel mahasiswa tidak memiliki kolom remember_token
    public function getRememberTokenName(): string
    {
        return '';
    }

    public function mataKuliah(): HasMany
    {
        return $this->hasMany(MataKuliah::class, 'id_mahasiswa', 'id_mahasiswa');
    }
}