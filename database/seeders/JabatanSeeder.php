<?php

namespace Database\Seeders;

use App\Models\Jabatan;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class JabatanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $jabatans = [
            // Kepemimpinan & Struktural
            ['nama' => 'Kepala Dinas Komunikasi dan Informatika'],
            ['nama' => 'Sekretaris Dinas'],
            ['nama' => 'Kepala Bidang Infrastruktur TIK'],
            ['nama' => 'Kepala Bidang Aplikasi Informatika'],
            ['nama' => 'Kepala Bidang Layanan E-Government'],
            ['nama' => 'Kepala Bidang Keamanan Informasi'],
            ['nama' => 'Kepala Seksi Infrastruktur Jaringan'],
            ['nama' => 'Kepala Seksi Data Center'],
            ['nama' => 'Kepala Seksi Pengembangan Aplikasi'],
            ['nama' => 'Kepala Seksi Integrasi Sistem'],

            // Administrasi & Tata Usaha
            ['nama' => 'Kasubag Umum dan Kepegawaian'],
            ['nama' => 'Kasubag Keuangan'],
            ['nama' => 'Kasubag Perencanaan dan Pelaporan'],
            ['nama' => 'Staf Administrasi Umum'],
            ['nama' => 'Staf Administrasi Keuangan'],
            ['nama' => 'Staf Kepegawaian'],
            ['nama' => 'Operator Data Entry'],
            ['nama' => 'Arsiparis'],

            // IT Infrastructure & Network
            ['nama' => 'Network Administrator'],
            ['nama' => 'System Administrator'],
            ['nama' => 'Database Administrator'],
            ['nama' => 'Server Administrator'],
            ['nama' => 'IT Support Specialist'],
            ['nama' => 'Network Engineer'],
            ['nama' => 'Data Center Operator'],
            ['nama' => 'Teknisi Jaringan'],
            ['nama' => 'Help Desk Officer'],

            // Development & Programming
            ['nama' => 'Programmer'],
            ['nama' => 'Web Developer'],
            ['nama' => 'Mobile Developer'],
            ['nama' => 'Full Stack Developer'],
            ['nama' => 'Backend Developer'],
            ['nama' => 'Frontend Developer'],
            ['nama' => 'Software Engineer'],
            ['nama' => 'System Analyst'],
            ['nama' => 'Business Analyst'],

            // Security & Compliance
            ['nama' => 'Information Security Officer'],
            ['nama' => 'Cyber Security Analyst'],
            ['nama' => 'Security Administrator'],
            ['nama' => 'IT Auditor'],

            // Data & Analytics
            ['nama' => 'Data Analyst'],
            ['nama' => 'Data Scientist'],
            ['nama' => 'Business Intelligence Analyst'],
            ['nama' => 'Database Developer'],

            // Project & Quality
            ['nama' => 'Project Manager IT'],
            ['nama' => 'Product Manager'],
            ['nama' => 'Scrum Master'],
            ['nama' => 'Quality Assurance Engineer'],
            ['nama' => 'Quality Control Tester'],

            // Digital Services & Content
            ['nama' => 'Digital Marketing Officer'],
            ['nama' => 'Social Media Officer'],
            ['nama' => 'Content Manager'],
            ['nama' => 'Graphic Designer'],
            ['nama' => 'UI/UX Designer'],
            ['nama' => 'Videographer'],
            ['nama' => 'Multimedia Specialist'],

            // Operations & Maintenance
            ['nama' => 'IT Operations Manager'],
            ['nama' => 'DevOps Engineer'],
            ['nama' => 'IT Asset Manager'],
            ['nama' => 'IT Procurement Officer'],
            ['nama' => 'Vendor Management Officer'],

            // Training & Documentation
            ['nama' => 'IT Trainer'],
            ['nama' => 'Technical Writer'],
            ['nama' => 'Documentation Specialist'],

            // Smart City & Innovation
            ['nama' => 'Smart City Coordinator'],
            ['nama' => 'IoT Specialist'],
            ['nama' => 'Innovation Officer'],
            ['nama' => 'Digital Transformation Specialist'],
        ];

        foreach ($jabatans as $jabatan) {
            Jabatan::create($jabatan);
        }
    }
}
