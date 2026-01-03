<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Peminjaman;
use App\Models\Buku;
use App\Models\Anggota;

class PeminjamanController extends Controller 
{ // <--- Tambahkan kurung kurawal buka ini


    /**
     * API PINJAM BUKU
     * Mencatat peminjaman buku baru dengan validasi stok dan duplikasi pinjaman.
     */
    public function pinjam(Request $req)
    {
        $data = $req->validate([
            'anggota_id' => 'required|exists:anggotas,id',
            'buku_id' => 'required|exists:bukus,id',
            'tanggal_pinjam' => 'required|date',
            'tanggal_jatuh_tempo' => 'required|date|after_or_equal:tanggal_pinjam',
        ]);

        DB::beginTransaction();
        try {
            $buku = Buku::findOrFail($data['buku_id']);
            abort_if($buku->stok < 1, 422, 'Stok buku habis');

            $masihPinjam = Peminjaman::where('anggota_id', $data['anggota_id'])
                ->where('buku_id', $data['buku_id'])
                ->where('status', 'dipinjam')
                ->exists();
            abort_if($masihPinjam, 422, 'Anggota masih meminjam buku ini');

            $buku->decrement('stok');
            $peminjaman = Peminjaman::create(array_merge($data, ['status' => 'dipinjam']));
            
            DB::commit();
            return response()->json(['message' => 'Peminjaman berhasil', 'data' => $peminjaman], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            if (in_array($e->getMessage(), ['Stok buku habis', 'Anggota masih meminjam buku ini'])) {
                return response()->json(['message' => $e->getMessage()], 422);
            }
            return response()->json(['message' => 'Terjadi kesalahan sistem.', 'error' => $e->getMessage()], 500);
        }
    }

    /**
     * API KEMBALIKAN BUKU (UTAMA)
     * Mengembalikan buku yang dipinjam dengan validasi status.
     */
    public function kembalikan(Peminjaman $peminjaman)
    {
        if (!$peminjaman) {
            return response()->json(['message' => 'Data peminjaman tidak ditemukan.'], 404);
        }

        DB::beginTransaction();
        try {
            if ($peminjaman->tanggal_kembali !== null || $peminjaman->status !== 'dipinjam') {
                return response()->json(['message' => 'Buku sudah dikembalikan sebelumnya.'], 422);
            }

            $statusTerlambat = now()->toDateString() > $peminjaman->tanggal_jatuh_tempo;
            
            $peminjaman->update([
                'tanggal_kembali' => now()->toDateString(),
                'status' => $statusTerlambat ? 'terlambat' : 'kembali'
            ]);
            
            if ($peminjaman->buku()) {
                $peminjaman->buku()->increment('stok');
            }
            
            DB::commit();
            return response()->json(['message' => 'Buku berhasil dikembalikan', 'data' => $peminjaman]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Terjadi kesalahan sistem.', 'error' => $e->getMessage()], 500);
        }
    }

    /**
     * API DAFTAR PINJAMAN ANGGOTA
     * Menampilkan daftar buku yang dipinjam oleh seorang anggota.
     */
    public function daftarPinjamanAnggota(Anggota $anggota)
    {
        try {
            $data = $anggota->bukus()
                ->withPivot(['id', 'tanggal_pinjam', 'tanggal_jatuh_tempo', 'tanggal_kembali', 'status'])
                ->get();
            return response()->json($data);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Gagal mengambil daftar pinjaman.', 'error' => $e->getMessage()], 500);
        }
    }

    /**
     * API KEMBALI BUKU (ALTERNATIF)
     * Mendukung route manual ID dengan pengecekan keberadaan data.
     */
    public function kembali($id)
    {
        $peminjaman = Peminjaman::find($id);

        if (!$peminjaman) {
            return response()->json(['message' => "ID Peminjaman $id tidak ditemukan."], 404);
        }
        
        return $this->kembalikan($peminjaman);
    }

    /**
     * API RIWAYAT PEMINJAMAN
     */
    public function riwayat($anggota_id)
    {
        $anggota = Anggota::find($anggota_id);

        if (!$anggota) {
            return response()->json(['message' => "Anggota dengan ID $anggota_id tidak ditemukan."], 404);
        }
        
        return $this->daftarPinjamanAnggota($anggota);
    }

    /**
 * ============================
 * API LAPORAN (TUGAS MAHASISWA NO. 2)
 * ============================
 * Menampilkan daftar buku yang sedang dipinjam beserta jumlah peminjamnya.
 */
public function laporanBukuDipinjam()
{
    try {
        $laporan = DB::table('peminjamens as p')
            ->join('bukus as b', 'p.buku_id', '=', 'b.id')
            ->select('b.id', 'b.judul', 'b.penulis', DB::raw('COUNT(p.anggota_id) as jumlah_peminjam'))
            ->where('p.status', 'dipinjam')
            ->groupBy('b.id', 'b.judul', 'b.penulis')
            ->orderBy('jumlah_peminjam', 'desc')
            ->get();

        return response()->json([
            'message' => 'Laporan buku yang sedang dipinjam berhasil diambil',
            'data' => $laporan
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'message' => 'Gagal mengambil laporan.',
            'error' => $e->getMessage()
        ], 500);
    }
}