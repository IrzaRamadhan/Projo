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
        // Create user for Diskominfo role
        User::create([
            'name' => 'Diskominfo User',
            'username' => 'diskominfo',
            'email' => 'diskominfo@example.com',
            'role_id' => 1,
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);
        
        // Create user for OPD role
        User::create([
            'name' => 'OPD User',
            'username' => 'opd',
            'email' => 'opd@example.com',
            'role_id' => 2,
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);

        // Create user for Verificator role
        User::create([
            'name' => 'Verificator User',
            'username' => 'verificator',
            'email' => 'verificator@example.com',
            'role_id' => 3,
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);

        // Create user for Auditor role
        User::create([
            'name' => 'Auditor User',
            'username' => 'auditor',
            'email' => 'auditor@example.com',
            'role_id' => 4,
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);
    }
}
