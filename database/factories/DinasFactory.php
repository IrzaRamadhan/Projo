<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Dinas>
 */
class DinasFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => 'Dinas ' . fake()->randomElement([
                'Komunikasi dan Informatika',
                'Pendidikan',
                'Kesehatan',
                'Pekerjaan Umum',
                'Sosial',
                'Lingkungan Hidup',
                'Kependudukan dan Pencatatan Sipil',
                'Perhubungan',
                'Pariwisata',
                'Perindustrian dan Perdagangan'
            ]),
        ];
    }
}
