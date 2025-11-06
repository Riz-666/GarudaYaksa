<style>
    /* Tooltip styling */
#androidTooltipUser {
    pointer-events: none;
    transition: opacity 0.2s ease;
}

#androidTooltipUser .alert {
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}

/* Badge animation */
.badge {
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.7; }
}

</style>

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
                    <a href="#" class="menu-item" id="downloadApkGuru">
                        <i class="fas fa-mobile-alt"></i>
                        <span>Download Aplikasi</span>
                        <span class="badge bg-success ms-auto" style="font-size: 0.7rem;">Android</span>
                    </a>
                </li>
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

<!-- Tooltip Info Android (Shared untuk Ortu & Guru) -->
<div class="position-fixed" id="androidTooltipUser" style="display: none; z-index: 9999;">
    <div class="alert alert-info mb-0 shadow-sm animate__animated animate__fadeIn"
         style="font-size: 0.85rem; max-width: 280px; border-left: 4px solid #0dcaf0;">
        <div class="d-flex align-items-start">
            <i class="fas fa-info-circle me-2 mt-1" style="font-size: 1.2rem;"></i>
            <div>
                <strong>Khusus Android</strong><br>
                <small>Aplikasi ini hanya tersedia untuk perangkat Android</small>
            </div>
        </div>
    </div>
</div>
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
<!-- Script untuk Guru - IMPROVED VERSION -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const downloadBtn = document.getElementById('downloadApkGuru');
    if (!downloadBtn) return;

    const tooltip = document.getElementById('androidTooltipUser');

    // Tooltip hover effect
    downloadBtn.addEventListener('mouseenter', function(e) {
        const rect = e.target.getBoundingClientRect();
        const tooltipWidth = 280;

        let leftPos = rect.right + 15;
        let topPos = rect.top;

        if (leftPos + tooltipWidth > window.innerWidth) {
            leftPos = rect.left - tooltipWidth - 15;
        }

        tooltip.style.top = topPos + 'px';
        tooltip.style.left = leftPos + 'px';
        tooltip.style.display = 'block';

        setTimeout(() => {
            tooltip.style.opacity = '1';
        }, 10);
    });

    downloadBtn.addEventListener('mouseleave', function() {
        tooltip.style.opacity = '0';
        setTimeout(() => {
            tooltip.style.display = 'none';
        }, 200);
    });

    // Download handler with SweetAlert2
    downloadBtn.addEventListener('click', function(e) {
        e.preventDefault();

        // Show loading
        const originalHTML = downloadBtn.innerHTML;
        downloadBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> <span>Memeriksa...</span>';
        downloadBtn.style.pointerEvents = 'none';

        // Check if aplikasi exists
        fetch('{{ route("aplikasi.info") }}')
            .then(response => response.json())
            .then(data => {
                downloadBtn.innerHTML = originalHTML;
                downloadBtn.style.pointerEvents = 'auto';

                if (data.exists) {
                    // Show confirmation dialog with info
                    Swal.fire({
                        title: 'Download Aplikasi Sekolah?',
                        html: `
                            <div style="text-align: left; padding: 15px;">
                                <div class="mb-3">
                                    <h6 style="color: #667eea; margin-bottom: 15px;">
                                        <i class="fas fa-info-circle me-2"></i>Informasi Aplikasi:
                                    </h6>
                                </div>
                                <div class="mb-2">
                                    <i class="fas fa-file text-primary me-2"></i>
                                    <span class="text-muted">Nama File:</span>
                                    <strong>${data.filename}</strong>
                                </div>
                                <div class="mb-2">
                                    <i class="fas fa-hdd text-success me-2"></i>
                                    <span class="text-muted">Ukuran:</span>
                                    <strong>${data.size_formatted}</strong>
                                </div>
                                <div class="mb-3">
                                    <i class="fas fa-clock text-warning me-2"></i>
                                    <span class="text-muted">Update Terakhir:</span>
                                    <strong>${data.last_modified}</strong>
                                </div>
                                <div class="alert alert-info mb-0" style="border-radius: 10px; border-left: 4px solid #0dcaf0;">
                                    <i class="fas fa-mobile-alt me-2"></i>
                                    <strong>Pastikan perangkat Anda adalah Android!</strong>
                                </div>
                            </div>
                        `,
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonColor: '#48bb78',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: '<i class="fas fa-download me-2"></i>Download Sekarang',
                        cancelButtonText: '<i class="fas fa-times me-2"></i>Batal',
                        customClass: {
                            confirmButton: 'btn-lg',
                            cancelButton: 'btn-lg'
                        }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            // Show downloading state
                            Swal.fire({
                                title: 'Memulai Download...',
                                html: `
                                    <div class="text-center py-3">
                                        <i class="fas fa-download fa-3x mb-3" style="color: #48bb78; animation: bounce 1s infinite;"></i>
                                        <p class="mb-0">Download akan dimulai sebentar lagi</p>
                                    </div>
                                    <style>
                                        @keyframes bounce {
                                            0%, 100% { transform: translateY(0); }
                                            50% { transform: translateY(-10px); }
                                        }
                                    </style>
                                `,
                                showConfirmButton: false,
                                timer: 1500,
                                allowOutsideClick: false
                            });

                            // Start download
                            const link = document.createElement('a');
                            link.href = '{{ route("aplikasi.download") }}';
                            link.download = 'SekolahApp.apk';
                            document.body.appendChild(link);
                            link.click();
                            document.body.removeChild(link);

                            // Show success after download starts
                            setTimeout(() => {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Download Dimulai!',
                                    html: `
                                        <p>File sedang didownload</p>
                                        <small class="text-muted">Periksa folder <strong>Download</strong> Anda</small>
                                    `,
                                    confirmButtonColor: '#48bb78',
                                    confirmButtonText: 'OK',
                                    timer: 3000
                                });
                            }, 1500);
                        }
                    });
                } else {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Aplikasi Belum Tersedia',
                        html: `
                            <p>Aplikasi belum diupload oleh administrator</p>
                            <small class="text-muted">Silakan hubungi admin sekolah untuk informasi lebih lanjut</small>
                        `,
                        confirmButtonColor: '#f59e0b',
                        confirmButtonText: 'Mengerti'
                    });
                }
            })
            .catch(error => {
                console.error('Error:', error);
                downloadBtn.innerHTML = originalHTML;
                downloadBtn.style.pointerEvents = 'auto';

                Swal.fire({
                    icon: 'error',
                    title: 'Terjadi Kesalahan',
                    html: `
                        <p>Tidak dapat mengecek ketersediaan aplikasi</p>
                        <small class="text-muted">Silakan coba lagi nanti atau hubungi admin</small>
                    `,
                    confirmButtonColor: '#dc3545',
                    confirmButtonText: 'OK'
                });
            });
    });

    // Auto-hide tooltip when scrolling
    window.addEventListener('scroll', function() {
        if (tooltip.style.display === 'block') {
            tooltip.style.opacity = '0';
            setTimeout(() => {
                tooltip.style.display = 'none';
            }, 200);
        }
    });

    // Hide tooltip when sidebar closes (mobile)
    const sidebar = document.getElementById('sidebar');
    if (sidebar) {
        const observer = new MutationObserver(function(mutations) {
            mutations.forEach(function(mutation) {
                if (!sidebar.classList.contains('show')) {
                    tooltip.style.display = 'none';
                }
            });
        });

        observer.observe(sidebar, {
            attributes: true,
            attributeFilter: ['class']
        });
    }
});
</script>
