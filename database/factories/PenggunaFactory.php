<?php

namespace Database\Factories;

use App\Models\Pengguna;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Pengguna>
 */
class PenggunaFactory extends Factory
{
    protected $model = Pengguna::class;

    public function definition(): array
    {
        return [
            'nama'           => fake()->name(),
            'email'          => fake()->unique()->userName() . '@student.telkomuniversity.ac.id',
            'password'       => 'password123', // otomatis di-hash oleh cast "hashed"
            'no_kontak'      => '08' . fake()->numerify('##########'),
            'remember_token' => Str::random(10),
        ];
    }

    public function admin(): static
    {
        // factory berjalan "unguarded", jadi kolom role (non-fillable) tetap bisa diisi
        return $this->state(['role' => Pengguna::ROLE_ADMIN]);
    }
}
