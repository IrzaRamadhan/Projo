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
        $diskominfo = User::create([
            'name' => 'Diskominfo User',
            'username' => 'diskominfo',
            'email' => 'diskominfo@example.com',
            'role_id' => 1, // diskominfo
            'dinas_id' => null, // Admin kota tidak terikat ke dinas tertentu
            'status' => 'Active',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
            'created_by' => null, // First user, no creator
            'updated_by' => null,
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
            'created_by' => $diskominfo->id,
            'updated_by' => $diskominfo->id,
        ]);

        // Create user for Verificator role (Verifikator Dinas - punya dinas)
        User::create([
            'name' => 'Verifikator User',
            'username' => 'verifikator',
            'email' => 'verifikator@example.com',
            'role_id' => 3, // verifikator
            'dinas_id' => 7, // Dinas Kominfo sebagai contoh
            'status' => 'Active',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
            'created_by' => $diskominfo->id,
            'updated_by' => $diskominfo->id,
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
            'created_by' => $diskominfo->id,
            'updated_by' => $diskominfo->id,
        ]);

        // Create user for Admin Dinas role (Admin Dinas - punya dinas)
        User::create([
            'name' => 'Admin OPD',
            'username' => 'admin_opd',
            'email' => 'admin_dinas@mail.com',
            'role_id' => 5, // admin dinas
            'dinas_id' => 7, // Dinas Kominfo sebagai contoh
            'status' => 'Active',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
            'created_by' => $diskominfo->id,
            'updated_by' => $diskominfo->id,
        ]);

        // Create user for Bidang role (Staff bidang - punya dinas)
        User::create([
            'name' => 'User Bidang',
            'username' => 'bidang',
            'email' => 'bidang@gmail.com',
            'role_id' => 6, // staff dinas
            'dinas_id' => 7, // Dinas Kominfo sebagai contoh
            'status' => 'Active',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
            'created_by' => $diskominfo->id,
            'updated_by' => $diskominfo->id,
        ]);
        // Create user for Staff Dinas role (Staff Dinas - punya dinas)
        User::create([
            'name' => 'User Seksi',
            'username' => 'seksi',
            'email' => 'seksi@gmail.com',
            'role_id' => 6, // staff dinas
            'dinas_id' => 7, // Dinas Kominfo sebagai contoh
            'status' => 'Active',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
            'created_by' => $diskominfo->id,
            'updated_by' => $diskominfo->id,
        ]);
        // Create user for Staff Dinas role (Staff Dinas - punya dinas)
        User::create([
            'name' => 'User Teknisi',
            'username' => 'teknisi',
            'email' => 'teknisi@gmail.com',
            'role_id' => 6, // staff dinas
            'dinas_id' => 7, // Dinas Kominfo sebagai contoh
            'status' => 'Active',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
            'created_by' => $diskominfo->id,
            'updated_by' => $diskominfo->id,
        ]);
    }
}
