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
            <ul class="menu-list">
                <li>
                    <a href="{{ Route('kepsek.dashboard') }}"
                        class="menu-item {{ request()->routeIs('kepsek.dashboard') ? 'active' : '' }}">
                        <i class="fas fa-home"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="{{ Route('kepsek.users.index') }}"
                        class="menu-item {{ request()->routeIs('kepsek.users.*') ? 'active' : '' }}">
                        <i class="fas fa-users"></i>
                        <span>Pengguna</span>
                        @if ($pengguna > 0)
                            <span class="menu-badge">{{ $pengguna }}</span>
                        @endif
                    </a>
                </li>
                <li>
                    <a href="{{ Route('kepsek.pendaftaran.index') }}"
                        class="menu-item {{ request()->routeIs('kepsek.pendaftaran.index') ? 'active' : '' }}"
                        onclick="markAsRead('pendaftaran')">
                        <i class="fas fa-clipboard-check"></i>
                        <span>Pendaftaran</span>
                        @if ($pendaftaran > 0)
                            <span class="menu-badge">{{ $pendaftaran }}</span>
                        @endif
                    </a>
                </li>
                <li>
                    <a href="{{ Route('kepsek.staff.index') }}"
                        class="menu-item {{ request()->routeIs('kepsek.staff.index') ? 'active' : '' }}">
                        <i class="fas fa-user-tie"></i>
                        <span>Guru & Staff</span>
                    </a>
                </li>
                <li>
                    <a href="{{ Route('kepsek.gallery.index') }}"
                        class="menu-item {{ request()->routeIs('kepsek.gallery.index') ? 'active' : '' }}"
                        onclick="markAsRead('gallery')">
                        <i class="fas fa-photo-film"></i>
                        <span>Galeri</span>
                        @if ($gallery > 0)
                            <span class="menu-badge">{{ $gallery }}</span>
                        @endif
                    </a>
                </li>
                <li>
                    <a href="{{ Route('kepsek.kalender-acara.index') }}"
                        class="menu-item {{ request()->routeIs('kepsek.kalender-acara.index') ? 'active' : '' }}">
                        <i class="fas fa-calendar-days"></i>
                        <span>Kalender Acara</span>
                    </a>
                </li>
                <li>
                    <a href="{{ Route('kepsek.fasilitas.index') }}"
                        class="menu-item {{ request()->routeIs('kepsek.fasilitas.index') ? 'active' : '' }}">
                        <i class="fas fa-school"></i>
                        <span>Fasilitas</span>
                    </a>
                </li>
                <li>
                    <a href="{{ Route('kepsek.program-unggulan.index') }}"
                        class="menu-item {{ request()->routeIs('kepsek.program-unggulan.index') ? 'active' : '' }}">
                        <i class="fas fa-paint-brush"></i>
                        <span>Program Unggulan</span>
                    </a>
                </li>
                <li>
                    <a href="{{ Route('kepsek.biaya-pendidikan.index') }}"
                        class="menu-item {{ request()->routeIs('kepsek.biaya-pendidikan.index') ? 'active' : '' }}">
                        <i class="fas fa-money-bills"></i>
                        <span>Biaya Pendidikan</span>
                    </a>
                </li>
                <li>
                    <a href="{{ Route('kepsek.testimoni.index') }}"
                        class="menu-item {{ request()->routeIs('kepsek.testimoni.index') ? 'active' : '' }}"
                        onclick="markAsRead('testimoni')">
                        <i class="fas fa-comments"></i>
                        <span>Testimoni</span>
                        @if ($testimoni > 0)
                            <span class="menu-badge">{{ $testimoni }}</span>
                        @endif
                    </a>
                <li>
                    <a href="{{ Route('kepsek.site-setting.index') }}"
                        class="menu-item {{ request()->routeIs('kepsek.site-setting.index') ? 'active' : '' }}">
                        <i class="fas fa-gears"></i>
                        <span>Pengaturan Website</span>
                    </a>
                </li>
            </ul>
        </div>

        <div class="menu-section">
            <div class="menu-label">Lainnya</div>
            <ul class="menu-list">
                <li>
                    <a href="{{ Route('kepsek.sampah.index') }}"
                        class="menu-item {{ request()->routeIs('kepsek.sampah.index') ? 'active' : '' }}">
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
    // Function to mark notifications as read
    function markAsRead(type) {
        fetch("{{ route('kepsek.notifications.mark-as-read') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    type: type
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Remove badge immediately
                    const menuItem = event.currentTarget;
                    const badge = menuItem.querySelector('.menu-badge');
                    if (badge) {
                        badge.remove();
                    }
                }
            })
            .catch(error => console.error('Error:', error));
    }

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
    const menuItems = document.querySelectorAll('.menu-item:not(.dropdown-link)');
    menuItems.forEach(item => {
        item.addEventListener('click', () => {
            if (window.innerWidth <= 991) {
                sidebar.classList.remove('show');
                sidebarOverlay.classList.remove('show');
            }
        });
    });

    // Dropdown Menu Logic
    const dropdownTriggers = document.querySelectorAll('.dropdown-trigger');

    dropdownTriggers.forEach(trigger => {
        const dropdownLink = trigger.querySelector('.dropdown-link');
        const dropdownMenu = trigger.querySelector('.dropdown-menu');

        dropdownLink.addEventListener('click', (e) => {
            e.preventDefault();
            trigger.classList.toggle('active');
        });

        document.addEventListener('click', (e) => {
            if (!trigger.contains(e.target)) {
                trigger.classList.remove('active');
            }
        });
    });
</script>
