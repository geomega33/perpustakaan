<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Buku;

class BukuSeeder extends Seeder
{
    public function run(): void
    {
        Buku::create([
            'kode' => 'BK001',
            'judul' => 'Basis Data',
            'penulis' => 'Fathansyah',
            'tahun' => 2018,
            'stok' => 10
        ]);

        Buku::create([
            'kode' => 'BK002',
            'judul' => 'Pemrograman Web',
            'penulis' => 'A. Widodo',
            'tahun' => 2020,
            'stok' => 
        ]);
    }
}