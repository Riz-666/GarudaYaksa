// public/js/ortu/layouts/sidebar.js

document.addEventListener('DOMContentLoaded', function() {
    // --- Bagian 1: Sidebar Toggle, Overlay, Profile Dropdown, Close on MenuItem Click ---
    const sidebar = document.getElementById('sidebar');
    const sidebarToggle = document.getElementById('sidebarToggle'); // Pastikan elemen ini ada di layout utama Anda
    const sidebarOverlay = document.getElementById('sidebarOverlay');

    if (sidebarToggle && sidebar && sidebarOverlay) {
        sidebarToggle.addEventListener('click', () => {
            sidebar.classList.toggle('show');
            sidebarOverlay.classList.toggle('show');
        });

        sidebarOverlay.addEventListener('click', () => {
            sidebar.classList.remove('show');
            sidebarOverlay.classList.remove('show');
        });
    }

    // Profile Dropdown
    const profileToggle = document.getElementById('profileToggle'); // Pastikan elemen ini ada di layout utama Anda
    const profileDropdown = document.getElementById('profileDropdown'); // Pastikan elemen ini ada di layout utama Anda

    if (profileToggle && profileDropdown) {
        profileToggle.addEventListener('click', (e) => {
            e.stopPropagation();
            profileToggle.classList.toggle('active');
            profileDropdown.classList.toggle('show');
        });

        // Close dropdown when clicking outside
        document.addEventListener('click', (e) => {
            if (!profileToggle.contains(e.target) && !profileDropdown.contains(e.target)) {
                profileToggle.classList.remove('active');
                profileDropdown.classList.remove('show');
            }
        });
    }

    // Close sidebar when clicking menu item on mobile
    const menuItems = document.querySelectorAll('.menu-item');
    menuItems.forEach(item => {
        item.addEventListener('click', () => {
            if (window.innerWidth <= 991) {
                sidebar?.classList.remove('show');
                sidebarOverlay?.classList.remove('show');
            }
        });
    });

    // --- Bagian 2: Close Sidebar when Help Modal Opens ---
    const helpModal = document.getElementById('bantuanModal');
    if (helpModal) {
        helpModal.addEventListener('show.bs.modal', function() {
            if (window.innerWidth <= 991) {
                sidebar?.classList.remove('show');
                sidebarOverlay?.classList.remove('show');
            }
        });
    }

    // --- Bagian 3: Fungsi markAsReadOrtu (dari @section('scripts')) ---
    // Kita perlu menyisipkan URL rute dari Blade ke dalam JS.
    // Karena fungsi ini menggunakan {{ route(...) }}, kita harus mendapatkan URL-nya dari luar.
    // Kita asumsikan URL disisipkan oleh Blade ke dalam variabel window.ortuRoutes
    // Jika tidak, kita tetap sisipkan URL secara langsung di dalam file JS ini.
    // Karena Anda ingin tetap menggunakan Blade untuk route, kita simpan URL ke dalam window object di dalam tag <script> di Blade.
    // Tapi untuk file JS murni, kita tidak bisa menggunakan {{ ... }}.
    // Solusi terbaik adalah menyisipkan URL ke window object *sebelum* memuat file JS ini di Blade.
    // Namun, jika Anda ingin tetap menyimpan URL di sini, kita harus menggantinya secara manual setiap kali route berubah.
    // Contoh (ganti dengan URL yang benar dari route Anda):
    // const routeUrl = "/api/ortu/notifications/mark-as-read"; // GANTI INI DENGAN URL SEBENARNYA

    // Karena route URL sebelumnya bergantung pada Blade, kita harus menyisipkannya dari luar.
    // Misalnya, di file Blade, sebelum memuat sidebar.js, kita tambahkan:
    // <script>
    //   window.ortuRoutes = {
    //     markAsReadUrl: "{{ route('ortu.notifications.mark-as-read') }}"
    //   };
    // </script>
    // Maka, di sini kita bisa mengaksesnya.

    window.markAsReadOrtu = function(type) { // Jadikan fungsi global agar bisa dipanggil dari HTML
        if (type === 'status') {
            console.log('--- markAsReadOrtu DIPANGGIL ---');
            console.log('Type:', type);

            // Ambil URL dari window object yang disisipkan oleh Blade
            const routeUrl = window.ortuRoutes?.markAsReadUrl;
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            const badgeElement = document.getElementById('notification-badge-ortu');

            console.log('CSRF Token:', csrfToken ? 'Ditemukan' : 'TIDAK DITEMUKAN');
            console.log('URL Route (dari window):', routeUrl);
            console.log('Badge Element:', badgeElement ? 'Ditemukan' : 'TIDAK DITEMUKAN');

            if (!csrfToken || !routeUrl) {
                console.error('Gagal: CSRF Token atau URL rute tidak ditemukan di window.ortuRoutes.');
                return;
            }

            fetch(routeUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                    },
                    credentials: 'include',
                    body: JSON.stringify({
                        type: type
                    })
                })
                .then(response => {
                    console.log('--- Response Diterima (Status: ' + response.status + ') ---');
                    console.log('Response OK:', response.ok);
                    console.log('Response Headers:', [...response.headers.entries()]);

                    if (!response.ok) {
                        return response.text().then(text => {
                            console.error('Response Body (Error):', text);
                            throw new Error(`HTTP error! status: ${response.status}, body: ${text}`);
                        });
                    }
                    return response.json();
                })
                .then(data => {
                    console.log('--- Data JSON Diterima ---');
                    console.log('Data:', data);

                    if (data.success) {
                        console.log('Server: Notifikasi berhasil ditandai.');
                        if (badgeElement) {
                            badgeElement.remove();
                            console.log('Badge di sidebar dihapus.');
                        }
                    } else {
                        console.error('Server: Response JSON success = false', data);
                    }
                })
                .catch(error => {
                    console.error('--- Fetch GAGAL (Catch Block) ---');
                    console.error('Error:', error);
                    console.error('Error Name:', error.name);
                    console.error('Error Message:', error.message);
                    if (error instanceof TypeError && error.message.includes('fetch')) {
                        console.error('NetworkError: Mungkin URL salah, CORS, server down, atau session hilang.');
                    } else if (error.message.includes('HTTP error!')) {
                        console.error('Server Error (4xx/5xx).');
                    }
                });

        } else {
            console.warn(`Tipe notifikasi '${type}' tidak valid.`);
        }
    };
});
