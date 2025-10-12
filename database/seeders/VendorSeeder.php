<?php

namespace Database\Seeders;

use App\Models\Vendor;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class VendorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $vendors = [
            ['nama' => 'PT Dell Indonesia'],
            ['nama' => 'PT HP Indonesia'],
            ['nama' => 'PT Lenovo Indonesia'],
            ['nama' => 'PT Asus Indonesia'],
            ['nama' => 'PT Acer Indonesia'],
            ['nama' => 'PT Canon Indonesia'],
            ['nama' => 'PT Epson Indonesia'],
            ['nama' => 'PT Brother Indonesia'],
            ['nama' => 'PT Samsung Indonesia'],
            ['nama' => 'PT LG Electronics Indonesia'],
            ['nama' => 'PT Cisco Indonesia'],
            ['nama' => 'PT TP-Link Indonesia'],
            ['nama' => 'PT D-Link Indonesia'],
            ['nama' => 'PT Mikrotik Indonesia'],
            ['nama' => 'PT Microsoft Indonesia'],
            ['nama' => 'PT Oracle Indonesia'],
            ['nama' => 'PT IBM Indonesia'],
            ['nama' => 'PT Xiaomi Indonesia'],
            ['nama' => 'CV Mebel Jaya'],
            ['nama' => 'PT Furniture Indonesia'],
        ];

        foreach ($vendors as $vendor) {
            Vendor::create($vendor);
        }
    }
}
