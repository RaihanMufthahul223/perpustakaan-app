<?php

namespace Database\Factories;

use App\Models\Buku;
use App\Models\EksemplarBuku;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<EksemplarBuku>
 */
class EksemplarBukuFactory extends Factory
{
    protected $model = EksemplarBuku::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'id_buku' => Buku::factory(),
            'kode_inventaris' => 'INV-TST-'.strtoupper(fake()->unique()->bothify('??##??')),
            'lokasi_rak' => 'R-'.fake()->numberBetween(1, 20),
            'kondisi_fisik' => fake()->randomElement(['Baik', 'Rusak Ringan', 'Rusak Berat']),
            'status_sirkulasi' => 'Tersedia',
        ];
    }

    public function dipinjam(): static
    {
        return $this->state(fn (): array => [
            'status_sirkulasi' => 'Dipinjam',
        ]);
    }

    public function rusakBerat(): static
    {
        return $this->state(fn (): array => [
            'kondisi_fisik' => 'Rusak Berat',
        ]);
    }
}
