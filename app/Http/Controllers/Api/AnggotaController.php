<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Anggota;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

/**
 * AnggotaController
 * 
 * Menangani semua operasi CRUD untuk model Anggota melalui API.
 * Endpoint ini digunakan oleh admin untuk mengelola data anggota perpustakaan.
 */
class AnggotaController extends Controller
{
    /**
     * Display a listing of the resource.
     * 
     * Menampilkan semua daftar anggota yang ada.
     * Bisa difilter berdasarkan pencarian (nama/nim/email).
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $search = $request->query('search');

        $query = Anggota::query();

        if ($search) {
            $query->where('nama', 'like', '%' . $search . '%')
                  ->orWhere('nim', 'like', '%' . $search . '%')
                  ->orWhere('email', 'like', '%' . $search . '%');
        }

        $anggotas = $query->orderBy('created_at', 'desc')->get();

        return response()->json([
            'message' => 'Daftar anggota berhasil diambil',
            'data' => $anggotas
        ]);
    }

    /**
     * Store a newly created resource in storage.
     * 
     * Menambahkan anggota baru ke dalam database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama' => 'required|string|max:255',
            'nim' => 'required|string|unique:anggotas,nim',
            'email' => 'required|email|unique:anggotas,email',
            'alamat' => 'nullable|string|max:255'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        $anggota = Anggota::create($request->all());

        return response()->json([
            'message' => 'Anggota berhasil ditambahkan',
            'data' => $anggota
        ], 201);
    }

    /**
     * Display the specified resource.
     * 
     * Menampilkan detail satu anggota berdasarkan ID.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $anggota = Anggota::findOrFail($id);

        return response()->json([
            'message' => 'Detail anggota berhasil diambil',
            'data' => $anggota
        ]);
    }

    /**
     * Update the specified resource in storage.
     * 
     * Memperbarui data anggota yang sudah ada.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $anggota = Anggota::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'nama' => 'required|string|max:255',
            'nim' => 'required|string|unique:anggotas,nim,' . $id,
            'email' => 'required|email|unique:anggotas,email,' . $id,
            'alamat' => 'nullable|string|max:255'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        $anggota->update($request->all());

        return response()->json([
            'message' => 'Anggota berhasil diperbarui',
            'data' => $anggota
        ]);
    }

    /**
     * Remove the specified resource from storage.
     * 
     * Menghapus data anggota dari database.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $anggota = Anggota::findOrFail($id);
        $anggota->delete();

        return response()->json([
            'message' => 'Anggota berhasil dihapus',
            'data' => null
        ], 200);
    }
}