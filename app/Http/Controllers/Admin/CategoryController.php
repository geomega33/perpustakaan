<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     * Menampilkan daftar semua kategori.
     */
    public function index()
    {
        // Mengambil semua data kategori dan urutkan berdasarkan yang terbaru
        $categories = Category::latest()->paginate(10);

        // Menampilkan view 'admin.categories.index' dan mengirim data $categories
        return view('admin.categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     * Menampilkan form untuk menambah kategori baru.
     */
    public function create()
    {
        // Menampilkan view 'admin.categories.create'
        return view('admin.categories.create');
    }

    /**
     * Store a newly created resource in storage.
     * Menyimpan data kategori baru ke database.
     */
    public function store(Request $request)
    {
        // Validasi data yang dikirim dari form
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name', // Nama kategori harus unik
        ]);

        // Membuat data kategori baru
        Category::create($request->all());

        // Mengalihkan ke halaman daftar kategori dengan pesan sukses
        return redirect()->route('admin.categories.index')->with('success', 'Kategori berhasil ditambahkan!');
    }

    /**
     * Show the form for editing the specified resource.
     * Menampilkan form untuk mengedit kategori yang dipilih.
     */
    public function edit(Category $category)
    {
        // Menampilkan view 'admin.categories.edit' dan mengirim data $category
        return view('admin.categories.edit', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     * Memperbarui data kategori di database.
     */
    public function update(Request $request, Category $category)
    {
        // Validasi data yang dikirim dari form
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $category->id, // Abaikan unik pada dirinya sendiri
        ]);

        // Memperbarui data kategori
        $category->update($request->all());

        // Mengalihkan ke halaman daftar kategori dengan pesan sukses
        return redirect()->route('admin.categories.index')->with('success', 'Kategori berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     * Menghapus data kategori dari database.
     */
    public function destroy(Category $category)
    {
        // Menghapus kategori
        $category->delete();

        // Mengalihkan ke halaman daftar kategori dengan pesan sukses
        return redirect()->route('admin.categories.index')->with('success', 'Kategori berhasil dihapus!');
    }
}