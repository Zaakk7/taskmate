<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MataKuliahController;
use App\Http\Controllers\TugasController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');

// Hanya untuk yang BELUM login
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');
});

// Hanya untuk yang SUDAH login
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::view('/profil-anggota', 'profil-anggota')->name('profil-anggota');

    Route::get('/mata-kuliah', [MataKuliahController::class, 'index'])->name('mata-kuliah.index');

    Route::get('/tugas', [TugasController::class, 'index'])->name('tugas.index');
    Route::get('/tugas/create', [TugasController::class, 'create'])->name('tugas.create');
    Route::get('/tugas/{id}/edit', [TugasController::class, 'edit'])->whereNumber('id')->name('tugas.edit');

    // REST API (JSON) yang dipanggil JavaScript frontend
    Route::prefix('api')->name('api.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'summary'])->name('dashboard');

        Route::get('/mata-kuliah', [MataKuliahController::class, 'list'])->name('mata-kuliah.list');
        Route::post('/mata-kuliah', [MataKuliahController::class, 'store'])->name('mata-kuliah.store');
        Route::put('/mata-kuliah/{id}', [MataKuliahController::class, 'update'])->whereNumber('id')->name('mata-kuliah.update');
        Route::delete('/mata-kuliah/{id}', [MataKuliahController::class, 'destroy'])->whereNumber('id')->name('mata-kuliah.destroy');

        Route::get('/opsi-mata-kuliah', [TugasController::class, 'opsiMataKuliah'])->name('opsi-mata-kuliah');
        Route::get('/tugas', [TugasController::class, 'list'])->name('tugas.list');
        Route::post('/tugas', [TugasController::class, 'store'])->name('tugas.store');
        Route::get('/tugas/{id}', [TugasController::class, 'show'])->whereNumber('id')->name('tugas.show');
        Route::put('/tugas/{id}', [TugasController::class, 'update'])->whereNumber('id')->name('tugas.update');
        Route::patch('/tugas/{id}/status', [TugasController::class, 'updateStatus'])->whereNumber('id')->name('tugas.status');
        Route::delete('/tugas/{id}', [TugasController::class, 'destroy'])->whereNumber('id')->name('tugas.destroy');
    });
});