<?php

namespace Database\Factories;

use App\Models\Kategori;
use App\Models\Laporan;
use App\Models\Pengguna;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Laporan>
 */
class LaporanFactory extends Factory
{
    protected $model = Laporan::class;

    public function definition(): array
    {
        return [
            'id_pengguna' => Pengguna::factory(),
            'id_kategori' => fn () => Kategori::firstOrCreate(['nama_kategori' => 'Lainnya'])->id,
            'jenis'       => fake()->randomElement(Laporan::JENIS),
            'nama_barang' => fake()->words(3, true),
            'deskripsi'   => fake()->sentence(),
            'lokasi'      => fake()->randomElement(['Kantin', 'Perpustakaan', 'Masjid', 'Lobi']),
            'tanggal'     => fake()->dateTimeBetween('-1 month')->format('Y-m-d'),
            'status'      => 'menunggu',
        ];
    }

    public function aktif(): static
    {
        return $this->state(['status' => 'aktif']);
    }
}
