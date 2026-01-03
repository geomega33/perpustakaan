<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PeminjamanWebController;
use App\Http\Controllers\BukuWebController;
use App\Http\Controllers\AnggotaWebController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Route untuk halaman utama (bisa diakses tanpa login)
Route::get('/', function () {
    return view('welcome');
});

// --- Routes yang DILINDUNGI oleh middleware 'auth' ---
// Hanya pengguna yang sudah login yang bisa mengakses route di dalam grup ini
Route::middleware(['auth'])->group(function () {

    // Route dashboard bawaan Breeze
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Routes untuk Buku
    Route::get('/buku', [BukuWebController::class, 'index'])->name('buku.index');

    // Routes untuk Anggota
    Route::get('/anggota', [AnggotaWebController::class, 'index'])->name('anggota.index');

    // Routes untuk Peminjaman
    Route::get('/peminjaman', [PeminjamanWebController::class, 'index'])->name('peminjaman.index');
    Route::get('/peminjaman/create', [PeminjamanWebController::class, 'create'])->name('peminjaman.create');
    Route::post('/peminjaman', [PeminjamanWebController::class, 'store'])->name('peminjaman.store');
    Route::get('/peminjaman/{id}/kembalikan', [PeminjamanWebController::class, 'kembalikanForm'])->name('peminjaman.kembalikan.form');
    Route::post('/peminjaman/{id}/kembalikan', [PeminjamanWebController::class, 'kembalikan'])->name('peminjaman.kembalikan');
});

// --- Routes Autentikasi (Login, Register, Logout) ---
// INI ADALAH BARIS YANG PALING PENTING!
require __DIR__.'/auth.php';