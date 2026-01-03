<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Buku>
 */
class BukuFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'kode' => fake()->unique()->lexify('BK-##########'), // PERHATIKAN BARIS INI
            'judul' => fake()->sentence(3),
            'penulis' => fake()->name(),
            'tahun' => fake()->year(),
            'stok' => fake()->numberBetween(1, 10),
        ];
    }
}