<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Buku;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class PeminjamanWebController extends Controller
{
    /**
     * Display a listing of the resource.
     * Menampilkan daftar semua transaksi peminjaman.
     */
    public function index()
    {
        // Mengambil semua data peminjaman beserta data anggota dan buku yang terkait,
        // diurutkan dari yang terbaru.
        $peminjamen = Peminjaman::with('anggota', 'buku')->orderBy('created_at', 'desc')->get();
        
        // Menampilkan view 'peminjaman.index' dan mengirimkan data $peminjamen
        return view('peminjaman.index', compact('peminjamen'));
    }

    /**
     * Show the form for creating a new resource.
     * Menampilkan form untuk menambah peminjaman baru.
     */
    public function create()
    {
        // Mengambil semua data anggota dan buku untuk ditampilkan di dropdown form.
        // Untuk buku, hanya yang stoknya > 0 yang diambil.
        $anggotas = Anggota::orderBy('nama')->get();
        $bukus = Buku::where('stok', '>', 0)->orderBy('judul')->get();
        
        // Menampilkan view 'peminjaman.create' dan mengirimkan data $anggotas dan $bukus
        return view('peminjaman.create', compact('anggotas', 'bukus'));
    }

    /**
     * Store a newly created resource in storage.
     * Menyimpan data peminjaman baru ke database.
     */
    public function store(Request $request)
    {
        // Validasi input dari form
        $request->validate([
            'anggota_id' => 'required|exists:anggotas,id',
            'buku_id' => 'required|exists:bukus,id',
            'tanggal_pinjam' => 'required|date',
            'tanggal_jatuh_tempo' => 'required|date|after_or_equal:tanggal_pinjam',
        ]);

        // Cek apakah anggota masih meminjam buku yang sama
        $peminjamanAktif = Peminjaman::where('anggota_id', $request->anggota_id)
                                    ->where('buku_id', $request->buku_id)
                                    ->where('status', 'dipinjam')
                                    ->first();

        if ($peminjamanAktif) {
            // Jika ada, kembalikan ke form dengan pesan error
            return redirect()->back()->with('error', 'Anggota ini masih meminjam buku yang sama.')->withInput();
        }

        // Cek stok buku
        $buku = Buku::findOrFail($request->buku_id);
        if ($buku->stok < 1) {
            // Jika stok habis, kembalikan ke form dengan pesan error
            return redirect()->back()->with('error', 'Stok buku habis.')->withInput();
        }

        // Kurangi stok buku
        $buku->decrement('stok');

        // Buat peminjaman baru
        Peminjaman::create([
            'anggota_id' => $request->anggota_id,
            'buku_id' => $request->buku_id,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'tanggal_jatuh_tempo' => $request->tanggal_jatuh_tempo,
            'status' => 'dipinjam'
        ]);

        // Redirect ke halaman daftar peminjaman dengan pesan sukses
        return redirect()->route('peminjaman.index')->with('success', 'Peminjaman berhasil ditambahkan.');
    }

    /**
     * Show the form for confirming the return of a book.
     * Menampilkan form konfirmasi pengembalian buku.
     */
    public function kembalikanForm($id)
    {
        // Cari data peminjaman berdasarkan ID, sertakan anggota dan buku
        $peminjaman = Peminjaman::with('anggota', 'buku')->findOrFail($id);
        
        // Cek apakah status buku masih 'dipinjam'
        if ($peminjaman->status !== 'dipinjam') {
            // Jika sudah dikembalikan, redirect ke halaman utama dengan pesan error
            return redirect()->route('peminjaman.index')->with('error', 'Buku sudah dikembalikan.');
        }
        
        // Tampilkan view 'peminjaman.kembalikan' dengan data $peminjaman
        return view('peminjaman.kembalikan', compact('peminjaman'));
    }

    /**
     * Process the return of a book.
     * Memproses pengembalian buku.
     */
    public function kembalikan($id)
    {
        // Cari data peminjaman berdasarkan ID
        $peminjaman = Peminjaman::findOrFail($id);
        
        // Cek lagi apakah status buku masih 'dipinjam'
        if ($peminjaman->status !== 'dipinjam') {
            return redirect()->route('peminjaman.index')->with('error', 'Buku sudah dikembalikan.');
        }
        
        // Tentukan tanggal kembali hari ini
        $tanggalKembali = now()->toDateString();
        
        // Tentukan status: 'terlambat' jika tanggal kembali lewat dari jatuh tempo, selain itu 'kembali'
        $status = ($tanggalKembali > $peminjaman->tanggal_jatuh_tempo) ? 'terlambat' : 'kembali';
        
        // Update data peminjaman
        $peminjaman->update([
            'tanggal_kembali' => $tanggalKembali,
            'status' => $status
        ]);
        
        // Tambah stok buku kembali
        $peminjaman->buku()->increment('stok');
        
        // Redirect ke halaman daftar peminjaman dengan pesan sukses
        return redirect()->route('peminjaman.index')->with('success', 'Buku berhasil dikembalikan.');
    }
}