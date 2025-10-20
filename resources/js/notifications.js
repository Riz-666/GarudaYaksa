// resources/js/notifications.js

class NotificationManager {
    constructor() {
        this.userId = document.querySelector('meta[name="user-id"]')?.content;
        this.csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

        if (!this.userId) {
            console.error('User ID tidak ditemukan');
            return;
        }

        this.init();
    }

    init() {
        this.loadUnreadNotifications();
        this.setupEventListeners();
        this.setupRealtimeListener();
    }

    // Load notifikasi yang belum dibaca
    async loadUnreadNotifications() {
        try {
            const response = await fetch('/notifications', {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            });

            const data = await response.json();

            if (data.success) {
                this.updateNotificationUI(data.notifications);
                this.updateBadge(data.unread_count);
            }
        } catch (error) {
            console.error('Error loading notifications:', error);
        }
    }

    // Update UI notifikasi
    updateNotificationUI(notifications) {
        const notificationList = document.getElementById('notificationList');

        if (!notifications || notifications.length === 0) {
            notificationList.innerHTML = `
                <div class="text-center py-3 text-muted">
                    <i class="fas fa-bell-slash fa-2x mb-2"></i>
                    <p class="mb-0">Tidak ada notifikasi</p>
                </div>
            `;
            return;
        }

        notificationList.innerHTML = notifications.map(notif =>
            this.createNotificationHTML(notif)
        ).join('');
    }

    // Buat HTML untuk satu notifikasi
    createNotificationHTML(notification) {
        const data = notification.data;
        const timeAgo = this.timeAgo(new Date(notification.created_at));

        return `
            <div class="notification-item ${notification.read_at ? '' : 'unread'}"
                 data-notification-id="${notification.id}"
                 data-action-url="${data.action_url || '#'}">
                <div class="notification-icon">
                    <i class="${data.icon} ${data.icon_color}"></i>
                </div>
                <div class="notification-content">
                    <div class="notification-title">${data.title}</div>
                    <div class="notification-message">${data.message}</div>
                    <div class="notification-time">${timeAgo}</div>
                </div>
            </div>
        `;
    }

    // Update badge count
    updateBadge(count) {
        const badge = document.getElementById('notificationCount');

        if (count > 0) {
            badge.textContent = count > 99 ? '99+' : count;
            badge.style.display = 'inline-block';
        } else {
            badge.style.display = 'none';
        }
    }

    // Setup event listeners
    setupEventListeners() {
        // Klik pada notifikasi item
        document.addEventListener('click', (e) => {
            const notifItem = e.target.closest('.notification-item');
            if (notifItem) {
                const notifId = notifItem.dataset.notificationId;
                const actionUrl = notifItem.dataset.actionUrl;

                this.markAsRead(notifId);

                if (actionUrl && actionUrl !== '#') {
                    window.location.href = actionUrl;
                }
            }
        });

        // Tombol "Tandai Semua Dibaca"
        document.getElementById('markAllRead')?.addEventListener('click', () => {
            this.markAllAsRead();
        });

        // Load all notifications di modal
        document.getElementById('allNotificationsModal')?.addEventListener('show.bs.modal', () => {
            this.loadAllNotifications();
        });
    }

    // Setup realtime listener dengan Laravel Echo
    setupRealtimeListener() {
        if (!window.Echo) {
            console.error('Laravel Echo tidak tersedia');
            return;
        }

        // Listen ke private channel user
        window.Echo.private(`user.${this.userId}`)
            .notification((notification) => {
                console.log('Notifikasi baru diterima:', notification);

                // Reload notifikasi
                this.loadUnreadNotifications();

                // Tampilkan toast notification
                this.showToastNotification(notification);

                // Play sound (opsional)
                this.playNotificationSound();
            });
    }

    // Tampilkan toast notification
    showToastNotification(notification) {
        // Cek apakah browser support notification
        if ('Notification' in window && Notification.permission === 'granted') {
            new Notification(notification.title, {
                body: notification.message,
                icon: '/favicon.ico',
                badge: '/favicon.ico'
            });
        }

        // Fallback: tampilkan toast dengan Bootstrap atau library lain
        this.showBootstrapToast(notification);
    }

    // Toast dengan Bootstrap 5
    showBootstrapToast(notification) {
        const toastContainer = document.getElementById('toastContainer') || this.createToastContainer();

        const toastHTML = `
            <div class="toast align-items-center border-0" role="alert" aria-live="assertive" aria-atomic="true">
                <div class="d-flex">
                    <div class="toast-body">
                        <strong>${notification.title}</strong><br>
                        ${notification.message}
                    </div>
                    <button type="button" class="btn-close me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
            </div>
        `;

        toastContainer.insertAdjacentHTML('beforeend', toastHTML);

        const toastElement = toastContainer.lastElementChild;
        const toast = new bootstrap.Toast(toastElement, { autohide: true, delay: 5000 });
        toast.show();

        // Hapus element setelah hide
        toastElement.addEventListener('hidden.bs.toast', () => {
            toastElement.remove();
        });
    }

    createToastContainer() {
        const container = document.createElement('div');
        container.id = 'toastContainer';
        container.className = 'toast-container position-fixed bottom-0 end-0 p-3';
        container.style.zIndex = '9999';
        document.body.appendChild(container);
        return container;
    }

    // Mark notification as read
    async markAsRead(notificationId) {
        try {
            const response = await fetch(`/notifications/${notificationId}/mark-as-read`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': this.csrfToken,
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            });

            if (response.ok) {
                this.loadUnreadNotifications();
            }
        } catch (error) {
            console.error('Error marking notification as read:', error);
        }
    }

    // Mark all as read
    async markAllAsRead() {
        try {
            const response = await fetch('/notifications/mark-all-as-read', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': this.csrfToken,
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            });

            if (response.ok) {
                this.loadUnreadNotifications();
            }
        } catch (error) {
            console.error('Error marking all as read:', error);
        }
    }

    // Load all notifications untuk modal
    async loadAllNotifications() {
        try {
            const response = await fetch('/notifications/all', {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            });

            const data = await response.json();

            if (data.success) {
                const modalBody = document.getElementById('allNotificationsList');

                if (data.notifications.data.length === 0) {
                    modalBody.innerHTML = `
                        <div class="text-center py-5 text-muted">
                            <i class="fas fa-bell-slash fa-3x mb-3"></i>
                            <p>Tidak ada notifikasi</p>
                        </div>
                    `;
                    return;
                }

                modalBody.innerHTML = data.notifications.data.map(notif =>
                    this.createNotificationHTML(notif)
                ).join('');
            }
        } catch (error) {
            console.error('Error loading all notifications:', error);
        }
    }

    // Helper: format waktu relatif
    timeAgo(date) {
        const seconds = Math.floor((new Date() - date) / 1000);

        const intervals = {
            tahun: 31536000,
            bulan: 2592000,
            minggu: 604800,
            hari: 86400,
            jam: 3600,
            menit: 60,
            detik: 1
        };

        for (let [name, secondsInInterval] of Object.entries(intervals)) {
            const interval = Math.floor(seconds / secondsInInterval);

            if (interval >= 1) {
                return `${interval} ${name} yang lalu`;
            }
        }

        return 'Baru saja';
    }

    // Play notification sound (opsional)
    playNotificationSound() {
        // Buat audio element dan play
        const audio = new Audio('/sounds/notification.mp3'); // Upload file sound dulu
        audio.volume = 0.3;
        audio.play().catch(e => console.log('Cannot play sound:', e));
    }

    // Request browser notification permission
    static requestNotificationPermission() {
        if ('Notification' in window && Notification.permission === 'default') {
            Notification.requestPermission();
        }
    }
}

// Initialize ketika DOM ready
document.addEventListener('DOMContentLoaded', () => {
    // Request notification permission
    NotificationManager.requestNotificationPermission();

    // Initialize notification manager
    window.notificationManager = new NotificationManager();
});

export default NotificationManager;
