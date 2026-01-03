<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

/**
 * BukuController
 * 
 * Menangani semua operasi CRUD untuk model Buku melalui API.
 * Endpoint ini digunakan oleh admin untuk mengelola data buku di perpustakaan.
 */
class BukuController extends Controller
{
    /**
     * Display a listing of the resource.
     * 
     * Menampilkan semua daftar buku yang ada.
     * Bisa difilter berdasarkan pencarian (judul/penulis).
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        // Ambil query parameter 'search' dari URL, misal: /api/buku?search=Laravel
        $search = $request->query('search');

        $query = Buku::query();

        // Jika ada parameter 'search', filter buku berdasarkan judul atau penulis
        if ($search) {
            $query->where('judul', 'like', '%' . $search . '%')
                  ->orWhere('penulis', 'like', '%' . $search . '%');
        }

        // Ambil data buku, urutkan berdasarkan yang terbaru
        $bukus = $query->orderBy('created_at', 'desc')->get();

        return response()->json([
            'message' => 'Daftar buku berhasil diambil',
            'data' => $bukus
        ]);
    }

    /**
     * Store a newly created resource in storage.
     * 
     * Menambahkan buku baru ke dalam database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // 1. Validasi input dari user
        $validator = Validator::make($request->all(), [
            'kode' => 'required|string|unique:bukus,kode',
            'judul' => 'required|string|max:255',
            'penulis' => 'nullable|string|max:255',
            'tahun' => 'nullable|integer|digits:4',
            'stok' => 'required|integer|min:0'
        ]);

        // 2. Jika validasi gagal, kirim pesan error
        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        // 3. Buat data buku baru
        $buku = Buku::create($request->all());

        return response()->json([
            'message' => 'Buku berhasil ditambahkan',
            'data' => $buku
        ], 201); // 201 Created
    }

    /**
     * Display the specified resource.
     * 
     * Menampilkan detail satu buku berdasarkan ID.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        // Cari buku berdasarkan ID, jika tidak ada akan otomatis 404
        $buku = Buku::findOrFail($id);

        return response()->json([
            'message' => 'Detail buku berhasil diambil',
            'data' => $buku
        ]);
    }

    /**
     * Update the specified resource in storage.
     * 
     * Memperbarui data buku yang sudah ada.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        // Cari buku berdasarkan ID
        $buku = Buku::findOrFail($id);

        // 1. Validasi input
        $validator = Validator::make($request->all(), [
            'kode' => 'required|string|unique:bukus,kode,' . $id, // Abaikan kode untuk buku ini sendiri
            'judul' => 'required|string|max:255',
            'penulis' => 'nullable|string|max:255',
            'tahun' => 'nullable|integer|digits:4',
            'stok' => 'required|integer|min:0'
        ]);

        // 2. Jika validasi gagal
        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        // 3. Update data buku
        $buku->update($request->all());

        return response()->json([
            'message' => 'Buku berhasil diperbarui',
            'data' => $buku
        ]);
    }

    /**
     * Remove the specified resource from storage.
     * 
     * Menghapus data buku dari database.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        // Cari buku berdasarkan ID
        $buku = Buku::findOrFail($id);

        // Hapus buku
        $buku->delete();

        return response()->json([
            'message' => 'Buku berhasil dihapus',
            'data' => null
        ], 200); // 200 OK
    }
}