<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function getNotifications()
    {
        $user = Auth::user();
        $dbNotifications = $user->unreadNotifications()->orderBy('created_at', 'desc')->limit(10)->get();
        $notifications = [];
        
        foreach ($dbNotifications as $notification) {
            $data = $notification->data;
            $iconConfig = $this->getIconConfig($notification->type);
            
            $notifications[] = [
                'id' => $notification->id,
                'title' => $data['title'] ?? 'Notifikasi Baru',
                'description' => $data['message'] ?? '',
                'time' => $this->formatTime($notification->created_at),
                'icon' => $iconConfig['icon'],
                'icon_bg' => $iconConfig['bg'],
                'icon_color' => $iconConfig['color'],
                'avatar' => null,
                'link' => $data['link'] ?? 'javascript:void(0)',
                'type' => $data['type'] ?? 'general',
                'read_at' => $notification->read_at,
            ];
        }
        
        return response()->json($notifications);
    }
    
    private function getIconConfig($notificationType)
    {
        $configs = [
            'App\Notifications\PenghentianAssetDiajukanNotification' => [
                'icon' => 'bi bi-exclamation-triangle',
                'bg' => 'bg-warning-subtle',
                'color' => 'text-warning',
            ],
            'App\Notifications\PenghentianAssetDiverifikasiNotification' => [
                'icon' => 'bi bi-check-circle',
                'bg' => 'bg-success-subtle',
                'color' => 'text-success',
            ],
            'App\Notifications\PembuanganAssetDiajukanNotification' => [
                'icon' => 'bi bi-trash',
                'bg' => 'bg-danger-subtle',
                'color' => 'text-danger',
            ],
            'App\Notifications\PembuanganAssetDiverifikasiNotification' => [
                'icon' => 'bi bi-check2-circle',
                'bg' => 'bg-success-subtle',
                'color' => 'text-success',
            ],
        ];
        
        return $configs[$notificationType] ?? [
            'icon' => 'bi bi-bell',
            'bg' => 'bg-primary-subtle',
            'color' => 'text-primary',
        ];
    }
    
    private function formatTime($datetime)
    {
        $now = now();
        $diff = $datetime->diffInMinutes($now);
        
        if ($diff < 1) return 'Baru saja';
        if ($diff < 60) return $diff . ' menit lalu';
        if ($diff < 1440) return floor($diff / 60) . ' jam lalu';
        if ($diff < 2880) return 'Kemarin';
        return floor($diff / 1440) . ' hari lalu';
    }
    
    public function markAsRead($id)
    {
        $user = Auth::user();
        $notification = $user->notifications()->find($id);
        
        if ($notification) {
            $notification->markAsRead();
            
            // Check if it's an AJAX request
            if (request()->ajax() || request()->wantsJson()) {
                return response()->json(['success' => true, 'message' => 'Notifikasi ditandai sebagai dibaca']);
            }
            
            // Get the link from notification data to redirect
            $link = $notification->data['link'] ?? url()->previous();
            return redirect($link);
        }
        
        if (request()->ajax() || request()->wantsJson()) {
            return response()->json(['success' => false, 'message' => 'Notifikasi tidak ditemukan'], 404);
        }
        
        return redirect()->back()->with('error', 'Notifikasi tidak ditemukan');
    }
    
    public function markAllAsRead()
    {
        $user = Auth::user();
        $user->unreadNotifications->markAsRead();
        
        // Check if it's an AJAX request
        if (request()->ajax() || request()->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Semua notifikasi ditandai sebagai dibaca']);
        }
        
        return redirect()->back()->with('success', 'Semua notifikasi ditandai sebagai dibaca');
    }
}
