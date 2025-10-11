<?php

namespace Database\Seeders;

use App\Models\FaqBantuan;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FaqBantuanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        FaqBantuan::factory()->count(10)->create();
    }
}
