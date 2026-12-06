<?php

namespace Database\Seeders;

use App\Models\Mahasiswa;
use Illuminate\Database\Seeder;

class MahasiswaSeeder extends Seeder
{
    public function run(): void
    {
        Mahasiswa::updateOrCreate(
            ['email' => 'farhan@student.ac.id'],
            [
                'nama'     => 'Farhan Pratama',
                'kelas'    => 'IF-04',
                'password' => 'student123', // di-hash otomatis oleh model
            ]
        );
    }
}