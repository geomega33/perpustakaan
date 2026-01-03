<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    // Kolom yang boleh diisi secara massal
    protected $fillable = ['user_id', 'book_id', 'borrow_date', 'return_date', 'status'];

    // Relasi: Satu transaksi dimiliki oleh satu user (anggota)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi: Satu transaksi hanya untuk satu buku
    public function book()
    {
        return $this->belongsTo(Book::class);
    }
}