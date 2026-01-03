<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Anggota;
use App\Models\Buku;
use App\Models\Peminjaman;

class PerpustakaanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Buat 5 anggota
        $anggotas = Anggota::factory(5)->create();

        // Buat 10 buku dengan kode unik tanpa Faker unique()
        for ($i = 1; $i <= 10; $i++) {
            Buku::create([
                'kode' => 'BK' . str_pad($i, 3, '0', STR_PAD_LEFT), // BK001, BK002, ..., BK010
                'judul' => fake()->sentence(3),
                'penulis' => fake()->name(),
                'tahun' => fake()->year(),
                'stok' => fake()->numberBetween(1, 10),
            ]);
        }

        // Buat 5 transaksi peminjaman
        $bukus = Buku::all(); // Ambil semua buku yang baru dibuat
        for ($i = 0; $i < 5; $i++) {
            $anggota = $anggotas->random();
            $buku = $bukus->random();

            // Cek agar tidak duplikat
            $exists = Peminjaman::where('anggota_id', $anggota->id)
                                ->where('buku_id', $buku->id)
                                ->where('status', 'dipinjam')
                                ->exists();

            if (!$exists) {
                Peminjaman::create([
                    'anggota_id' => $anggota->id,
                    'buku_id' => $buku->id,
                    'tanggal_pinjam' => now()->subDays(rand(1, 10))->toDateString(),
                    'tanggal_jatuh_tempo' => now()->subDays(rand(1, 5))->toDateString(),
                    'status' => 'dipinjam',
                ]);
                // Kurangi stok
                $buku->decrement('stok');
            }
        }
    }
}