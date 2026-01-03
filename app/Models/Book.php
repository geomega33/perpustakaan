<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    // Kolom yang boleh diisi secara massal
    protected $fillable = ['title', 'author', 'publisher', 'description', 'category_id', 'stock', 'cover_image'];

    // Relasi: Satu buku hanya dimiliki oleh satu kategori
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Relasi: Satu buku bisa ada di banyak transaksi peminjaman
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
}