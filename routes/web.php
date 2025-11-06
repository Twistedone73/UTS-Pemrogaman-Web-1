<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\DosenController;

Route::get('/', function () {
    return view('welcome');
});

// =====================================
// CRUD Mahasiswa (pakai Query Builder)
// =====================================
Route::get('/mahasiswa', [MahasiswaController::class, 'index'])->name('mahasiswa.index');
Route::post('/mahasiswa/store', [MahasiswaController::class, 'store'])->name('mahasiswa.store');
Route::post('/mahasiswa/update/{id}', [MahasiswaController::class, 'update'])->name('mahasiswa.update');
Route::get('/mahasiswa/edit/{id}', [MahasiswaController::class, 'edit'])->name('mahasiswa.edit');
Route::get('/mahasiswa/delete/{id}', [MahasiswaController::class, 'destroy'])->name('mahasiswa.delete');

// =====================================
// CRUD Dosen (pakai Model Eloquent)
// =====================================
Route::get('/dosen', [DosenController::class, 'index'])->name('dosen.index');
Route::post('/dosen/store', [DosenController::class, 'store'])->name('dosen.store');
Route::get('/dosen/{id}/edit', [DosenController::class, 'edit'])->name('dosen.edit');
Route::post('/dosen/{id}/update', [DosenController::class, 'update'])->name('dosen.update');
Route::get('/dosen/{id}/delete', [DosenController::class, 'delete'])->name('dosen.delete');