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
        // Create user for Diskominfo role (Admin Kota - tidak punya dinas)
        User::create([
            'name' => 'Diskominfo User',
            'username' => 'diskominfo',
            'email' => 'diskominfo@example.com',
            'role_id' => 1, // diskominfo
            'dinas_id' => null, // Admin kota tidak terikat ke dinas tertentu
            'status' => 'Active',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);
        
        // Create user for OPD role (User Dinas - punya dinas)
        User::create([
            'name' => 'OPD User',
            'username' => 'opd',
            'email' => 'opd@example.com',
            'role_id' => 2, // opd
            'dinas_id' => 7, // Dinas Kominfo sebagai contoh
            'status' => 'Active',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);

        // Create user for Verificator role (Verifikator Dinas - punya dinas)
        User::create([
            'name' => 'Verificator User',
            'username' => 'verificator',
            'email' => 'verificator@example.com',
            'role_id' => 3, // verifikator
            'dinas_id' => 7, // Dinas Kominfo sebagai contoh
            'status' => 'Active',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);

        // Create user for Auditor role (Auditor - tidak punya dinas spesifik)
        User::create([
            'name' => 'Auditor User',
            'username' => 'auditor',
            'email' => 'auditor@example.com',
            'role_id' => 4, // auditor
            'dinas_id' => null, // Auditor bisa audit semua dinas
            'status' => 'Active',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);
    }
}
