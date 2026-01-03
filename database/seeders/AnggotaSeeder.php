<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Anggota;

class AnggotaSeeder extends Seeder
{
    /**
     * 
     */
    public function run(): void
    {
        Anggota::create([
            'nama' => 'Budi Santoso',
            'nim' => '24123401',
            'email' => 'budi@example.com',
            'alamat' => 'Pekanbaru'
        ]);

        Anggota::create([
            'nama' => 'Siti Aminah',
            'nim' => '24123402',
            'email' => 'siti@example.com',
            'alamat' => 'Rumbai'
        ]);

        Anggota::create([
            'nama' => 'Ahmad Fauzi',
            'nim' => '24123403',
            'email' => 'ahmad@example.com',
            'alamat' => 'Panam'
        ]);

        Anggota::create([
            'nama' => 'Rina Lestari',
            'nim' => '24123404',
            'email' => 'rina@example.com',
            'alamat' => 'Marpoyan'
        ]);

        Anggota::create([
            'nama' => 'Dewi Saputri',
            'nim' => '24123405',
            'email' => 'dewi@example.com',
            'alamat' => 'Sukajadi'
        ]);
    }
}