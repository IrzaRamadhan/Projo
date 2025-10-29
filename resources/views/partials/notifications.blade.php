@php
    use Illuminate\Support\Facades\Auth;
    
    $user = Auth::user();
    $notifications = [];
    $notificationCount = 0;
    
    if ($user) {
        $rawNotifications = $user->unreadNotifications()->orderBy('created_at', 'desc')->limit(10)->get();
        $notificationCount = $rawNotifications->count();
        
        // Helper function untuk icon config
        $getIconConfig = function($notificationType) {
            $iconMap = [
                'App\Notifications\AssetVerificationRequested' => [
                    'icon' => 'bi-clipboard-check',
                    'bg' => 'bg-primary',
                    'color' => 'text-white'
                ],
                'App\Notifications\AssetVerificationResult' => [
                    'icon' => 'bi-check2-circle',
                    'bg' => 'bg-success',
                    'color' => 'text-white'
                ],
                'App\Notifications\PenghentianAssetDiajukanNotification' => [
                    'icon' => 'bi-pause-circle',
                    'bg' => 'bg-warning',
                    'color' => 'text-white'
                ],
                'App\Notifications\PenghentianAssetDiverifikasiNotification' => [
                    'icon' => 'bi-check-circle',
                    'bg' => 'bg-success',
                    'color' => 'text-white'
                ],
                'App\Notifications\PembuanganAssetDiajukanNotification' => [
                    'icon' => 'bi-trash',
                    'bg' => 'bg-danger',
                    'color' => 'text-white'
                ],
                'App\Notifications\PembuanganAssetDiverifikasiNotification' => [
                    'icon' => 'bi-check-circle',
                    'bg' => 'bg-info',
                    'color' => 'text-white'
                ]
            ];
            
            return $iconMap[$notificationType] ?? [
                'icon' => 'bi-bell',
                'bg' => 'bg-secondary',
                'color' => 'text-white'
            ];
        };
        
        // Helper function untuk format time
        $formatTime = function($datetime) {
            $now = now();
            $diff = $now->diffInSeconds($datetime);
            
            if ($diff < 60) return 'Baru saja';
            if ($diff < 3600) return floor($diff / 60) . ' menit lalu';
            if ($diff < 86400) return floor($diff / 3600) . ' jam lalu';
            if ($diff < 604800) return floor($diff / 86400) . ' hari lalu';
            
            return $datetime->format('d M Y');
        };
        
        foreach ($rawNotifications as $notification) {
            $data = $notification->data;
            $iconConfig = $getIconConfig($notification->type);
            
            $notifications[] = [
                'id' => $notification->id,
                'title' => $data['title'] ?? 'Notifikasi',
                'description' => $data['message'] ?? null,
                'link' => $data['link'] ?? '#',
                'time' => $formatTime($notification->created_at),
                'icon' => $iconConfig['icon'],
                'icon_bg' => $iconConfig['bg'],
                'icon_color' => $iconConfig['color']
            ];
        }
    }
@endphp

<!-- Notifications Dropdown -->
<div class="dropdown pe-dropdown-mega d-none d-md-block">
    <button class="btn header-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false" id="notificationBtn">
        <i class="bi bi-bell"></i>
        @if($notificationCount > 0)
        <span class="position-absolute translate-middle badge rounded-pill bg-danger" style="font-size: 0.65rem; top: 8px; right: 8px;" id="notificationBadge">
            {{ $notificationCount }}
        </span>
        @endif
    </button>
    <div class="dropdown-menu dropdown-mega-md header-dropdown-menu pe-noti-dropdown-menu p-0" id="notificationDropdown">
        <div class="p-3 border-bottom">
            <h6 class="d-flex align-items-center mb-0">
                Notifikasi 
                @if($notificationCount > 0)
                <span class="badge bg-success rounded-circle align-middle ms-1" id="notificationCount">{{ $notificationCount }}</span>
                @else
                <span class="badge bg-success rounded-circle align-middle ms-1" id="notificationCount">0</span>
                @endif
            </h6>
        </div>
        <div class="p-3" style="max-height: 400px; overflow-y: auto;" id="notificationList">
            @if(count($notifications) > 0)
                @foreach($notifications as $notification)
                <div class="noti-item">
                    <form action="{{ route('notifications.read', $notification['id']) }}" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn btn-link p-0 text-decoration-none w-100 text-start" style="background: none; border: none;">
                            <div class="d-flex align-items-start">
                                <div class="avatar-md d-flex align-items-center justify-content-center {{ $notification['icon_bg'] }} {{ $notification['icon_color'] }} fs-16 me-3">
                                    <i class="{{ $notification['icon'] }}"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-1 text-dark">{{ $notification['title'] }}</h6>
                                    <p class="text-muted mb-2 small">{{ $notification['time'] }}</p>
                                    @if(isset($notification['description']) && $notification['description'])
                                    <div class="p-2 bg-body-tertiary bg-opacity-50 rounded">
                                        <h6 class="mb-0 lh-base small">{{ $notification['description'] }}</h6>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </button>
                    </form>
                </div>
                @endforeach
            @else
            <div class="text-center py-4">
                <i class="bi bi-bell-slash fs-1 text-muted mb-3 d-block"></i>
                <p class="text-muted mb-0">Tidak ada notifikasi</p>
            </div>
            @endif
        </div>
        @if(count($notifications) > 0)
        <div class="p-3 border-top text-center" id="notificationFooter">
            <form action="{{ route('notifications.mark-all-read') }}" method="POST" style="display: inline;">
                @csrf
                <button type="submit" class="btn btn-link text-primary p-0">Tandai Semua Dibaca</button>
            </form>
        </div>
        @endif
    </div>
</div>
