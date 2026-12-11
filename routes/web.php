
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RiwayatController;


// Halaman absensi mahasiswa (publik)
Route::get('/', function () {
    return view('absensi.index');
});

Route::post('/absensi', [AbsensiController::class, 'store']);
Route::post('/cek-nim', [AbsensiController::class, 'cekNim']);


// Halaman login admin
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'index']);
    Route::post('/login', [LoginController::class, 'login']);
});


// Halaman khusus admin yang sudah login
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index']);

    // Data mahasiswa
    Route::get('/mahasiswa', [MahasiswaController::class, 'index']);
    Route::post('/mahasiswa', [MahasiswaController::class, 'store']);

    // Smart Import: Excel, CSV, PDF, dan Word
    Route::post('/mahasiswa/import', [MahasiswaController::class, 'import']);
    Route::get('/mahasiswa/import/preview', [MahasiswaController::class, 'previewImport']);
    Route::post('/mahasiswa/import/confirm', [MahasiswaController::class, 'confirmImport']);
    Route::post('/mahasiswa/import/cancel', [MahasiswaController::class, 'cancelImport']);
    Route::get('/mahasiswa/template', [MahasiswaController::class, 'template']);

    // Riwayat kunjungan
    Route::get('/riwayat', [RiwayatController::class, 'index']);

    // Export riwayat ke Excel
    Route::get('/riwayat/export', [RiwayatController::class, 'export']);

    // Logout
    Route::post('/logout', [LoginController::class, 'logout']);

});
