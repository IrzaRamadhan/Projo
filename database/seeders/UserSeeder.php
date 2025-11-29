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
        // Admin - Diskominfo (Admin Kota - tidak punya unit kerja spesifik)
        User::create([
            'name' => 'Diskominfo',
            'username' => 'diskominfo',
            'email' => 'diskominfo@diskominfo.go.id',
            'password' => Hash::make('password'),
            'profile' => null,
            'alamat' => 'Jl. Sudirman No. 1, Jakarta Pusat',
            'unit_kerja_id' => 1, // Sekretariat
            'role_id' => 1, // Admin
            'status' => 'Active',
        ]);

        // User - OPD Dinas Kominfo
        User::create([
            'name' => 'OPD Dinas Kominfo',
            'username' => 'opd_kominfo',
            'email' => 'opd@diskominfo.go.id',
            'password' => Hash::make('password'),
            'profile' => null,
            'alamat' => 'Jl. Gatot Subroto No. 45, Jakarta Selatan',
            'unit_kerja_id' => 5, // Bidang Infrastruktur TI
            'role_id' => 2, // User
            'status' => 'Active',
        ]);

        // User - OPD Dinas Kesehatan
        User::create([
            'name' => 'OPD Dinas Kesehatan',
            'username' => 'opd_kesehatan',
            'email' => 'opd@dinkes.go.id',
            'password' => Hash::make('password'),
            'profile' => null,
            'alamat' => 'Jl. HR Rasuna Said No. 10, Jakarta Selatan',
            'unit_kerja_id' => 9, // Bidang Aplikasi dan Layanan
            'role_id' => 2, // User
            'status' => 'Active',
        ]);

        // Verifikator - Dinas Kominfo
        User::create([
            'name' => 'Verifikator Dinas Kominfo',
            'username' => 'verif_kominfo',
            'email' => 'verifikator@diskominfo.go.id',
            'password' => Hash::make('password'),
            'profile' => null,
            'alamat' => 'Jl. Thamrin No. 20, Jakarta Pusat',
            'unit_kerja_id' => 5, // Bidang Infrastruktur TI
            'role_id' => 3, // Verifikator
            'status' => 'Active',
        ]);

        // Verifikator - Dinas Kesehatan
        User::create([
            'name' => 'Verifikator Dinas Kesehatan',
            'username' => 'verif_kesehatan',
            'email' => 'verifikator@dinkes.go.id',
            'password' => Hash::make('password'),
            'profile' => null,
            'alamat' => 'Jl. Kuningan No. 15, Jakarta Selatan',
            'unit_kerja_id' => 9, // Bidang Aplikasi dan Layanan
            'role_id' => 3, // Verifikator
            'status' => 'Active',
        ]);

        // Create user for Admin Dinas role (Admin Dinas - punya dinas) // Dinas Kominfo (id: 7)
        // Admin Dinas - Kominfo (id: 7)
        User::create([
            'name' => 'Admin Dinas Kominfo',
            'username' => 'admin_kominfo',
            'email' => 'admin@dinkominfo.go.id',
            'role_id' => 5, // admin dinas
            'unit_kerja_id' => 9, // Bidang Aplikasi dan Layanan
            'status' => 'Active',
            'password' => Hash::make('password'),
            'profile' => null,
            'alamat' => 'Jl. Kuningan No. 15, Jakarta Selatan',

        ]);

        // Admin Dinas - Kesehatan (id: 1)
        User::create([
            'name' => 'Admin Dinas Kesehatan',
            'username' => 'admin_kesehatan',
            'email' => 'admin@dinkes.go.id',
            'role_id' => 5, // admin dinas
            'unit_kerja_id' => 9, // Bidang Aplikasi dan Layanan
            'status' => 'Active',
            'password' => Hash::make('password'),
            'profile' => null,
            'alamat' => 'Jl. Kuningan No. 15, Jakarta Selatan',

        ]);
        // Auditor - Bisa audit semua unit
        User::create([
            'name' => 'Auditor System',
            'username' => 'auditor',
            'email' => 'auditor@diskominfo.go.id',
            'password' => Hash::make('password'),
            'profile' => null,
            'alamat' => 'Jl. Merdeka No. 100, Jakarta Pusat',
            'unit_kerja_id' => 1, // Sekretariat
            'role_id' => 4, // Auditor
            'status' => 'Active',
        ]);

        // Teknisi - Dinas Kominfo
        User::create([
            'name' => 'Teknisi Dinas Kominfo',
            'username' => 'teknisi_kominfo',
            'email' => 'teknisi@diskominfo.go.id',
            'password' => Hash::make('password'),
            'profile' => null,
            'alamat' => 'Jl. Senopati No. 25, Jakarta Selatan',
            'unit_kerja_id' => 5, // Bidang Infrastruktur TI
            'role_id' => 5, // Teknisi
            'status' => 'Active',
        ]);

        // Teknisi - Dinas Kesehatan
        User::create([
            'name' => 'Teknisi Dinas Kesehatan',
            'username' => 'teknisi_kesehatan',
            'email' => 'teknisi@dinkes.go.id',
            'password' => Hash::make('password'),
            'profile' => null,
            'alamat' => 'Jl. Casablanca No. 88, Jakarta Selatan',
            'unit_kerja_id' => 9, // Bidang Aplikasi dan Layanan
            'role_id' => 5, // Teknisi
            'status' => 'Active',
        ]);

        // Bidang - Dinas Kominfo
        User::create([
            'name' => 'Bidang Infrastruktur TI',
            'username' => 'bidang_infrastruktur',
            'email' => 'bidang.infra@diskominfo.go.id',
            'password' => Hash::make('password'),
            'profile' => null,
            'alamat' => 'Jl. Sisingamangaraja No. 12, Jakarta Selatan',
            'unit_kerja_id' => 5, // Bidang Infrastruktur TI
            'role_id' => 6, // Bidang
            'status' => 'Active',
        ]);

        // Bidang - Keamanan Informasi
        User::create([
            'name' => 'Bidang Keamanan Informasi',
            'username' => 'bidang_keamanan',
            'email' => 'bidang.keamanan@diskominfo.go.id',
            'password' => Hash::make('password'),
            'profile' => null,
            'alamat' => 'Jl. Pattimura No. 5, Jakarta Selatan',
            'unit_kerja_id' => 13, // Bidang Keamanan Informasi
            'role_id' => 6, // Bidang
            'status' => 'Active',
        ]);

        // Seksi - Jaringan dan Komunikasi Data
        User::create([
            'name' => 'Seksi Jaringan dan Komunikasi Data',
            'username' => 'seksi_jaringan',
            'email' => 'seksi.jaringan@diskominfo.go.id',
            'password' => Hash::make('password'),
            'profile' => null,
            'alamat' => 'Jl. Rasuna Said Kav C-22, Jakarta Selatan',
            'unit_kerja_id' => 6, // Seksi Jaringan dan Komunikasi Data
            'role_id' => 7, // Seksi
            'status' => 'Active',
        ]);

        // Seksi - Pengembangan Aplikasi
        User::create([
            'name' => 'Seksi Pengembangan Aplikasi',
            'username' => 'seksi_aplikasi',
            'email' => 'seksi.aplikasi@diskominfo.go.id',
            'password' => Hash::make('password'),
            'profile' => null,
            'alamat' => 'Jl. Jenderal Sudirman Kav 52-53, Jakarta Selatan',
            'unit_kerja_id' => 10, // Seksi Pengembangan Aplikasi
            'role_id' => 7, // Seksi
            'status' => 'Active',
        ]);
    }
}
