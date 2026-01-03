<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    /**
     * Display a listing of the user's transaction history.
     * Menampilkan riwayat peminjaman buku milik anggota yang sedang login.
     */
    public function history()
    {
        // Mengambil user yang sedang login
        $user = auth()->user();

        // Mengambil semua transaksi yang dimiliki oleh user ini,
        // beserta data buku yang terkait, lalu urutkan dari yang terbaru
        $transactions = $user->transactions()->with('book')->latest()->paginate(10);

        // Menampilkan view 'member.transactions.history' dan mengirim data $transactions
        return view('member.transactions.history', compact('transactions'));
    }
}