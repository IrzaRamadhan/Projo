// Bootstrap JS (axios setup) sudah di-load via Laravel Mix, tidak perlu require/import di browser

// Token validation helpers
window.TokenManager = {
    /**
     * Check if token is still valid
     */
    async checkToken() {
        try {
            const response = await fetch('/check-token', {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                },
                credentials: 'same-origin'
            });

            const result = await response.json();
            return result;
        } catch (error) {
            console.error('Token check failed:', error);
            return {
                valid: false,
                message: 'Network error or server unavailable',
                error: error.message
            };
        }
    },

    /**
     * Auto check token every specified interval
     */
    startAutoCheck(intervalMinutes = 5) {
        const interval = intervalMinutes * 60 * 1000; // Convert to milliseconds
        
        setInterval(async () => {
            const result = await this.checkToken();
            
            if (!result.valid && !result.session_valid) {
                console.log('Token and session expired, redirecting to login...');
                
                // Show notification (if you have notification system)
                if (window.showNotification) {
                    window.showNotification('Session expired. Please login again.', 'warning');
                }
                
                // Redirect to login after a short delay
                setTimeout(() => {
                    window.location.href = '/login';
                }, 2000);
            } else if (!result.valid && result.session_valid) {
                console.log('JWT token expired but session is still valid');
                // You might want to refresh the JWT token here
            }
        }, interval);
    },

    /**
     * Manual token validation with callback
     */
    async validateTokenWithCallback(onValid, onInvalid, onError) {
        try {
            const result = await this.checkToken();
            
            if (result.valid) {
                if (typeof onValid === 'function') {
                    onValid(result);
                }
            } else {
                if (typeof onInvalid === 'function') {
                    onInvalid(result);
                }
            }
            
            return result;
        } catch (error) {
            if (typeof onError === 'function') {
                onError(error);
            }
            throw error;
        }
    }
};

// Auto-start token checking when page loads (check every 5 minutes)
document.addEventListener('DOMContentLoaded', function() {
    // Only start auto-check if we're not on login page
    if (!window.location.pathname.includes('/login')) {
        TokenManager.startAutoCheck(5);
    }
});
