<!DOCTYPE html>
<html lang="en">

<meta charset="utf-8" />
<title>@yield('title', ' | Arise Digital App')</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
<meta content="Admin & Dashboards Template" name="description" />
<meta content="Pixeleyez" name="author" />

<!-- layout setup -->
<script type="module" src="assets/js/layout-setup.js"></script>

<!-- App favicon -->
<link rel="shortcut icon" href="assets/images/k_favicon_32x.png">

@yield('css')
@include('partials.head-css')

<body>

    @include('partials.header')
    @include('partials.sidebar')
    @include('partials.horizontal')

    <main class="app-wrapper">
        <div class="container-fluid">

            @include('partials.page-title')

            @yield('content')
            @include('partials.switcher')
            @include('partials.scroll-to-top')
            @include('partials.footer')

            @include('partials.vendor-scripts')
            
            <script>
            // Global authentication and user info functionality
            document.addEventListener('DOMContentLoaded', function() {
                // Load user information from localStorage
                const userStr = localStorage.getItem('user');
                if (userStr) {
                    try {
                        const user = JSON.parse(userStr);
                        
                        // Update header user info
                        const headerUserName = document.getElementById('headerUserName');
                        const headerUserRole = document.getElementById('headerUserRole');
                        const dropdownUserName = document.getElementById('dropdownUserName');
                        const dropdownUserEmail = document.getElementById('dropdownUserEmail');
                        
                        if (headerUserName) headerUserName.textContent = user.name || 'User';
                        if (headerUserRole) headerUserRole.textContent = user.role || 'User';
                        if (dropdownUserName) dropdownUserName.textContent = user.name || 'User';
                        if (dropdownUserEmail) dropdownUserEmail.textContent = user.email || 'user@example.com';
                    } catch (error) {
                        console.error('Error parsing user data:', error);
                    }
                }
                
                // Logout functionality
                const logoutBtn = document.getElementById('logoutBtn');
                if (logoutBtn) {
                    logoutBtn.addEventListener('click', function(e) {
                        e.preventDefault();
                        
                        const token = localStorage.getItem('auth_token');
                        
                        if (token) {
                            // Call API logout endpoint
                            fetch('/api/logout', {
                                method: 'POST',
                                headers: {
                                    'Authorization': `Bearer ${token}`,
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                }
                            })
                            .then(() => {
                                // Clear local storage regardless of API response
                                localStorage.removeItem('auth_token');
                                localStorage.removeItem('token_type');
                                localStorage.removeItem('user');
                                
                                // Redirect to login
                                window.location.href = '/login';
                            })
                            .catch(error => {
                                console.error('Logout error:', error);
                                // Clear local storage anyway and redirect
                                localStorage.removeItem('auth_token');
                                localStorage.removeItem('token_type');
                                localStorage.removeItem('user');
                                
                                window.location.href = '/login';
                            });
                        } else {
                            // No token, just redirect to login
                            window.location.href = '/login';
                        }
                    });
                }
            });
            </script>

            @yield('js')

</body>

</html>
