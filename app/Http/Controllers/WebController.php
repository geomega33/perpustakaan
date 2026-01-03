<?php

namespace App\Http\Controllers;

class WebController extends Controller
{
    /**
     * Menampilkan halaman utama aplikasi web.
     */
    public function index()
    {
        // Ambil data buku yang stok kurang dari 5
        $bukuStokRendah = Buku::where('stok', '<', 5)->get();
    
        // Ambil 5 buku terbaru
        $bukuTerbaru = Buku::latest()->take(5)->get();

        // Kirim data ke halaman
        return view('welcome', [
            'buku_stok_rendah' => $bukuStokRendah,
            'buku_terbaru' => $bukuTerbaru
        ]);
    }

    /**
     * Menampilkan halaman laporan buku dipinjam.
     */
    public function laporanBukuDipinjam()
    {
        // Gunakan method yang sudah ada di PeminjamanController
        $laporanController = new PeminjamanController();
        return $laporanController->laporanBukuDipinjam();
    }

    /**
     * Menampilkan halaman form peminjaman buku.
     */
    public function formPinjam()
    {
        // Ambil daftar anggota dan buku untuk diisi di dropdown
        $anggotas = Anggota::all();
        $bukus = Buku::all();

        return view('pinjam', [
            'anggotas' => $anggotas,
            'bukus' => $bukus
        ]);
    }

    /**
     * Proses peminjaman yang dipanggil dari form web.
     */
    public function prosesPinjam(Request $request)
    {
        // Panggil method pinjam dari PeminjamanController
        $peminjamanController = new PeminjamanController();
        return $peminjamanController->pinjam($request);
    }
}