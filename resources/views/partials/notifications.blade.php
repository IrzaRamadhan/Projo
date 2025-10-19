<!-- Notifications Dropdown -->
<div class="dropdown pe-dropdown-mega d-none d-md-block">
    <button class="btn header-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false">
        <i class="bi bi-bell"></i>
        @if(isset($notifications) && count($notifications) > 0)
            <span class="position-absolute translate-middle badge rounded-pill bg-danger" style="font-size: 0.65rem; top: 8px; right: 8px;">
                {{ count($notifications) }}
            </span>
        @endif
    </button>
    <div class="dropdown-menu dropdown-mega-md header-dropdown-menu pe-noti-dropdown-menu p-0">
        <div class="p-3 border-bottom">
            <h6 class="d-flex align-items-center mb-0">
                Notifikasi 
                @if(isset($notifications) && count($notifications) > 0)
                    <span class="badge bg-success rounded-circle align-middle ms-1">{{ count($notifications) }}</span>
                @else
                    <span class="badge bg-secondary rounded-circle align-middle ms-1">0</span>
                @endif
            </h6>
        </div>
        <div class="p-3" style="max-height: 400px; overflow-y: auto;">
            @if(isset($notifications) && count($notifications) > 0)
                @foreach($notifications as $notification)
                    <div class="noti-item">
                        @if($notification['avatar'])
                            <img src="{{ asset($notification['avatar']) }}" alt="Avatar" class="avatar-md">
                        @else
                            <div class="avatar-md d-flex align-items-center justify-content-center {{ $notification['icon_bg'] }} {{ $notification['icon_color'] }} fs-16">
                                <i class="{{ $notification['icon'] }}"></i>
                            </div>
                        @endif
                        <div>
                            <a href="{{ $notification['link'] ?? 'javascript:void(0)' }}" class="stretched-link">
                                <h6 class="mb-1">{{ $notification['title'] }}</h6>
                            </a>
                            <p class="text-muted mb-2">{{ $notification['time'] }}</p>
                            @if($notification['description'])
                                <div class="p-2 bg-body-tertiary bg-opacity-50 rounded">
                                    <h6 class="mb-0 lh-base">{{ $notification['description'] }}</h6>
                                </div>
                            @endif
                        </div>
                        <a href="javascript:void(0)" class="position-absolute top-10 end-0 fs-18 z-1 link link-danger" onclick="dismissNotification({{ $notification['id'] }})">
                            <i class="bi bi-x"></i>
                        </a>
                    </div>
                @endforeach
            @else
                <div class="text-center py-4">
                    <i class="bi bi-bell-slash fs-1 text-muted mb-3 d-block"></i>
                    <p class="text-muted mb-0">Tidak ada notifikasi</p>
                </div>
            @endif
        </div>
        @if(isset($notifications) && count($notifications) > 0)
            <div class="p-3 border-top text-center">
                <a href="javascript:void(0)" class="text-primary" onclick="markAllAsRead()">Tandai Semua Dibaca</a>
            </div>
        @endif
    </div>
</div>

<script>
function dismissNotification(notificationId) {
    // AJAX call to dismiss notification
    fetch(`/api/notifications/${notificationId}/dismiss`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        }
    }).then(response => {
        if (response.ok) {
            location.reload();
        }
    });
}

function markAllAsRead() {
    // AJAX call to mark all as read
    fetch('/api/notifications/mark-all-read', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        }
    }).then(response => {
        if (response.ok) {
            location.reload();
        }
    });
}
</script>
