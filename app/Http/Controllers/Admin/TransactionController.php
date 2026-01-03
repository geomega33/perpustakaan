<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    /**
     * Display a listing of the resource.
     * Menampilkan daftar semua transaksi (peminjaman & pengembalian).
     */
    public function index()
    {
        // Mengambil semua transaksi, beserta data user dan buku yang terkait
        // Urutkan dari yang terbaru
        $transactions = Transaction::with('user', 'book')->latest()->paginate(10);

        // Menampilkan view 'admin.transactions.index' dan mengirim data $transactions
        return view('admin.transactions.index', compact('transactions'));
    }

    /**
     * Memproses peminjaman buku.
     * Method ini dipanggil dari form peminjaman.
     */
    public function borrowBook(Request $request)
    {
        // Validasi input
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'book_id' => 'required|exists:books,id',
        ]);

        $user = User::find($request->user_id);
        $book = Book::find($request->book_id);

        // Cek apakah stok buku tersedia
        if ($book->stock < 1) {
            return redirect()->back()->with('error', 'Stok buku "' . $book->title . '" tidak tersedia.');
        }

        // Cek apakah user sudah meminjam buku ini dan belum mengembalikan
        $existingTransaction = Transaction::where('user_id', $user->id)
                                          ->where('book_id', $book->id)
                                          ->where('status', 'borrowed')
                                          ->first();

        if ($existingTransaction) {
            return redirect()->back()->with('error', 'User "' . $user->name . '" sudah meminjam buku ini.');
        }

        // Buat transaksi peminjaman baru
        Transaction::create([
            'user_id' => $user->id,
            'book_id' => $book->id,
            'borrow_date' => now()->format('Y-m-d'),
            'status' => 'borrowed',
        ]);

        // Kurangi stok buku
        $book->decrement('stock');

        return redirect()->route('admin.transactions.index')->with('success', 'Buku "' . $book->title . '" berhasil dipinjam oleh ' . $user->name . '.');
    }

    /**
     * Memproses pengembalian buku.
     * Method ini dipanggil dari form pengembalian.
     */
    public function returnBook(Request $request)
    {
        // Validasi input
        $request->validate([
            'transaction_id' => 'required|exists:transactions,id',
        ]);

        $transaction = Transaction::find($request->transaction_id);

        // Cek apakah status buku sudah 'returned'
        if ($transaction->status == 'returned') {
            return redirect()->back()->with('error', 'Buku ini sudah dikembalikan.');
        }

        // Update status transaksi dan tanggal pengembalian
        $transaction->update([
            'status' => 'returned',
            'return_date' => now()->format('Y-m-d'),
        ]);

        // Tambah stok buku
        $transaction->book->increment('stock');

        return redirect()->route('admin.transactions.index')->with('success', 'Buku "' . $transaction->book->title . '" berhasil dikembalikan oleh ' . $transaction->user->name . '.');
    }
}