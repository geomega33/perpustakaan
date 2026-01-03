<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    use HasFactory;

    /**
     * Kolom yang boleh diisi secara massal (mass assignment).
     *
     * @var array
     */
    protected $fillable = [
        'anggota_id',
        'buku_id',
        'tanggal_pinjam',
        'tanggal_jatuh_tempo',
        'tanggal_kembali',
        'status',
    ];

    /**
     * Cast tipe data untuk kolom tanggal.
     *
     * @var array
     */
    protected $casts = [
        'tanggal_pinjam' => 'date',
        'tanggal_jatuh_tempo' => 'date',
        'tanggal_kembali' => 'date',
    ];

    /**
     * Konstanta status peminjaman.
     * Ini digunakan di controller untuk menghindari "magic string".
     */
    public const STATUS_DIPINJAM = 'dipinjam';
    public const STATUS_DIKEMBALIKAN = 'dikembalikan';

    /**
     * Relasi ke model Anggota.
     * Satu peminjaman dimiliki oleh satu anggota.
     */
    public function anggota()
    {
        return $this->belongsTo(Anggota::class);
    }

    /**
     * Relasi ke model Buku.
     * Satu peminjaman dimiliki oleh satu buku.
     */
    public function buku()
    {
        return $this->belongsTo(Buku::class);
    }
}