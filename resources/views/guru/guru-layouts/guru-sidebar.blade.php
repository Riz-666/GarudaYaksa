<!-- Sidebar Overlay (Mobile) -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>
<!-- Sidebar -->
<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <div class="sidebar-logo">
            <img src="{{ $siteSetting->logo ? asset('storage/' . $siteSetting->logo) : asset('images/garudayaksa-bg.jpeg') }}"
                alt="" width="70px">
        </div>
        <div class="sidebar-brand">
            <h3>{{ strtoupper($siteSetting->nama_sekolah) }}</h3>
            <p>Portal Kepala Sekolah</p>
        </div>
    </div>

    <nav class="sidebar-menu">
        <div class="menu-section">
            <div class="menu-label">Menu Utama</div>
            <ul class="menu-list"> <!-- Tambahkan ul sebagai wadah menu utama -->
                <li>
                    <a href="{{ Route('guru.dashboard') }}"
                        class="menu-item {{ request()->routeIs('guru.dashboard') ? 'active' : '' }}">
                        <i class="fas fa-home"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                {{-- <!-- Dropdown Trigger as li -->
                <li class="dropdown-trigger {{ request()->routeIs('guru.status') ? 'active' : '' }}">
                    <a href="#" class="menu-item dropdown-link"> <!-- Link tetap pakai .menu-item -->
                        <i class="fas fa-clipboard-check"></i>
                        <span>Pendaftaran</span>
                        <i class="fas fa-chevron-down dropdown-icon"></i>
                    </a>
                    <!-- Dropdown Menu as nested ul -->
                    <ul class="dropdown-menu">
                        <li>
                            <a href="{{ Route('guru.pendaftaran.index') }}" class="menu-item sub-menu-item {{ request()->routeIs('ortu.formulir.create') ? 'active' : '' }}">
                                <i class="fas fa-plus-circle"></i>
                                <span>Formulir Baru</span>
                                <span class="menu-badge">0</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ Route('guru.pendaftaran.index') }}" class="menu-item sub-menu-item {{ request()->routeIs('ortu.status') ? 'active' : '' }}">
                                <i class="fas fa-check-circle"></i>
                                <span>Formulir Diproses</span>
                                <span class="menu-badge">0</span>
                            </a>
                            <li>
                            <a href="{{ Route('ortu.status') }}" class="menu-item sub-menu-item {{ request()->routeIs('ortu.status') ? 'active' : '' }}">
                                <i class="fas fa-check-circle"></i>
                                <span>Formulir Diterima</span>
                                <span class="menu-badge">0</span>
                            </a>
                        </li>
                        </li>
                    </ul>
                </li> --}}
                <!-- End Dropdown Trigger -->
                <li>
                    <a href="{{ Route('guru.staff.index') }}"
                        class="menu-item {{ request()->routeIs('guru.staff.index') ? 'active' : '' }}">
                        <i class="fas fa-user-tie"></i>
                        <span>Guru & Staff</span>
                    </a>
                </li>
                <li>
                    <!-- Di dalam sidebar kamu -->
                    <a href="{{ Route('guru.gallery.index') }}"
                        class="menu-item {{ request()->routeIs('guru.gallery.index') ? 'active' : '' }}"
                        onclick="markAsRead('gallery')">
                        <i class="fas fa-photo-film"></i>
                        <span>Galeri</span>
                        @if ($gallery > 0)
                            <span class="menu-badge">{{ $gallery }}</span>
                        @endif
                    </a>
                </li>
                <li>
                    <a href="{{ Route('guru.kalender-acara.index') }}"
                        class="menu-item {{ request()->routeIs('guru.kalender-acara.index') ? 'active' : '' }}">
                        <i class="fas fa-calendar-days"></i>
                        <span>Kalender Acara</span>
                    </a>
                </li>
                <li>
                    <a href="{{ Route('guru.fasilitas.index') }}"
                        class="menu-item {{ request()->routeIs('guru.fasilitas.index') ? 'active' : '' }}">
                        <i class="fas fa-school"></i>
                        <span>Fasilitas</span>
                    </a>
                </li>
                <li>
                    <a href="{{ Route('guru.program-unggulan.index') }}"
                        class="menu-item {{ request()->routeIs('guru.program-unggulan.index') ? 'active' : '' }}">
                        <i class="fas fa-paint-brush"></i>
                        <span>Program Unggulan</span>
                    </a>
                </li>
                <li>
                    <a href="{{ Route('guru.biaya-pendidikan.index') }}"
                        class="menu-item {{ request()->routeIs('guru.biaya-pendidikan.index') ? 'active' : '' }}">
                        <i class="fas fa-money-bills"></i>
                        <span>Biaya Pendidikan</span>
                    </a>
                </li>
            </ul>
        </div>

        <div class="menu-section">
            <div class="menu-label">Lainnya</div>
            <ul class="menu-list">
                <li>
                    <a href="{{ Route('guru.sampah.index') }}"
                        class="menu-item {{ request()->routeIs('guru.sampah.index') ? 'active' : '' }}">
                        <i class="fas fa-trash"></i>
                        <span>Sampah</span>
                    </a>
                </li>
                <li>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                    <a href="{{ route('logout') }}" class="menu-item"
                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>Logout</span>
                    </a>
                </li>
            </ul>
        </div>
    </nav>
</aside>
    <script>
        // Sidebar Toggle
        const sidebar = document.getElementById('sidebar');
        const sidebarToggle = document.getElementById('sidebarToggle');
        const sidebarOverlay = document.getElementById('sidebarOverlay');

        sidebarToggle.addEventListener('click', () => {
            sidebar.classList.toggle('show');
            sidebarOverlay.classList.toggle('show');
        });

        sidebarOverlay.addEventListener('click', () => {
            sidebar.classList.remove('show');
            sidebarOverlay.classList.remove('show');
        });

        // Profile Dropdown
        const profileToggle = document.getElementById('profileToggle');
        const profileDropdown = document.getElementById('profileDropdown');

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

        // Close sidebar when clicking menu item on mobile
        const menuItems = document.querySelectorAll('.menu-item:not(.dropdown-link)'); // Exclude dropdown link itself
        menuItems.forEach(item => {
            item.addEventListener('click', () => {
                if (window.innerWidth <= 991) {
                    sidebar.classList.remove('show');
                    sidebarOverlay.classList.remove('show');
                }
            });
        });

        // --- Dropdown Menu Logic (Simple Display Toggle) ---
        const dropdownTriggers = document.querySelectorAll('.dropdown-trigger');

        dropdownTriggers.forEach(trigger => {
            const dropdownLink = trigger.querySelector('.dropdown-link');
            const dropdownMenu = trigger.querySelector('.dropdown-menu');

            dropdownLink.addEventListener('click', (e) => {
                e.preventDefault(); // Prevent default link behavior
                trigger.classList.toggle('active'); // Toggle active class
            });

            // Optional: Close dropdown if clicking outside
            document.addEventListener('click', (e) => {
                if (!trigger.contains(e.target)) {
                    trigger.classList.remove('active');
                }
            });
        });
    </script>
    <script>
        // Fungsi untuk menandai notifikasi galeri sebagai dibaca
        function markAsRead(type) {
            // Hanya kirim request jika type adalah 'gallery' (karena hanya galeri yang perlu ditangani oleh fungsi ini saat klik sidebar)
            if (type === 'gallery') { // Fokus ke 'gallery' saja sesuai permintaan
                // Tambahkan logging untuk debugging
                console.log('markAsRead dipanggil untuk type:', type);

                fetch('/guru/notifications/mark-as-read', { // Route harus sesuai dengan yang kamu definisikan
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            type: type
                        })
                    })
                    .then(response => {
                        console.log('Response status:', response.status);
                        if (!response.ok) {
                            throw new Error(`Network response was not ok (Status: ${response.status})`);
                        }
                        return response.json();
                    })
                    .then(data => {
                        console.log('Data dari server:', data);
                        if (data.success) {
                            console.log(`Notifikasi ${type} ditandai sebagai dibaca.`);
                            // Misalnya: onclick="markAsRead('gallery')"
                            const badgeElement = document.querySelector(
                                `a[onclick*="markAsRead('${type}')"] .menu-badge`);
                            console.log('Badge element ditemukan:', badgeElement);
                            if (badgeElement) {
                                badgeElement.remove(); // Atau badgeElement.textContent = '';
                                console.log(`Badge untuk ${type} di sidebar dihapus.`);
                            } else {
                                console.log(`Badge untuk ${type} di sidebar tidak ditemukan saat ini.`);
                            }
                        } else {
                            console.error('Server response success = false');
                        }
                    })
                    .catch(error => {
                        console.error('Gagal menandai notifikasi sebagai dibaca:', error);
                    });
            } else {
                console.warn(`Tipe notifikasi '${type}' tidak valid untuk fungsi ini.`);
            }
        }
    </script>

