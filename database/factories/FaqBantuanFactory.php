<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\FaqBantuan>
 */
class FaqBantuanFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'judul' => fake()->sentence(6, true),
            'jawaban' => fake()->paragraphs(3, true),
            'role_id' => fake()->numberBetween(1, 4), // Assuming roles 1-4 from RoleSeeder
        ];
    }
}
