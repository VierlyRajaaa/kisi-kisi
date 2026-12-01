<?php

// Mengimpor controller yang digunakan untuk mengelola data siswa.
use App\Http\Controllers\SiswaController;

// Mengimpor facade Route untuk mendaftarkan rute aplikasi.
use Illuminate\Support\Facades\Route;

// Mendaftarkan seluruh route CRUD untuk data siswa secara otomatis.
Route::resource('siswa', SiswaController::class);

// Mengalihkan pengguna yang membuka halaman utama ke daftar siswa.
Route::get('/', function () {
    return redirect()->route('siswa.index');
});