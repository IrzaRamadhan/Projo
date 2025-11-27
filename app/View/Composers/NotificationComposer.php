<?php

namespace App\View\Composers;

use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class NotificationComposer
{
    /**
     * Bind data to the view.
     *
     * @param  View  $view
     * @return void
     */
    public function compose(View $view)
    {
        if (Auth::check()) {
            $user = Auth::user();
            $role = $user->role->nama;
            
            $notifications = $this->getNotificationsByRole($role);
            
            $view->with('notifications', $notifications);
        } else {
            $view->with('notifications', []);
        }
    }

    /**
     * Generate notifications based on role
     */
    private function getNotificationsByRole($role)
    {
        $notifications = [];
        
        switch ($role) {
            case 'diskominfo':
                $notifications = [
                    [
                        'id' => 1,
                        'title' => 'Laporan Aset Bulanan Tersedia',
                        'description' => 'Laporan aset untuk bulan Oktober 2025 telah selesai dibuat dan siap untuk ditinjau.',
                        'time' => 'Hari ini, 09:30',
                        'icon' => 'bi bi-file-earmark-text',
                        'icon_bg' => 'bg-primary-subtle',
                        'icon_color' => 'text-primary',
                        'avatar' => null,
                        'link' => '/dashboard',
                        'type' => 'report'
                    ],
                    [
                        'id' => 2,
                        'title' => 'Verifikasi Aset Menunggu Persetujuan',
                        'description' => '15 aset baru memerlukan verifikasi dari tim Diskominfo.',
                        'time' => 'Kemarin, 14:20',
                        'icon' => 'bi bi-clipboard-check',
                        'icon_bg' => 'bg-warning-subtle',
                        'icon_color' => 'text-warning',
                        'avatar' => null,
                        'link' => '/assets/verify',
                        'type' => 'verification'
                    ],
                    [
                        'id' => 3,
                        'title' => 'Update Sistem',
                        'description' => 'Sistem akan menjalani pemeliharaan pada 25 Oktober 2025 pukul 22:00.',
                        'time' => '2 hari lalu',
                        'icon' => 'bi bi-gear',
                        'icon_bg' => 'bg-info-subtle',
                        'icon_color' => 'text-info',
                        'avatar' => null,
                        'link' => '/settings',
                        'type' => 'system'
                    ],
                    [
                        'id' => 4,
                        'title' => 'Dashboard Analytics Diperbarui',
                        'description' => 'Data dashboard telah diperbarui dengan statistik terbaru dari semua OPD.',
                        'time' => '3 hari lalu',
                        'icon' => 'bi bi-graph-up',
                        'icon_bg' => 'bg-success-subtle',
                        'icon_color' => 'text-success',
                        'avatar' => null,
                        'link' => '/dashboard',
                        'type' => 'update'
                    ],
                ];
                break;
                
            case 'opd':
                $notifications = [
                    [
                        'id' => 5,
                        'title' => 'Pengingat: Input Data Aset',
                        'description' => 'Batas waktu input data aset baru adalah 31 Oktober 2025. Segera lengkapi data aset Anda.',
                        'time' => 'Hari ini, 10:15',
                        'icon' => 'bi bi-exclamation-triangle',
                        'icon_bg' => 'bg-danger-subtle',
                        'icon_color' => 'text-danger',
                        'avatar' => null,
                        'link' => '/assets/create',
                        'type' => 'reminder'
                    ],
                    [
                        'id' => 6,
                        'title' => 'Aset Disetujui',
                        'description' => '8 aset yang Anda ajukan telah diverifikasi dan disetujui oleh verificator.',
                        'time' => 'Kemarin, 16:45',
                        'icon' => 'bi bi-check-circle',
                        'icon_bg' => 'bg-success-subtle',
                        'icon_color' => 'text-success',
                        'avatar' => null,
                        'link' => '/assets',
                        'type' => 'approval'
                    ],
                    [
                        'id' => 7,
                        'title' => 'Revisi Diperlukan',
                        'description' => 'Data aset "Laptop Dell Latitude 5420" perlu diperbaiki. Silakan periksa catatan revisi.',
                        'time' => '2 hari lalu',
                        'icon' => 'bi bi-arrow-repeat',
                        'icon_bg' => 'bg-warning-subtle',
                        'icon_color' => 'text-warning',
                        'avatar' => null,
                        'link' => '/assets/edit',
                        'type' => 'revision'
                    ],
                    [
                        'id' => 8,
                        'title' => 'Pelatihan Sistem Manajemen Aset',
                        'description' => 'Pelatihan penggunaan sistem akan diadakan pada 28 Oktober 2025 pukul 09:00.',
                        'time' => '4 hari lalu',
                        'icon' => 'bi bi-book',
                        'icon_bg' => 'bg-info-subtle',
                        'icon_color' => 'text-info',
                        'avatar' => null,
                        'link' => '/training',
                        'type' => 'training'
                    ],
                ];
                break;
                
            case 'verificator':
                $notifications = [
                    [
                        'id' => 9,
                        'title' => 'Aset Baru Menunggu Verifikasi',
                        'description' => '12 aset baru dari berbagai OPD menunggu untuk diverifikasi.',
                        'time' => 'Hari ini, 08:00',
                        'icon' => 'bi bi-clipboard-check',
                        'icon_bg' => 'bg-warning-subtle',
                        'icon_color' => 'text-warning',
                        'avatar' => null,
                        'link' => '/verification/pending',
                        'type' => 'verification'
                    ],
                    [
                        'id' => 10,
                        'title' => 'Verifikasi Berhasil Diselesaikan',
                        'description' => 'Anda telah menyelesaikan verifikasi 25 aset minggu ini.',
                        'time' => 'Kemarin, 17:30',
                        'icon' => 'bi bi-check-all',
                        'icon_bg' => 'bg-success-subtle',
                        'icon_color' => 'text-success',
                        'avatar' => null,
                        'link' => '/verification/completed',
                        'type' => 'completion'
                    ],
                    [
                        'id' => 11,
                        'title' => 'Aset Perlu Ditinjau Ulang',
                        'description' => 'Auditor meminta peninjauan ulang untuk 3 aset yang telah Anda verifikasi.',
                        'time' => '2 hari lalu',
                        'icon' => 'bi bi-arrow-clockwise',
                        'icon_bg' => 'bg-danger-subtle',
                        'icon_color' => 'text-danger',
                        'avatar' => null,
                        'link' => '/verification/review',
                        'type' => 'review'
                    ],
                    [
                        'id' => 12,
                        'title' => 'Laporan Verifikasi Mingguan',
                        'description' => 'Laporan verifikasi untuk minggu ini telah dibuat. Total: 38 aset diverifikasi.',
                        'time' => '5 hari lalu',
                        'icon' => 'bi bi-file-earmark-bar-graph',
                        'icon_bg' => 'bg-info-subtle',
                        'icon_color' => 'text-info',
                        'avatar' => null,
                        'link' => '/reports/weekly',
                        'type' => 'report'
                    ],
                ];
                break;
                
            case 'auditor':
                $notifications = [
                    [
                        'id' => 13,
                        'title' => 'Audit Rutin Terjadwal',
                        'description' => 'Audit rutin untuk Q4 2025 akan dimulai pada 1 November 2025.',
                        'time' => 'Hari ini, 07:30',
                        'icon' => 'bi bi-calendar-check',
                        'icon_bg' => 'bg-primary-subtle',
                        'icon_color' => 'text-primary',
                        'avatar' => null,
                        'link' => '/audit/schedule',
                        'type' => 'schedule'
                    ],
                    [
                        'id' => 14,
                        'title' => 'Temuan Audit Teridentifikasi',
                        'description' => '5 ketidaksesuaian ditemukan dalam audit aset IT. Tindakan korektif diperlukan.',
                        'time' => 'Kemarin, 11:00',
                        'icon' => 'bi bi-exclamation-octagon',
                        'icon_bg' => 'bg-danger-subtle',
                        'icon_color' => 'text-danger',
                        'avatar' => null,
                        'link' => '/audit/findings',
                        'type' => 'finding'
                    ],
                    [
                        'id' => 15,
                        'title' => 'Laporan Audit Selesai',
                        'description' => 'Laporan audit aset untuk bulan September 2025 telah diselesaikan.',
                        'time' => '3 hari lalu',
                        'icon' => 'bi bi-file-earmark-check',
                        'icon_bg' => 'bg-success-subtle',
                        'icon_color' => 'text-success',
                        'avatar' => null,
                        'link' => '/audit/reports',
                        'type' => 'report'
                    ],
                    [
                        'id' => 16,
                        'title' => 'Tindak Lanjut Audit',
                        'description' => 'OPD telah menanggapi 8 dari 10 rekomendasi audit bulan lalu.',
                        'time' => '6 hari lalu',
                        'icon' => 'bi bi-arrow-repeat',
                        'icon_bg' => 'bg-warning-subtle',
                        'icon_color' => 'text-warning',
                        'avatar' => null,
                        'link' => '/audit/followup',
                        'type' => 'followup'
                    ],
                ];
                break;
                
            default:
                $notifications = [];
        }
        
        return $notifications;
    }
}
