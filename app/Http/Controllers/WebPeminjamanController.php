<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Anggota;
use App\Models\Buku;
use App\Models\Peminjaman;

class WebPeminjamanController extends Controller
{
    public function form()
    {
        return view('pinjam', [
            'anggotas' => Anggota::all(),
            'bukus' => Buku::all()
        ]);
    }

    public function submit(Request $request)
    {
        $request->validate([
            'anggota_id' => 'required|exists:anggotas,id',
            'buku_id' => 'required|exists:bukus,id',
            'tanggal_pinjam' => 'required|date',
            'tanggal_jatuh_tempo' => 'required|date|after_or_equal:tanggal_pinjam',
        ]);

        // Cegah peminjaman ganda
        $exists = Peminjaman::where('anggota_id', $request->anggota_id)
            ->where('buku_id', $request->buku_id)
            ->where('status', 'dipinjam')
            ->exists();

        if ($exists) {
            return back()->with('error', 'Buku masih dipinjam oleh anggota ini');
        }

        $buku = Buku::findOrFail($request->buku_id);
        if ($buku->stok < 1) {
            return back()->with('error', 'Stok buku habis');
        }

        $buku->decrement('stok');

        Peminjaman::create([
            'anggota_id' => $request->anggota_id,
            'buku_id' => $request->buku_id,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'tanggal_jatuh_tempo' => $request->tanggal_jatuh_tempo,
            'status' => 'dipinjam'
        ]);

        return redirect('/pinjam')->with('success', 'Peminjaman berhasil');
    }

    public function daftar(Anggota $anggota)
    {
        return view('daftar-pinjaman', [
            'anggota' => $anggota,
            'pinjaman' => $anggota->bukus()->withPivot([
                'tanggal_pinjam',
                'tanggal_jatuh_tempo',
                'tanggal_kembali',
                'status'
            ])->get()
        ]);
    }
}
