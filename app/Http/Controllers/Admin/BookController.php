<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     * Menampilkan daftar semua buku.
     */
    public function index()
    {
        // Mengambil semua buku, beserta data kategorinya, lalu urutkan dari yang terbaru
        // paginate(10) untuk membatasi 10 data per halaman
        $books = Book::with('category')->latest()->paginate(10);

        // Menampilkan view 'admin.books.index' dan mengirim data $books
        return view('admin.books.index', compact('books'));
    }

    /**
     * Show the form for creating a new resource.
     * Menampilkan form untuk menambah buku baru.
     */
    public function create()
    {
        // Mengambil semua data kategori untuk ditampilkan di dropdown
        $categories = Category::all();

        // Menampilkan view 'admin.books.create' dan mengirim data $categories
        return view('admin.books.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     * Menyimpan data buku baru ke database.
     */
    public function store(Request $request)
    {
        // Validasi data yang dikirim dari form
        $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id', // Pastikan kategori ada di tabel categories
            'stock' => 'required|integer|min:0', // Stok tidak boleh negatif
        ]);

        // Membuat data buku baru dengan data yang sudah divalidasi
        Book::create($request->all());

        // Mengalihkan ke halaman daftar buku dengan pesan sukses
        return redirect()->route('admin.books.index')->with('success', 'Buku berhasil ditambahkan!');
    }

    /**
     * Show the form for editing the specified resource.
     * Menampilkan form untuk mengedit buku yang dipilih.
     */
    public function edit(Book $book)
    {
        // Mengambil semua data kategori untuk dropdown
        $categories = Category::all();

        // Menampilkan view 'admin.books.edit' dan mengirim data $book dan $categories
        return view('admin.books.edit', compact('book', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     * Memperbarui data buku di database.
     */
    public function update(Request $request, Book $book)
    {
        // Validasi data yang dikirim dari form
        $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'stock' => 'required|integer|min:0',
        ]);

        // Memperbarui data buku dengan data baru
        $book->update($request->all());

        // Mengalihkan ke halaman daftar buku dengan pesan sukses
        return redirect()->route('admin.books.index')->with('success', 'Buku berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     * Menghapus data buku dari database.
     */
    public function destroy(Book $book)
    {
        // Menghapus buku
        $book->delete();

        // Mengalihkan ke halaman daftar buku dengan pesan sukses
        return redirect()->route('admin.books.index')->with('success', 'Buku berhasil dihapus!');
    }
}