<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Anggota extends Model
{
    use HasFactory;

    protected $fillable = ['nama', 'nim', 'email', 'alamat'];

    public function bukus()
    {
        return $this->belongsToMany(Buku::class, 'peminjamen')
            ->withPivot(['tanggal_pinjam', 'tanggal_jatuh_tempo', 'tanggal_kembali', 'status'])
            ->withTimestamps();
    }

    public function peminjamen()
    {
        return $this->hasMany(Peminjaman::class);
    }
}