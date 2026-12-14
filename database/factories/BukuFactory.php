<?php

namespace Database\Factories;

use App\Models\Buku;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Buku>
 */
class BukuFactory extends Factory
{
    protected $model = Buku::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'judul' => fake()->sentence(3),
            'pengarang' => fake()->name(),
            'kategori' => fake()->randomElement(['Fiksi', 'Non Fiksi', 'Pelajaran', 'Referensi']),
            'sumber_dana' => fake()->randomElement(Buku::SUMBER_DANA),
            'lokasi_rak_default' => 'R-'.fake()->numberBetween(1, 20),
        ];
    }
}
