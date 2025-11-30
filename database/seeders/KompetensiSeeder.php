<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class KompetensiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * 
     * Seeder ini berisi daftar kompetensi standar untuk SDM Pemerintah Kota SPBE
     */
    public function run(): void
    {
        $kompetensis = [
            // Kompetensi Teknis IT Infrastructure & Network
            ['nama' => 'Administrasi Jaringan Komputer'],
            ['nama' => 'Konfigurasi Router dan Switch'],
            ['nama' => 'Troubleshooting Jaringan'],
            ['nama' => 'Network Security'],
            ['nama' => 'Wireless Network Management'],
            ['nama' => 'VPN Configuration'],
            ['nama' => 'Administrasi Server Windows'],
            ['nama' => 'Administrasi Server Linux'],
            ['nama' => 'Virtualization (VMware/Hyper-V)'],
            ['nama' => 'Data Center Management'],
            ['nama' => 'Disaster Recovery Planning'],
            ['nama' => 'Cloud Infrastructure (AWS/Azure/GCP)'],

            // Kompetensi Database & Data Management
            ['nama' => 'MySQL Administration'],
            ['nama' => 'PostgreSQL Administration'],
            ['nama' => 'SQL Server Administration'],
            ['nama' => 'Database Design'],
            ['nama' => 'Database Performance Tuning'],
            ['nama' => 'Data Backup & Recovery'],
            ['nama' => 'Big Data Management'],
            ['nama' => 'Data Warehouse'],
            ['nama' => 'ETL Process'],

            // Kompetensi Programming & Development
            ['nama' => 'Pemrograman PHP'],
            ['nama' => 'Pemrograman Python'],
            ['nama' => 'Pemrograman JavaScript'],
            ['nama' => 'Framework Laravel'],
            ['nama' => 'Framework CodeIgniter'],
            ['nama' => 'Framework React.js'],
            ['nama' => 'Framework Vue.js'],
            ['nama' => 'Framework Node.js'],
            ['nama' => 'Mobile Development Android'],
            ['nama' => 'Mobile Development iOS'],
            ['nama' => 'Flutter Development'],
            ['nama' => 'React Native Development'],
            ['nama' => 'API Development'],
            ['nama' => 'RESTful Web Services'],
            ['nama' => 'Microservices Architecture'],
            ['nama' => 'Version Control (Git)'],

            // Kompetensi Security & Compliance
            ['nama' => 'Keamanan Siber'],
            ['nama' => 'Information Security Management'],
            ['nama' => 'Penetration Testing'],
            ['nama' => 'Security Audit'],
            ['nama' => 'ISO 27001 Implementation'],
            ['nama' => 'Incident Response'],
            ['nama' => 'Cyber Threat Analysis'],
            ['nama' => 'Digital Forensics'],
            ['nama' => 'GDPR & Data Privacy'],

            // Kompetensi Data Analytics & BI
            ['nama' => 'Data Analytics'],
            ['nama' => 'Business Intelligence'],
            ['nama' => 'Data Visualization'],
            ['nama' => 'Power BI'],
            ['nama' => 'Tableau'],
            ['nama' => 'Statistical Analysis'],
            ['nama' => 'Machine Learning'],
            ['nama' => 'Predictive Analytics'],

            // Kompetensi DevOps & Automation
            ['nama' => 'DevOps Implementation'],
            ['nama' => 'CI/CD Pipeline'],
            ['nama' => 'Docker Containerization'],
            ['nama' => 'Kubernetes Orchestration'],
            ['nama' => 'Infrastructure as Code'],
            ['nama' => 'Automation Scripting'],
            ['nama' => 'Monitoring & Logging'],

            // Kompetensi UI/UX & Design
            ['nama' => 'UI/UX Design'],
            ['nama' => 'Adobe Photoshop'],
            ['nama' => 'Adobe Illustrator'],
            ['nama' => 'Figma Design'],
            ['nama' => 'Adobe XD'],
            ['nama' => 'Prototyping'],
            ['nama' => 'User Research'],
            ['nama' => 'Graphic Design'],
            ['nama' => 'Video Editing'],
            ['nama' => 'Motion Graphics'],

            // Kompetensi E-Government & Smart City
            ['nama' => 'E-Government Architecture'],
            ['nama' => 'Smart City Implementation'],
            ['nama' => 'IoT for Smart City'],
            ['nama' => 'Sistem Pemerintahan Berbasis Elektronik (SPBE)'],
            ['nama' => 'Digital Government Services'],
            ['nama' => 'Interoperability Standards'],
            ['nama' => 'Open Data Management'],
            ['nama' => 'GIS (Geographic Information System)'],
            ['nama' => 'Command Center Operations'],

            // Kompetensi Project & Quality Management
            ['nama' => 'Project Management'],
            ['nama' => 'Agile/Scrum Methodology'],
            ['nama' => 'ITIL Framework'],
            ['nama' => 'COBIT Framework'],
            ['nama' => 'Quality Assurance'],
            ['nama' => 'Software Testing'],
            ['nama' => 'Risk Management'],
            ['nama' => 'Change Management'],
            ['nama' => 'Vendor Management'],
            ['nama' => 'IT Procurement'],

            // Kompetensi Manajerial & Leadership
            ['nama' => 'Kepemimpinan'],
            ['nama' => 'Strategic Planning'],
            ['nama' => 'Decision Making'],
            ['nama' => 'Team Management'],
            ['nama' => 'Conflict Resolution'],
            ['nama' => 'Performance Management'],
            ['nama' => 'Budgeting & Financial Planning'],
            ['nama' => 'Policy Development'],

            // Kompetensi Administrasi & Operasional
            ['nama' => 'Administrasi Perkantoran'],
            ['nama' => 'Pengelolaan Arsip Digital'],
            ['nama' => 'Document Management System'],
            ['nama' => 'Office Automation'],
            ['nama' => 'Pelayanan Publik'],
            ['nama' => 'Customer Service Excellence'],
            ['nama' => 'IT Asset Management'],
            ['nama' => 'IT Inventory Management'],
            ['nama' => 'Help Desk Management'],

            // Kompetensi Komunikasi & Pelatihan
            ['nama' => 'Komunikasi Efektif'],
            ['nama' => 'Public Speaking'],
            ['nama' => 'Presentation Skills'],
            ['nama' => 'Technical Writing'],
            ['nama' => 'Documentation'],
            ['nama' => 'Training Development'],
            ['nama' => 'User Training'],
            ['nama' => 'Knowledge Management'],

            // Kompetensi Digital Marketing & Content
            ['nama' => 'Digital Marketing'],
            ['nama' => 'Social Media Management'],
            ['nama' => 'Content Management System'],
            ['nama' => 'SEO/SEM'],
            ['nama' => 'Content Writing'],
            ['nama' => 'Copywriting'],
            ['nama' => 'Digital Campaign'],

            // Kompetensi Soft Skills
            ['nama' => 'Kerja Sama Tim'],
            ['nama' => 'Problem Solving'],
            ['nama' => 'Critical Thinking'],
            ['nama' => 'Analytical Thinking'],
            ['nama' => 'Time Management'],
            ['nama' => 'Adaptability'],
            ['nama' => 'Innovation & Creativity'],

            // Kompetensi Bahasa & Tools
            ['nama' => 'Bahasa Inggris'],
            ['nama' => 'Microsoft Office (Word, Excel, PowerPoint)'],
            ['nama' => 'Microsoft Project'],
            ['nama' => 'Microsoft Visio'],

            // Kompetensi Peraturan & Kebijakan
            ['nama' => 'Tata Kelola Pemerintahan'],
            ['nama' => 'Kebijakan Publik'],
            ['nama' => 'Peraturan Perundangan TIK'],
            ['nama' => 'UU ITE dan Turunannya'],
            ['nama' => 'Standar Keamanan Informasi Pemerintah'],
            ['nama' => 'e-Procurement'],
            ['nama' => 'LKPP Regulations'],

            // Additional Technical Competencies
            ['nama' => 'System Integration'],
            ['nama' => 'Network Design'],
            ['nama' => 'Hardware Installation'],
            ['nama' => 'Network Maintenance'],
            ['nama' => 'HTML/CSS'],
            ['nama' => 'Responsive Design'],
            ['nama' => 'System Analysis'],
            ['nama' => 'Business Requirements Analysis'],
            ['nama' => 'UML Modeling'],
            ['nama' => 'Process Analysis'],
            ['nama' => 'Process Improvement'],
            ['nama' => 'Access Control Management'],
            ['nama' => 'IT Audit'],
            ['nama' => 'Compliance Assessment'],
            ['nama' => 'SQL Programming'],
            ['nama' => 'Data Modeling'],
            ['nama' => 'Product Management'],
            ['nama' => 'Market Research'],
            ['nama' => 'Test Documentation'],
            ['nama' => 'Bug Tracking'],
            ['nama' => 'Automation Testing'],
            ['nama' => 'Video Production'],
            ['nama' => 'Creative Direction'],
            ['nama' => 'IT Operations Management'],
            ['nama' => 'Asset Lifecycle Management'],
            ['nama' => 'Cost Management'],
            ['nama' => 'Contract Management'],
            ['nama' => 'Negotiation'],
            ['nama' => 'Relationship Management'],
            ['nama' => 'IoT Architecture'],
            ['nama' => 'Sensor Technology'],
            ['nama' => 'Innovation Management'],
            ['nama' => 'Research & Development'],
            ['nama' => 'Technology Adoption'],
            ['nama' => 'Digital Transformation'],

            // Administrative & HR Competencies
            ['nama' => 'Kepegawaian'],
            ['nama' => 'HR Administration'],
            ['nama' => 'Financial Administration'],
            ['nama' => 'Financial Management'],
            ['nama' => 'Accounting'],
            ['nama' => 'Report Writing'],
            ['nama' => 'Data Entry'],
            ['nama' => 'Quality Control'],
            ['nama' => 'Database Operations'],
            ['nama' => 'Detail Oriented'],
            ['nama' => 'Communication Skills'],
        ];

        $timestamp = Carbon::now();

        foreach ($kompetensis as &$kompetensi) {
            $kompetensi['created_at'] = $timestamp;
            $kompetensi['updated_at'] = $timestamp;
        }

        DB::table('kompetensi')->insert($kompetensis);
    }
}
