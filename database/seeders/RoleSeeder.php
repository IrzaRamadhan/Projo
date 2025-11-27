<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Role::create(['nama' => 'diskominfo']);
        Role::create(['nama' => 'opd']);
        Role::create(['nama' => 'verifikator']);
        Role::create(['nama' => 'auditor']);
        Role::create(['nama' => 'admin dinas']);
        // Staff Dinas removed as per SPRINT-2 requirements
        Role::create(['nama' => 'teknisi']); // Read-only: Asset & Dashboard
        Role::create(['nama' => 'bidang']); // Read-only: Asset & Dashboard
        Role::create(['nama' => 'seksi']); // Read-only: Asset & Dashboard
    }
}
