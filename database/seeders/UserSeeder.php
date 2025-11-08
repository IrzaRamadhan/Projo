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
        // Dinas Kominfo (id: 7)
        User::create([
            'name' => 'OPD Dinas Kominfo',
            'username' => 'opd_kominfo',
            'email' => 'opd@dinkominfo.go.id',
            'role_id' => 2, // opd
            'dinas_id' => 7, // Dinas Komunikasi dan Informatika
            'status' => 'Active',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
            'created_by' => $diskominfo->id,
            'updated_by' => $diskominfo->id,
        ]);

        // Create user for OPD role - Dinas Kesehatan (id: 1)
        User::create([
            'name' => 'OPD Dinas Kesehatan',
            'username' => 'opd_kesehatan',
            'email' => 'opd@dinkes.go.id',
            'role_id' => 2, // opd
            'dinas_id' => 1, // Dinas Kesehatan
            'status' => 'Active',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
            'created_by' => $diskominfo->id,
            'updated_by' => $diskominfo->id,
        ]);

        // Create user for Verificator role (Verifikator Dinas - punya dinas)
        // Dinas Kominfo (id: 7)
        User::create([
            'name' => 'Verifikator Dinas Kominfo',
            'username' => 'verif_kominfo',
            'email' => 'verifikator@dinkominfo.go.id',
            'role_id' => 3, // verifikator
            'dinas_id' => 7, // Dinas Komunikasi dan Informatika
            'status' => 'Active',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
            'created_by' => $diskominfo->id,
            'updated_by' => $diskominfo->id,
        ]);

        // Create user for Verificator role - Dinas Kesehatan (id: 1)
        User::create([
            'name' => 'Verifikator Dinas Kesehatan',
            'username' => 'verif_kesehatan',
            'email' => 'verifikator@dinkes.go.id',
            'role_id' => 3, // verifikator
            'dinas_id' => 1, // Dinas Kesehatan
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
        // Dinas Kominfo (id: 7)
        User::create([
            'name' => 'Admin Dinas Kominfo',
            'username' => 'admin_kominfo',
            'email' => 'admin@dinkominfo.go.id',
            'role_id' => 5, // admin dinas
            'dinas_id' => 7, // Dinas Komunikasi dan Informatika
            'status' => 'Active',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
            'created_by' => $diskominfo->id,
            'updated_by' => $diskominfo->id,
        ]);

        // Create user for Admin Dinas role - Dinas Kesehatan (id: 1)
        User::create([
            'name' => 'Admin Dinas Kesehatan',
            'username' => 'admin_kesehatan',
            'email' => 'admin@dinkes.go.id',
            'role_id' => 5, // admin dinas
            'dinas_id' => 1, // Dinas Kesehatan
            'status' => 'Active',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
            'created_by' => $diskominfo->id,
            'updated_by' => $diskominfo->id,
        ]);

        // Staff Dinas role removed as per SPRINT-2 requirements

        // Create user for Teknisi role (Read-only: Asset & Dashboard)
        // Dinas Kominfo (id: 7)
        User::create([
            'name' => 'Teknisi Dinas Kominfo',
            'username' => 'teknisi_kominfo',
            'email' => 'teknisi@dinkominfo.go.id',
            'role_id' => 6, // teknisi (staff dinas removed, teknisi now id 6)
            'dinas_id' => 7, // Dinas Komunikasi dan Informatika
            'status' => 'Active',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
            'created_by' => $diskominfo->id,
            'updated_by' => $diskominfo->id,
        ]);

        // Create user for Bidang role (Read-only: Asset & Dashboard)
        // Dinas Kesehatan (id: 1)
        User::create([
            'name' => 'Bidang Dinas Kesehatan',
            'username' => 'bidang_kesehatan',
            'email' => 'bidang@dinkes.go.id',
            'role_id' => 7, // bidang
            'dinas_id' => 1, // Dinas Kesehatan
            'status' => 'Active',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
            'created_by' => $diskominfo->id,
            'updated_by' => $diskominfo->id,
        ]);

        // Create user for Seksi role (Read-only: Asset & Dashboard)
        // Dinas Kominfo (id: 7)
        User::create([
            'name' => 'Seksi Dinas Kominfo',
            'username' => 'seksi_kominfo',
            'email' => 'seksi@dinkominfo.go.id',
            'role_id' => 8, // seksi
            'dinas_id' => 7, // Dinas Komunikasi dan Informatika
            'status' => 'Active',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
            'created_by' => $diskominfo->id,
            'updated_by' => $diskominfo->id,
        ]);
    }
}
