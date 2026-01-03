<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    use HasFactory;

    protected $fillable = ['kode', 'judul', 'penulis', 'tahun', 'stok'];

    public function anggotas()
    {
        return $this->belongsToMany(Anggota::class, 'peminjamen')
            ->withPivot(['tanggal_pinjam', 'tanggal_jatuh_tempo', 'tanggal_kembali', 'status'])
            ->withTimestamps();
    }

    public function peminjamen()
    {
        return $this->hasMany(Peminjaman::class);
    }
}