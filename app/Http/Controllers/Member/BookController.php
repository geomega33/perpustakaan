<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     * Menampilkan daftar buku yang tersedia (stok > 0) untuk anggota.
     */
    public function index()
    {
        // Mengambil buku yang stoknya lebih dari 0,
        // beserta data kategorinya, lalu urutkan dari yang terbaru
        $books = Book::where('stock', '>', 0)
                     ->with('category')
                     ->latest()
                     ->paginate(12); // Tampilkan 12 buku per halaman

        // Menampilkan view 'member.books.index' dan mengirim data $books
        return view('member.books.index', compact('books'));
    }

    /**
     * Search for a specific book.
     * Mencari buku berdasarkan judul, penulis, atau kategori.
     */
    public function search(Request $request)
    {
        // Mengambil input dari form pencarian
        $query = $request->input('query');

        // Mencari buku yang judul/penulis/kategorinya mengandung kata kunci
        // dan pastikan stoknya tersedia
        $books = Book::where('stock', '>', 0)
            ->where(function ($q) use ($query) {
                $q->where('title', 'LIKE', "%{$query}%")
                  ->orWhere('author', 'LIKE', "%{$query}%")
                  ->orWhereHas('category', function ($subQ) use ($query) {
                      $subQ->where('name', 'LIKE', "%{$query}%");
                  });
            })
            ->with('category')
            ->paginate(12);

        // Menampilkan view yang sama dengan index, tetapi dengan hasil pencarian
        // Kirim juga variabel $query agar bisa ditampilkan di form pencarian
        return view('member.books.index', compact('books', 'query'));
    }
}