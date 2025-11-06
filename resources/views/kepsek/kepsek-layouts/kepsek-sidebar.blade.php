<style>
    /* Tooltip positioning */
    #androidTooltip {
        pointer-events: none;
        transition: opacity 0.2s;
    }

    /* Dropdown styles (jika belum ada) */
    .dropdown-trigger {
        position: relative;
    }

    .dropdown-trigger .dropdown-icon {
        transition: transform 0.3s;
        font-size: 0.75rem;
        margin-left: auto;
    }

    .dropdown-trigger.active .dropdown-icon {
        transform: rotate(180deg);
    }

    .dropdown-menu {
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.3s ease;
        padding-left: 1rem;
    }

    .dropdown-trigger.active .dropdown-menu {
        max-height: 500px;
    }

    .sub-menu-item {
        font-size: 0.9rem;
        padding: 0.6rem 1rem !important;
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
                </li>
            </ul>
        </div>

        <div class="menu-section">
            <div class="menu-label">Lainnya</div>
            <ul class="menu-list">
                <!-- Menu Pengaturan Aplikasi dengan Dropdown -->
                <li class="dropdown-trigger">
                    <a href="#" class="menu-item dropdown-link">
                        <i class="fas fa-mobile-alt"></i>
                        <span>Pengaturan Aplikasi</span>
                        <i class="fas fa-chevron-down dropdown-icon"></i>
                    </a>
                    <ul class="dropdown-menu">
                        <li>
                            <a href="#" class="menu-item sub-menu-item" id="uploadApkLink" data-bs-toggle="modal"
                                data-bs-target="#uploadApkModal">
                                <i class="fas fa-upload" id="uploadIcon"></i>
                                <span id="uploadText">Tambah Aplikasi</span>
                            </a>
                        </li>
                        <li>
                            <a href="#" class="menu-item sub-menu-item" id="downloadApkKepsek">
                                <i class="fas fa-download"></i>
                                <span>Download Aplikasi</span>
                                <span class="badge bg-info ms-2" style="font-size: 0.7rem;">Android</span>
                            </a>
                        </li>
                    </ul>
                </li>
                <li>
                    <a href="{{ Route('kepsek.site-setting.index') }}"
                        class="menu-item {{ request()->routeIs('kepsek.site-setting.index') ? 'active' : '' }}">
                        <i class="fas fa-gears"></i>
                        <span>Pengaturan Website</span>
                    </a>
                </li>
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
<!-- Modal Upload Aplikasi (Kepsek) - IMPROVED VERSION -->
<div class="modal fade" id="uploadApkModal" tabindex="-1" aria-labelledby="uploadApkModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 15px; overflow: hidden;">
            <div class="modal-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border: none;">
                <h5 class="modal-title" id="uploadApkModalLabel">
                    <i class="fas fa-upload me-2"></i>
                    <span id="modalTitleText">Upload Aplikasi Android</span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="uploadApkForm" enctype="multipart/form-data">
                @csrf
                <div class="modal-body" style="padding: 25px;">
                    <!-- Info Aplikasi Saat Ini (jika ada) -->
                    <div id="currentAppInfo" class="alert" style="display: none; background: linear-gradient(135deg, #667eea15, #764ba215); border-left: 4px solid #667eea; border-radius: 10px;">
                        <h6 class="mb-3" style="color: #667eea; font-weight: 600;">
                            <i class="fas fa-info-circle me-2"></i>Aplikasi Saat Ini:
                        </h6>
                        <div class="row g-2">
                            <div class="col-12">
                                <small class="text-muted d-block mb-1">Nama File:</small>
                                <strong id="currentFilename" style="color: #2d3748;">-</strong>
                            </div>
                            <div class="col-6">
                                <small class="text-muted d-block mb-1">Ukuran:</small>
                                <strong id="currentSize" style="color: #2d3748;">-</strong>
                            </div>
                            <div class="col-6">
                                <small class="text-muted d-block mb-1">Update Terakhir:</small>
                                <strong id="currentDate" style="color: #2d3748;">-</strong>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="aplikasiFile" class="form-label" style="font-weight: 600; color: #2d3748;">
                            <i class="fas fa-file-upload me-2" style="color: #667eea;"></i>
                            Pilih File APK <span class="text-danger">*</span>
                        </label>
                        <input type="file" class="form-control" id="aplikasiFile" name="aplikasi"
                               accept=".apk" required style="border-radius: 10px; padding: 12px; border: 2px dashed #cbd5e0;">
                        <div class="form-text mt-2" style="display: flex; align-items: center; gap: 8px;">
                            <i class="fas fa-exclamation-circle" style="color: #4299e1;"></i>
                            <span>Format: <strong>.apk</strong> | Maksimal: <strong>200MB</strong></span>
                        </div>
                    </div>

                    <!-- Preview File Info -->
                    <div id="fileInfo" class="alert alert-success" style="display: none; border-radius: 10px; border-left: 4px solid #48bb78;">
                        <h6 class="mb-2" style="color: #22543d; font-weight: 600;">
                            <i class="fas fa-check-circle me-2"></i>File Dipilih:
                        </h6>
                        <p class="mb-1"><small class="text-muted">Nama:</small> <strong id="fileName">-</strong></p>
                        <p class="mb-0"><small class="text-muted">Ukuran:</small> <strong id="fileSize">-</strong></p>
                    </div>

                    <!-- Progress Bar -->
                    <div id="uploadProgress" style="display: none;">
                        <div class="progress" style="height: 25px; border-radius: 10px; overflow: hidden;">
                            <div class="progress-bar progress-bar-striped progress-bar-animated"
                                 role="progressbar"
                                 style="width: 0%; background: linear-gradient(90deg, #667eea, #764ba2); font-weight: 600; font-size: 14px;">
                                0%
                            </div>
                        </div>
                        <small class="text-muted d-block mt-2 text-center">
                            <i class="fas fa-spinner fa-spin me-2"></i>Sedang mengupload...
                        </small>
                    </div>
                </div>
                <div class="modal-footer" style="border-top: 1px solid #e2e8f0; padding: 20px 25px;">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal"
                            style="border-radius: 10px; padding: 10px 20px; font-weight: 600;">
                        <i class="fas fa-times me-2"></i>Batal
                    </button>
                    <button type="button" class="btn btn-danger" id="deleteApkBtn" style="display: none; border-radius: 10px; padding: 10px 20px; font-weight: 600;">
                        <i class="fas fa-trash me-2"></i>Hapus Aplikasi
                    </button>
                    <button type="submit" class="btn btn-primary" id="uploadApkBtn"
                            style="background: linear-gradient(135deg, #667eea, #764ba2); border: none; border-radius: 10px; padding: 10px 25px; font-weight: 600;">
                        <i class="fas fa-upload me-2"></i><span id="uploadBtnText">Upload</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Tooltip Info Android -->
<div class="position-fixed" id="androidTooltip" style="display: none; z-index: 9999;">
    <div class="alert alert-info mb-0 shadow-sm" style="font-size: 0.85rem; max-width: 250px; border-radius: 10px; border-left: 4px solid #0dcaf0;">
        <i class="fas fa-info-circle me-2"></i>
        <strong>Aplikasi ini hanya tersedia untuk perangkat Android</strong>
    </div>
</div>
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
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    let hasApk = false;

    // Check aplikasi saat load
    checkAplikasi();

    function checkAplikasi() {
        fetch('{{ route("aplikasi.info") }}')
            .then(response => response.json())
            .then(data => {
                hasApk = data.exists;
                updateUI(data);
            })
            .catch(error => console.error('Error checking aplikasi:', error));
    }

    function updateUI(data) {
        const uploadIcon = document.getElementById('uploadIcon');
        const uploadText = document.getElementById('uploadText');
        const modalTitle = document.getElementById('modalTitleText');
        const uploadBtnText = document.getElementById('uploadBtnText');
        const deleteBtn = document.getElementById('deleteApkBtn');
        const currentAppInfo = document.getElementById('currentAppInfo');

        if (data.exists) {
            uploadIcon.className = 'fas fa-sync';
            uploadText.textContent = 'Perbarui Aplikasi';
            modalTitle.textContent = 'Perbarui Aplikasi Android';
            uploadBtnText.textContent = 'Perbarui';
            deleteBtn.style.display = 'inline-block';
            currentAppInfo.style.display = 'block';

            document.getElementById('currentFilename').textContent = data.filename;
            document.getElementById('currentSize').textContent = data.size_formatted;
            document.getElementById('currentDate').textContent = data.last_modified;
        } else {
            uploadIcon.className = 'fas fa-upload';
            uploadText.textContent = 'Tambah Aplikasi';
            modalTitle.textContent = 'Upload Aplikasi Android';
            uploadBtnText.textContent = 'Upload';
            deleteBtn.style.display = 'none';
            currentAppInfo.style.display = 'none';
        }
    }

    // File input change handler
    document.getElementById('aplikasiFile').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const fileInfo = document.getElementById('fileInfo');
            document.getElementById('fileName').textContent = file.name;
            document.getElementById('fileSize').textContent = formatBytes(file.size);
            fileInfo.style.display = 'block';
        }
    });

    // Upload form submit
    document.getElementById('uploadApkForm').addEventListener('submit', function(e) {
        e.preventDefault();

        const formData = new FormData(this);
        const uploadBtn = document.getElementById('uploadApkBtn');
        const progressBar = document.querySelector('#uploadProgress .progress-bar');
        const uploadProgress = document.getElementById('uploadProgress');
        const fileInput = document.getElementById('aplikasiFile');

        // Validasi file
        if (!fileInput.files || fileInput.files.length === 0) {
            Swal.fire({
                icon: 'warning',
                title: 'File Belum Dipilih',
                text: 'Silakan pilih file APK terlebih dahulu',
                confirmButtonColor: '#667eea',
                confirmButtonText: 'OK'
            });
            return;
        }

        const file = fileInput.files[0];
        if (!file.name.toLowerCase().endsWith('.apk')) {
            Swal.fire({
                icon: 'error',
                title: 'Format File Salah',
                text: 'File harus berformat .apk',
                confirmButtonColor: '#667eea',
                confirmButtonText: 'OK'
            });
            return;
        }

        // Cek ukuran file (200MB = 209715200 bytes)
        if (file.size > 209715200) {
            Swal.fire({
                icon: 'error',
                title: 'Ukuran File Terlalu Besar',
                html: `Ukuran file maksimal <strong>200MB</strong><br>File Anda: <strong>${formatBytes(file.size)}</strong>`,
                confirmButtonColor: '#667eea',
                confirmButtonText: 'OK'
            });
            return;
        }

        uploadBtn.disabled = true;
        uploadProgress.style.display = 'block';
        progressBar.style.width = '50%';
        progressBar.textContent = '50%';

        fetch('{{ route("aplikasi.upload") }}', {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(response => {
            const contentType = response.headers.get('content-type');
            if (!contentType || !contentType.includes('application/json')) {
                throw new Error('Server tidak memberikan response JSON');
            }
            return response.json();
        })
        .then(data => {
            progressBar.style.width = '100%';
            progressBar.textContent = '100%';

            if (data.success) {
                bootstrap.Modal.getInstance(document.getElementById('uploadApkModal')).hide();

                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    html: `
                        <div style="text-align: left;">
                            <p><strong>${data.message}</strong></p>
                            <hr>
                            <p class="mb-1"><i class="fas fa-file me-2"></i>File: <strong>${data.filename}</strong></p>
                            <p class="mb-0"><i class="fas fa-hdd me-2"></i>Ukuran: <strong>${formatBytes(data.size)}</strong></p>
                        </div>
                    `,
                    confirmButtonColor: '#667eea',
                    confirmButtonText: 'OK'
                }).then(() => {
                    checkAplikasi();
                    document.getElementById('uploadApkForm').reset();
                    document.getElementById('fileInfo').style.display = 'none';
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: data.message || 'Gagal mengupload aplikasi',
                    confirmButtonColor: '#667eea',
                    confirmButtonText: 'OK'
                });
            }
        })
        .catch(error => {
            console.error('Upload error:', error);
            Swal.fire({
                icon: 'error',
                title: 'Terjadi Kesalahan',
                html: `
                    <p>${error.message}</p>
                    <small class="text-muted">Periksa console browser untuk detail lengkap</small>
                `,
                confirmButtonColor: '#667eea',
                confirmButtonText: 'OK'
            });
        })
        .finally(() => {
            uploadBtn.disabled = false;
            uploadProgress.style.display = 'none';
            progressBar.style.width = '0%';
            progressBar.textContent = '0%';
        });
    });

    // Delete aplikasi
    document.getElementById('deleteApkBtn').addEventListener('click', function() {
        Swal.fire({
            title: 'Hapus Aplikasi?',
            html: '<p>Yakin ingin menghapus aplikasi?</p><small class="text-muted">Pengguna tidak akan bisa mendownload aplikasi</small>',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: '<i class="fas fa-trash me-2"></i>Ya, Hapus!',
            cancelButtonText: '<i class="fas fa-times me-2"></i>Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch('{{ route("aplikasi.delete") }}', {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        bootstrap.Modal.getInstance(document.getElementById('uploadApkModal')).hide();

                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: data.message,
                            confirmButtonColor: '#667eea',
                            confirmButtonText: 'OK'
                        }).then(() => {
                            checkAplikasi();
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal!',
                            text: data.message,
                            confirmButtonColor: '#667eea',
                            confirmButtonText: 'OK'
                        });
                    }
                })
                .catch(error => {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal!',
                        text: 'Terjadi kesalahan saat menghapus aplikasi',
                        confirmButtonColor: '#667eea',
                        confirmButtonText: 'OK'
                    });
                    console.error('Error:', error);
                });
            }
        });
    });

    // Download aplikasi (Kepsek)
    document.getElementById('downloadApkKepsek').addEventListener('click', function(e) {
        e.preventDefault();

        Swal.fire({
            title: 'Memeriksa Aplikasi...',
            html: '<div class="text-center"><i class="fas fa-spinner fa-spin fa-3x mb-3" style="color: #667eea;"></i><p>Mohon tunggu sebentar</p></div>',
            showConfirmButton: false,
            allowOutsideClick: false
        });

        fetch('{{ route("aplikasi.info") }}')
            .then(response => response.json())
            .then(data => {
                if (data.exists) {
                    Swal.fire({
                        title: 'Download Aplikasi?',
                        html: `
                            <div style="text-align: left; padding: 10px;">
                                <p class="mb-3">Informasi Aplikasi:</p>
                                <p class="mb-2"><i class="fas fa-file me-2"></i>Nama: <strong>${data.filename}</strong></p>
                                <p class="mb-2"><i class="fas fa-hdd me-2"></i>Ukuran: <strong>${data.size_formatted}</strong></p>
                                <p class="mb-3"><i class="fas fa-clock me-2"></i>Update: <strong>${data.last_modified}</strong></p>
                                <div class="alert alert-info mb-0">
                                    <i class="fas fa-info-circle me-2"></i>Pastikan perangkat Anda adalah Android!
                                </div>
                            </div>
                        `,
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonColor: '#667eea',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: '<i class="fas fa-download me-2"></i>Download',
                        cancelButtonText: '<i class="fas fa-times me-2"></i>Batal'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = '{{ route("aplikasi.download") }}';

                            Swal.fire({
                                icon: 'success',
                                title: 'Download Dimulai!',
                                text: 'Periksa folder Download Anda',
                                timer: 2000,
                                showConfirmButton: false
                            });
                        }
                    });
                } else {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Aplikasi Belum Tersedia',
                        text: 'Silakan upload aplikasi terlebih dahulu',
                        confirmButtonColor: '#667eea',
                        confirmButtonText: 'OK'
                    });
                }
            })
            .catch(error => {
                Swal.fire({
                    icon: 'error',
                    title: 'Terjadi Kesalahan',
                    text: 'Tidak dapat mengecek aplikasi',
                    confirmButtonColor: '#667eea',
                    confirmButtonText: 'OK'
                });
                console.error('Error:', error);
            });
    });

    // Android tooltip hover effect
    document.querySelectorAll('[data-bs-target="#uploadApkModal"], #downloadApkKepsek').forEach(el => {
        const tooltip = document.getElementById('androidTooltip');

        el.addEventListener('mouseenter', function(e) {
            const rect = e.target.getBoundingClientRect();
            tooltip.style.top = (rect.top - 60) + 'px';
            tooltip.style.left = (rect.right + 10) + 'px';
            tooltip.style.display = 'block';
            tooltip.style.opacity = '1';
        });

        el.addEventListener('mouseleave', function() {
            tooltip.style.opacity = '0';
            setTimeout(() => tooltip.style.display = 'none', 200);
        });
    });

    function formatBytes(bytes) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return Math.round(bytes / Math.pow(k, i) * 100) / 100 + ' ' + sizes[i];
    }
});
</script>
