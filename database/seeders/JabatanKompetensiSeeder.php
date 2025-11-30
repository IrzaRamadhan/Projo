<?php

namespace Database\Seeders;

use App\Models\Jabatan;
use App\Models\Kompetensi;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JabatanKompetensiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * 
     * Mapping kompetensi yang dibutuhkan untuk setiap jabatan
     * is_core: 1 = Kompetensi Inti (Core), 0 = Kompetensi Pendukung (Supporting)
     */
    public function run(): void
    {
        // Mapping jabatan => [kompetensi inti, kompetensi pendukung]
        $mappings = [
            // Kepemimpinan & Struktural
            'Kepala Dinas Komunikasi dan Informatika' => [
                'core' => ['Kepemimpinan', 'Strategic Planning', 'Policy Development', 'Sistem Pemerintahan Berbasis Elektronik (SPBE)', 'Budgeting & Financial Planning'],
                'supporting' => ['Komunikasi Efektif', 'Public Speaking', 'Decision Making', 'Change Management', 'Innovation & Creativity']
            ],
            'Sekretaris Dinas' => [
                'core' => ['Administrasi Perkantoran', 'Team Management', 'Office Automation', 'Document Management System'],
                'supporting' => ['Komunikasi Efektif', 'Time Management', 'Microsoft Office (Word, Excel, PowerPoint)', 'Pelayanan Publik']
            ],
            'Kepala Bidang Infrastruktur TIK' => [
                'core' => ['Network Security', 'Data Center Management', 'Cloud Infrastructure (AWS/Azure/GCP)', 'Strategic Planning'],
                'supporting' => ['Project Management', 'Vendor Management', 'Budgeting & Financial Planning', 'Team Management']
            ],
            'Kepala Bidang Aplikasi Informatika' => [
                'core' => ['API Development', 'Microservices Architecture', 'DevOps Implementation', 'Project Management'],
                'supporting' => ['Agile/Scrum Methodology', 'Team Management', 'Quality Assurance', 'Strategic Planning']
            ],
            'Kepala Bidang Layanan E-Government' => [
                'core' => ['E-Government Architecture', 'Digital Government Services', 'Sistem Pemerintahan Berbasis Elektronik (SPBE)', 'Interoperability Standards'],
                'supporting' => ['Project Management', 'Pelayanan Publik', 'Customer Service Excellence', 'Change Management']
            ],
            'Kepala Bidang Keamanan Informasi' => [
                'core' => ['Information Security Management', 'ISO 27001 Implementation', 'Keamanan Siber', 'Security Audit'],
                'supporting' => ['Risk Management', 'Standar Keamanan Informasi Pemerintah', 'Team Management', 'Policy Development']
            ],

            // Network & Infrastructure
            'Network Administrator' => [
                'core' => ['Administrasi Jaringan Komputer', 'Konfigurasi Router dan Switch', 'Network Security', 'Troubleshooting Jaringan'],
                'supporting' => ['VPN Configuration', 'Wireless Network Management', 'Monitoring & Logging', 'Documentation']
            ],
            'System Administrator' => [
                'core' => ['Administrasi Server Linux', 'Administrasi Server Windows', 'Virtualization (VMware/Hyper-V)', 'Monitoring & Logging'],
                'supporting' => ['Automation Scripting', 'Disaster Recovery Planning', 'Cloud Infrastructure (AWS/Azure/GCP)', 'Documentation']
            ],
            'Database Administrator' => [
                'core' => ['MySQL Administration', 'PostgreSQL Administration', 'Database Performance Tuning', 'Data Backup & Recovery'],
                'supporting' => ['Database Design', 'SQL Server Administration', 'Security Audit', 'Documentation']
            ],
            'Server Administrator' => [
                'core' => ['Administrasi Server Linux', 'Administrasi Server Windows', 'Virtualization (VMware/Hyper-V)', 'Data Center Management'],
                'supporting' => ['Disaster Recovery Planning', 'Monitoring & Logging', 'Security Audit', 'Troubleshooting Jaringan']
            ],

            // Development
            'Programmer' => [
                'core' => ['Pemrograman PHP', 'Framework Laravel', 'MySQL Administration', 'Version Control (Git)'],
                'supporting' => ['Pemrograman JavaScript', 'API Development', 'RESTful Web Services', 'Software Testing']
            ],
            'Web Developer' => [
                'core' => ['Pemrograman PHP', 'Pemrograman JavaScript', 'Framework Laravel', 'Framework React.js'],
                'supporting' => ['Framework Vue.js', 'RESTful Web Services', 'Version Control (Git)', 'UI/UX Design']
            ],
            'Mobile Developer' => [
                'core' => ['Mobile Development Android', 'Flutter Development', 'API Development', 'Version Control (Git)'],
                'supporting' => ['React Native Development', 'Mobile Development iOS', 'RESTful Web Services', 'UI/UX Design']
            ],
            'Full Stack Developer' => [
                'core' => ['Pemrograman PHP', 'Framework Laravel', 'Pemrograman JavaScript', 'Framework React.js', 'MySQL Administration'],
                'supporting' => ['API Development', 'RESTful Web Services', 'DevOps Implementation', 'Version Control (Git)']
            ],

            // Security
            'Information Security Officer' => [
                'core' => ['Information Security Management', 'ISO 27001 Implementation', 'Keamanan Siber', 'Security Audit'],
                'supporting' => ['Risk Management', 'Incident Response', 'Policy Development', 'Standar Keamanan Informasi Pemerintah']
            ],
            'Cyber Security Analyst' => [
                'core' => ['Keamanan Siber', 'Penetration Testing', 'Cyber Threat Analysis', 'Incident Response'],
                'supporting' => ['Digital Forensics', 'Network Security', 'Security Audit', 'Monitoring & Logging']
            ],

            // Data & Analytics
            'Data Analyst' => [
                'core' => ['Data Analytics', 'Business Intelligence', 'Data Visualization', 'Statistical Analysis'],
                'supporting' => ['Power BI', 'Tableau', 'Microsoft Office (Word, Excel, PowerPoint)', 'SQL Server Administration']
            ],
            'Data Scientist' => [
                'core' => ['Data Analytics', 'Machine Learning', 'Statistical Analysis', 'Predictive Analytics'],
                'supporting' => ['Pemrograman Python', 'Big Data Management', 'Data Visualization', 'Business Intelligence']
            ],

            // DevOps
            'DevOps Engineer' => [
                'core' => ['DevOps Implementation', 'CI/CD Pipeline', 'Docker Containerization', 'Kubernetes Orchestration'],
                'supporting' => ['Infrastructure as Code', 'Automation Scripting', 'Cloud Infrastructure (AWS/Azure/GCP)', 'Monitoring & Logging']
            ],

            // Design
            'UI/UX Designer' => [
                'core' => ['UI/UX Design', 'Figma Design', 'Prototyping', 'User Research'],
                'supporting' => ['Adobe XD', 'Adobe Photoshop', 'Adobe Illustrator', 'Graphic Design']
            ],
            'Graphic Designer' => [
                'core' => ['Graphic Design', 'Adobe Photoshop', 'Adobe Illustrator', 'UI/UX Design'],
                'supporting' => ['Figma Design', 'Video Editing', 'Motion Graphics', 'Content Writing']
            ],

            // Project Management
            'Project Manager IT' => [
                'core' => ['Project Management', 'Agile/Scrum Methodology', 'Risk Management', 'Vendor Management'],
                'supporting' => ['Budgeting & Financial Planning', 'Team Management', 'Change Management', 'Microsoft Project']
            ],
            'Scrum Master' => [
                'core' => ['Agile/Scrum Methodology', 'Project Management', 'Team Management', 'Change Management'],
                'supporting' => ['Conflict Resolution', 'Komunikasi Efektif', 'Problem Solving', 'Documentation']
            ],

            // Quality
            'Quality Assurance Engineer' => [
                'core' => ['Quality Assurance', 'Software Testing', 'Version Control (Git)', 'Documentation'],
                'supporting' => ['Automation Scripting', 'API Development', 'Agile/Scrum Methodology', 'Critical Thinking']
            ],

            // Smart City & E-Gov
            'Smart City Coordinator' => [
                'core' => ['Smart City Implementation', 'IoT for Smart City', 'E-Government Architecture', 'Sistem Pemerintahan Berbasis Elektronik (SPBE)'],
                'supporting' => ['Project Management', 'GIS (Geographic Information System)', 'Open Data Management', 'Command Center Operations']
            ],
            'Digital Transformation Specialist' => [
                'core' => ['Sistem Pemerintahan Berbasis Elektronik (SPBE)', 'Digital Government Services', 'E-Government Architecture', 'Change Management'],
                'supporting' => ['Innovation & Creativity', 'Strategic Planning', 'Project Management', 'Policy Development']
            ],

            // IT Support & Operations
            'IT Support Specialist' => [
                'core' => ['Help Desk Management', 'Troubleshooting Jaringan', 'Customer Service Excellence', 'IT Asset Management'],
                'supporting' => ['Administrasi Server Windows', 'Microsoft Office (Word, Excel, PowerPoint)', 'Documentation', 'Komunikasi Efektif']
            ],
            'Help Desk Officer' => [
                'core' => ['Help Desk Management', 'Customer Service Excellence', 'Troubleshooting Jaringan', 'Documentation'],
                'supporting' => ['Microsoft Office (Word, Excel, PowerPoint)', 'Komunikasi Efektif', 'Problem Solving', 'Time Management']
            ],

            // Administrasi
            'Staf Administrasi Umum' => [
                'core' => ['Administrasi Perkantoran', 'Microsoft Office (Word, Excel, PowerPoint)', 'Document Management System', 'Pelayanan Publik'],
                'supporting' => ['Komunikasi Efektif', 'Time Management', 'Office Automation', 'Pengelolaan Arsip Digital']
            ],
            'Arsiparis' => [
                'core' => ['Pengelolaan Arsip Digital', 'Document Management System', 'Office Automation', 'Administrasi Perkantoran'],
                'supporting' => ['Microsoft Office (Word, Excel, PowerPoint)', 'Time Management', 'Knowledge Management', 'Detail Oriented']
            ],

            // Digital Marketing & Content
            'Digital Marketing Officer' => [
                'core' => ['Digital Marketing', 'Social Media Management', 'SEO/SEM', 'Digital Campaign'],
                'supporting' => ['Content Writing', 'Data Analytics', 'Copywriting', 'Graphic Design']
            ],
            'Social Media Officer' => [
                'core' => ['Social Media Management', 'Content Writing', 'Digital Marketing', 'Copywriting'],
                'supporting' => ['Graphic Design', 'Video Editing', 'SEO/SEM', 'Data Analytics']
            ],
            'Content Manager' => [
                'core' => ['Content Management System', 'Content Writing', 'Social Media Management', 'Digital Marketing'],
                'supporting' => ['SEO/SEM', 'Copywriting', 'Graphic Design', 'Communication Skills']
            ],

            // Training & Documentation
            'IT Trainer' => [
                'core' => ['Training Development', 'User Training', 'Presentation Skills', 'Knowledge Management'],
                'supporting' => ['Public Speaking', 'Technical Writing', 'Komunikasi Efektif', 'Microsoft Office (Word, Excel, PowerPoint)']
            ],
            'Technical Writer' => [
                'core' => ['Technical Writing', 'Documentation', 'Knowledge Management', 'Content Writing'],
                'supporting' => ['Microsoft Office (Word, Excel, PowerPoint)', 'Microsoft Visio', 'Bahasa Inggris', 'Critical Thinking']
            ],
            'Documentation Specialist' => [
                'core' => ['Documentation', 'Technical Writing', 'Knowledge Management', 'Document Management System'],
                'supporting' => ['Microsoft Office (Word, Excel, PowerPoint)', 'Microsoft Visio', 'Content Writing', 'Detail Oriented']
            ],

            // Section Heads (Kepala Seksi)
            'Kepala Seksi Infrastruktur Jaringan' => [
                'core' => ['Administrasi Jaringan Komputer', 'Network Security', 'Team Management', 'Strategic Planning'],
                'supporting' => ['Konfigurasi Router dan Switch', 'Project Management', 'Vendor Management', 'Troubleshooting Jaringan']
            ],
            'Kepala Seksi Data Center' => [
                'core' => ['Data Center Management', 'Virtualization (VMware/Hyper-V)', 'Team Management', 'Disaster Recovery Planning'],
                'supporting' => ['Administrasi Server Linux', 'Administrasi Server Windows', 'Monitoring & Logging', 'Strategic Planning']
            ],
            'Kepala Seksi Pengembangan Aplikasi' => [
                'core' => ['API Development', 'Framework Laravel', 'Team Management', 'Project Management'],
                'supporting' => ['Pemrograman PHP', 'Version Control (Git)', 'Agile/Scrum Methodology', 'Quality Assurance']
            ],
            'Kepala Seksi Integrasi Sistem' => [
                'core' => ['Microservices Architecture', 'API Development', 'Team Management', 'Interoperability Standards'],
                'supporting' => ['RESTful Web Services', 'E-Government Architecture', 'Project Management', 'System Integration']
            ],

            // Sub Bagian Heads (Kasubag)
            'Kasubag Umum dan Kepegawaian' => [
                'core' => ['Administrasi Perkantoran', 'Team Management', 'Kepegawaian', 'Policy Development'],
                'supporting' => ['Microsoft Office (Word, Excel, PowerPoint)', 'Document Management System', 'Komunikasi Efektif', 'Performance Management']
            ],
            'Kasubag Keuangan' => [
                'core' => ['Budgeting & Financial Planning', 'Administrasi Perkantoran', 'Financial Management', 'Team Management'],
                'supporting' => ['Microsoft Office (Word, Excel, PowerPoint)', 'e-Procurement', 'LKPP Regulations', 'Accounting']
            ],
            'Kasubag Perencanaan dan Pelaporan' => [
                'core' => ['Strategic Planning', 'Data Analytics', 'Report Writing', 'Project Management'],
                'supporting' => ['Microsoft Office (Word, Excel, PowerPoint)', 'Business Intelligence', 'Performance Management', 'Documentation']
            ],

            // Administrative Staff
            'Staf Administrasi Keuangan' => [
                'core' => ['Administrasi Perkantoran', 'Financial Administration', 'Microsoft Office (Word, Excel, PowerPoint)', 'e-Procurement'],
                'supporting' => ['Budgeting & Financial Planning', 'LKPP Regulations', 'Document Management System', 'Detail Oriented']
            ],
            'Staf Kepegawaian' => [
                'core' => ['Administrasi Perkantoran', 'HR Administration', 'Microsoft Office (Word, Excel, PowerPoint)', 'Document Management System'],
                'supporting' => ['Komunikasi Efektif', 'Performance Management', 'Time Management', 'Customer Service Excellence']
            ],
            'Operator Data Entry' => [
                'core' => ['Microsoft Office (Word, Excel, PowerPoint)', 'Data Entry', 'Detail Oriented', 'Office Automation'],
                'supporting' => ['Document Management System', 'Time Management', 'Quality Control', 'Database Operations']
            ],

            // Network & Infrastructure Engineers
            'Network Engineer' => [
                'core' => ['Administrasi Jaringan Komputer', 'Konfigurasi Router dan Switch', 'Network Security', 'Troubleshooting Jaringan'],
                'supporting' => ['VPN Configuration', 'Wireless Network Management', 'Monitoring & Logging', 'Network Design']
            ],
            'Data Center Operator' => [
                'core' => ['Data Center Management', 'Administrasi Server Linux', 'Administrasi Server Windows', 'Monitoring & Logging'],
                'supporting' => ['Virtualization (VMware/Hyper-V)', 'Disaster Recovery Planning', 'IT Asset Management', 'Documentation']
            ],
            'Teknisi Jaringan' => [
                'core' => ['Troubleshooting Jaringan', 'Konfigurasi Router dan Switch', 'Network Maintenance', 'Hardware Installation'],
                'supporting' => ['Administrasi Jaringan Komputer', 'Wireless Network Management', 'Documentation', 'Customer Service Excellence']
            ],

            // Development Specialists
            'Backend Developer' => [
                'core' => ['Pemrograman PHP', 'Framework Laravel', 'MySQL Administration', 'API Development'],
                'supporting' => ['RESTful Web Services', 'Version Control (Git)', 'Database Design', 'Microservices Architecture']
            ],
            'Frontend Developer' => [
                'core' => ['Pemrograman JavaScript', 'Framework React.js', 'Framework Vue.js', 'UI/UX Design'],
                'supporting' => ['HTML/CSS', 'RESTful Web Services', 'Version Control (Git)', 'Responsive Design']
            ],
            'Software Engineer' => [
                'core' => ['Pemrograman PHP', 'Framework Laravel', 'Version Control (Git)', 'Software Testing'],
                'supporting' => ['API Development', 'Database Design', 'Agile/Scrum Methodology', 'DevOps Implementation']
            ],
            'System Analyst' => [
                'core' => ['System Analysis', 'Business Requirements Analysis', 'Documentation', 'Project Management'],
                'supporting' => ['UML Modeling', 'Database Design', 'Process Improvement', 'Komunikasi Efektif']
            ],
            'Business Analyst' => [
                'core' => ['Business Requirements Analysis', 'Process Analysis', 'Documentation', 'Data Analytics'],
                'supporting' => ['Microsoft Office (Word, Excel, PowerPoint)', 'Business Intelligence', 'Project Management', 'Communication Skills']
            ],

            // Security Specialists
            'Security Administrator' => [
                'core' => ['Information Security Management', 'Network Security', 'Security Audit', 'Access Control Management'],
                'supporting' => ['Keamanan Siber', 'Incident Response', 'Policy Development', 'Monitoring & Logging']
            ],
            'IT Auditor' => [
                'core' => ['IT Audit', 'Compliance Assessment', 'Risk Management', 'Security Audit'],
                'supporting' => ['ISO 27001 Implementation', 'COBIT Framework', 'Documentation', 'Report Writing']
            ],

            // Data & Analytics Specialists
            'Business Intelligence Analyst' => [
                'core' => ['Business Intelligence', 'Data Analytics', 'Data Visualization', 'Power BI'],
                'supporting' => ['Tableau', 'Statistical Analysis', 'Microsoft Office (Word, Excel, PowerPoint)', 'Report Writing']
            ],
            'Database Developer' => [
                'core' => ['Database Design', 'MySQL Administration', 'Database Performance Tuning', 'SQL Programming'],
                'supporting' => ['PostgreSQL Administration', 'Data Backup & Recovery', 'ETL Process', 'Data Modeling']
            ],

            // Product & Quality Management
            'Product Manager' => [
                'core' => ['Product Management', 'Strategic Planning', 'Project Management', 'Market Research'],
                'supporting' => ['Agile/Scrum Methodology', 'User Research', 'Data Analytics', 'Communication Skills']
            ],
            'Quality Control Tester' => [
                'core' => ['Software Testing', 'Quality Control', 'Test Documentation', 'Bug Tracking'],
                'supporting' => ['Quality Assurance', 'Automation Testing', 'Agile/Scrum Methodology', 'Critical Thinking']
            ],

            // Multimedia & Content
            'Videographer' => [
                'core' => ['Video Production', 'Video Editing', 'Motion Graphics', 'Creative Direction'],
                'supporting' => ['Adobe Photoshop', 'Adobe Illustrator', 'Content Writing', 'Social Media Management']
            ],
            'Multimedia Specialist' => [
                'core' => ['Graphic Design', 'Video Editing', 'Adobe Photoshop', 'Adobe Illustrator'],
                'supporting' => ['Motion Graphics', 'UI/UX Design', 'Content Writing', 'Digital Marketing']
            ],

            // IT Operations & Management
            'IT Operations Manager' => [
                'core' => ['IT Operations Management', 'Team Management', 'Strategic Planning', 'IT Asset Management'],
                'supporting' => ['Project Management', 'Vendor Management', 'Budgeting & Financial Planning', 'Performance Management']
            ],
            'IT Asset Manager' => [
                'core' => ['IT Asset Management', 'IT Inventory Management', 'Asset Lifecycle Management', 'Documentation'],
                'supporting' => ['IT Procurement', 'Vendor Management', 'Microsoft Office (Word, Excel, PowerPoint)', 'Cost Management']
            ],
            'IT Procurement Officer' => [
                'core' => ['IT Procurement', 'Vendor Management', 'e-Procurement', 'LKPP Regulations'],
                'supporting' => ['Contract Management', 'Budgeting & Financial Planning', 'Negotiation', 'Risk Management']
            ],
            'Vendor Management Officer' => [
                'core' => ['Vendor Management', 'Contract Management', 'Performance Management', 'Relationship Management'],
                'supporting' => ['IT Procurement', 'Negotiation', 'Risk Management', 'Communication Skills']
            ],

            // Innovation & Smart City
            'IoT Specialist' => [
                'core' => ['IoT for Smart City', 'IoT Architecture', 'Sensor Technology', 'Data Analytics'],
                'supporting' => ['Smart City Implementation', 'Network Security', 'Cloud Infrastructure (AWS/Azure/GCP)', 'Machine Learning']
            ],
            'Innovation Officer' => [
                'core' => ['Innovation Management', 'Innovation & Creativity', 'Strategic Planning', 'Change Management'],
                'supporting' => ['Digital Transformation', 'Project Management', 'Research & Development', 'Technology Adoption']
            ],
        ];

        foreach ($mappings as $jabatanNama => $kompetensiList) {
            $jabatan = Jabatan::where('nama', $jabatanNama)->first();

            if (!$jabatan) {
                continue;
            }

            // Attach core competencies
            foreach ($kompetensiList['core'] as $kompetensiNama) {
                $kompetensi = Kompetensi::where('nama', $kompetensiNama)->first();
                if ($kompetensi) {
                    DB::table('jabatan_kompetensi')->insert([
                        'jabatan_id' => $jabatan->id,
                        'kompetensi_id' => $kompetensi->id,
                        'is_core' => 1,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }

            // Attach supporting competencies
            foreach ($kompetensiList['supporting'] as $kompetensiNama) {
                $kompetensi = Kompetensi::where('nama', $kompetensiNama)->first();
                if ($kompetensi) {
                    DB::table('jabatan_kompetensi')->insert([
                        'jabatan_id' => $jabatan->id,
                        'kompetensi_id' => $kompetensi->id,
                        'is_core' => 0,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }
    }
}
