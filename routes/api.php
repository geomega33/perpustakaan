<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PeminjamanController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Berdasarkan "Lembar Praktikum Membangun Aplikasi dengan Laravel", 
| file ini mendefinisikan endpoint untuk Sistem Informasi Perpustakaan.
|
*/

// ============================
// ROUTE DASAR (UNTUK TESTING KONEKSI)
// ============================
Route::get('/test', function () {
    return response()->json(['test' => 'API OK']);
});

// ============================
// ROUTES UTAMA PRAKTIKUM (SESUAI MANUAL DOSEN - SECTION G)
// ============================
// Endpoint ini adalah inti dari praktikum yang wajib diuji dan dilaporkan.

// G.2. Endpoint untuk meminjam buku
Route::post('/pinjam', [PeminjamanController::class, 'pinjam']);

// G.4. Endpoint untuk mengembalikan buku
Route::post('/kembalikan/{peminjaman}', [PeminjamanController::class, 'kembalikan']);

// G.3. Endpoint untuk melihat daftar pinjaman anggota
Route::get('/anggota/{anggota}/pinjaman', [PeminjamanController::class, 'daftarPinjamanAnggota']);


// ============================
// ROUTES TAMBAHAN (DI LUAR MANUAL DOSEN - UNTUK FITUR LENGKAP)
// ============================
// Route ini adalah pengembangan dari praktikum dasar untuk menunjukkan
// kemampuan membangun CRUD yang lengkap.

// Route untuk manajemen data buku (Create, Read, Update, Delete)
Route::apiResource('buku', \App\Http\Controllers\Api\BukuController::class);

// Route untuk manajemen data anggota (Create, Read, Update, Delete)
Route::apiResource('anggota', \App\Http\Controllers\Api\AnggotaController::class);

// Route alternatif untuk melihat riwayat (berbeda dengan manual dosen)
Route::get('/riwayat/{anggota_id}', [PeminjamanController::class, 'riwayat']);

// Route alternatif untuk mengembalikan buku dengan method PUT (berbeda dengan manual dosen)
Route::put('/kembali/{id}', [PeminjamanController::class, 'kembali']);
Route::post('/test-kembali/{id}', [PeminjamanController::class, 'kembali']);
Route::get('/laporan/buku-dipinjam', [PeminjamanController::class, 'laporanBukuDipinjam']);
Route::get('/laporan-buku', [App\Http\Controllers\PeminjamanController::class, 'laporanBukuDipinjam']);