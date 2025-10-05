<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create user for OPD role
        User::create([
            'name' => 'OPD User',
            'email' => 'opd@example.com',
            'role' => 'opd',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);

        // Create user for Verificator role
        User::create([
            'name' => 'Verificator User',
            'email' => 'verificator@example.com',
            'role' => 'verificator',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);

        // Create user for Diskominfo role
        User::create([
            'name' => 'Diskominfo User',
            'email' => 'diskominfo@example.com',
            'role' => 'diskominfo',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);

        // Create user for Auditor role
        User::create([
            'name' => 'Auditor User',
            'email' => 'auditor@example.com',
            'role' => 'auditor',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);
    }
}
