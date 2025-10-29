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
        Role::create(['name' => 'diskominfo']);
        Role::create(['name' => 'opd']);
        Role::create(['name' => 'verifikator']);
        Role::create(['name' => 'auditor']);
        Role::create(['name' => 'admin dinas']);
        Role::create(['name' => 'staff dinas']);
    }
}
