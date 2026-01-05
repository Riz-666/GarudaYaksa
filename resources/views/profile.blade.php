@extends('layouts.app')
@section('title', 'Profil Sekolah | ' . $siteSetting->nama_sekolah)

@section('css')
    <link rel="stylesheet" href="{{ asset('css/profile.css') }}">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
@endsection

@section('body')
    <!-- Header Section -->
    <section class="profile-header" id="profile">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8 mx-auto text-center">
                    <h1>Profil {{ $siteSetting->nama_sekolah }}</h1>
                    <p>Mengenal lebih dekat lembaga pendidikan anak usia dini terpercaya</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Kepala Sekolah Section -->
    @if ($kepalaSekolah)
        <section class="kepala-sekolah-section">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-5 text-center mb-4 mb-lg-0">
                        <div class="kepala-sekolah-image">
                            @if ($kepalaSekolah->foto)
                                <img src="{{ asset('storage/' . $kepalaSekolah->foto) }}" alt="{{ $kepalaSekolah->nama }}">
                            @else
                                <div class="default-avatar">
                                    <i class="fas fa-user-tie"></i>
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <div class="kepala-sekolah-content">
                            <span class="badge-role">Kepala Sekolah</span>
                            <h2>{{ $kepalaSekolah->nama }}</h2>
                            @if ($kepalaSekolah->nip)
                                <p class="nip">NIP: {{ $kepalaSekolah->nip }}</p>
                            @endif
                            @if ($kepalaSekolah->kualifikasi)
                                <div class="kualifikasi">
                                    <i class="fas fa-graduation-cap"></i>
                                    <span>{{ $kepalaSekolah->kualifikasi }}</span>
                                </div>
                            @endif
                            @if ($kepalaSekolah->deskripsi)
                                <p class="deskripsi"><i>{{ $kepalaSekolah->deskripsi }}</i></p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    <!-- Visi Misi Section -->
    <section class="visi-misi-section">
        <div class="container">
            <div class="section-title">
                <h2>Visi & Misi</h2>
                <p>Landasan kami dalam mendidik generasi masa depan</p>
            </div>
            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="visi-card">
                        <div class="icon-box">
                            <i class="fas fa-eye"></i>
                        </div>
                        <h3>Visi</h3>
                        <p>Mewujudkan Peserta Didik yang berkarakter mulia, cerdas, kreatif dan mandiri.</p>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="misi-card">
                        <div class="icon-box">
                            <i class="fas fa-bullseye"></i>
                        </div>
                        <h3>Misi</h3>
                        <ul>
                            <li>Menerapkan Pilar-Pilar karakter dalam setiap kegiatan pembelajaran</li>
                            <li>Memberikan Pelajaran Kreatif, Aktif dan mandiri yang sesuai prinsip-prinsip pembelajaran
                                anak usia dini</li>
                            <li>Mendidik anak Secara Optimal sesuai dengan kemampuan yang dimiliki</li>
                            <li>Memberikan pembiasaan hidup mandiri dari setiap proses pembelajaran</li>
                            <li>Memberikan banyak kegiatan dan pengalaman bermakna kepada peserta didik</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Struktur Organisasi Section -->
    <section class="struktur-organisasi-section" id="pengajar">
        <div class="container">
            <div class="section-title">
                <h2>Guru & Staff</h2>
                <p>Tim profesional yang mendukung pendidikan anak Anda</p>
            </div>
            @if ($strukturOrganisasi->count() > 0)
                <div class="staff-slider-wrapper">
                    <div class="staff-slider">
                        @foreach ($strukturOrganisasi as $index => $staff)
                            <div class="staff-card" data-index="{{ $index }}">
                                <div class="staff-image-wrapper">
                                    <div class="staff-image" data-staff-name="{{ $staff->nama }}"
                                        data-staff-image="{{ $staff->foto ? asset('storage/' . $staff->foto) : '' }}">
                                        @if ($staff->foto)
                                            <img src="{{ asset('storage/' . $staff->foto) }}" alt="{{ $staff->nama }}">
                                        @else
                                            <div class="default-avatar-small">
                                                <i class="fas fa-user"></i>
                                            </div>
                                        @endif
                                        <div class="play-icon">
                                            <i class="fas fa-search-plus"></i>
                                        </div>
                                        <div class="image-overlay"></div>
                                    </div>
                                </div>
                                <div class="staff-info">
                                    <h4>{{ $staff->nama }}</h4>
                                    <span class="staff-jabatan">{{ $staff->jabatan }}</span>
                                    @if ($staff->kualifikasi)
                                        <p class="staff-kualifikasi">{{ $staff->kualifikasi }}</p>
                                    @endif
                                    @if ($staff->nip)
                                        <p class="staff-nip">NIP: {{ $staff->nip }}</p>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                    @if ($strukturOrganisasi->count() > 1)
                        <div class="staff-slider-controls">
                            <button class="staff-slider-btn staff-prev-btn">
                                <i class="fas fa-chevron-left"></i>
                            </button>
                            <button class="staff-slider-btn staff-next-btn">
                                <i class="fas fa-chevron-right"></i>
                            </button>
                        </div>
                    @endif
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-users" style="font-size: 4rem; color: #ddd;"></i>
                    <p class="mt-3" style="color: #999;">Belum ada data guru & staff</p>
                </div>
            @endif
        </div>
    </section>

    <!-- Fasilitas Highlight -->
    <section class="fasilitas-section" id="fasilitas">
        <div class="container">
            <div class="section-title">
                <h2>Fasilitas</h2>
                <p>Fasilitas lengkap untuk kenyamanan belajar anak</p>
            </div>

            @if ($fasilitas->count() > 0)
                <div class="facility-slider-wrapper">
                    <div class="facility-slider">
                        @foreach ($fasilitas as $index => $item)
                            <div class="facility-card-dynamic" data-index="{{ $index }}">
                                @if ($item->foto)
                                    <div class="facility-image-wrapper">
                                        <div class="facility-image" data-facility-name="{{ $item->nama_fasilitas }}"
                                            data-facility-image="{{ asset('storage/' . $item->foto) }}">
                                            <img src="{{ asset('storage/' . $item->foto) }}"
                                                alt="{{ $item->nama_fasilitas }}">
                                            <div class="play-icon">
                                                <i class="fas fa-search-plus"></i>
                                            </div>
                                            <div class="image-overlay"></div>
                                        </div>
                                    </div>
                                @else
                                    <div class="facility-icon-default">
                                        <i class="fas fa-building"></i>
                                    </div>
                                @endif
                                <div class="facility-content">
                                    <h4>{{ $item->nama_fasilitas }}</h4>
                                    <p>{{ $item->deskripsi ?? 'Fasilitas unggulan untuk mendukung kegiatan belajar' }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    @if ($fasilitas->count() > 1)
                        <div class="facility-slider-controls">
                            <button class="facility-slider-btn facility-prev-btn">
                                <i class="fas fa-chevron-left"></i>
                            </button>
                            <button class="facility-slider-btn facility-next-btn">
                                <i class="fas fa-chevron-right"></i>
                            </button>
                        </div>
                    @endif
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-building" style="font-size: 4rem; color: #ddd;"></i>
                    <p class="mt-3" style="color: #999;">Belum ada data fasilitas</p>
                </div>
            @endif
        </div>
    </section>

    <!-- Map Section -->
    <section class="map-section" id="maps">
        <div class="container">
            <div class="section-title">
                <h2>Lokasi Kami</h2>
                <p>Temukan kami di lokasi yang strategis</p>
            </div>
            <div class="row">
                <div class="col-lg-7 mb-4 mb-lg-0">
                    <div class="map-container">
                        <div id="map"></div>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="contact-info-card">
                        <h3>Informasi Kontak</h3>

                        <div class="contact-item">
                            <i class="fas fa-map-marker-alt"></i>
                            <div>
                                <strong>Alamat</strong>
                                <a href="{{ $siteSetting->peta_embed }}" target="_blank" rel="noopener noreferrer">
                                    {{ $siteSetting->alamat }}
                                </a>
                            </div>
                        </div>

                        @if ($siteSetting->telp)
                            <div class="contact-item">
                                <i class="fas fa-phone"></i>
                                <div>
                                    <strong>Telepon</strong>
                                    <p>{{ $siteSetting->telp }}</p>
                                </div>
                            </div>
                        @endif

                        @if ($siteSetting->whatsapp)
                            <div class="contact-item">
                                <i class="fab fa-whatsapp"></i>
                                <div>
                                    <strong>WhatsApp</strong>
                                    @php
                                        // Bersihkan nomor: hapus semua non-digit
                                        $cleanNumber = preg_replace('/\D/', '', $siteSetting->whatsapp);
                                        // Jika nomor mulai dengan '0', ganti jadi '62'
                                        if (substr($cleanNumber, 0, 1) === '0') {
                                            $cleanNumber = '62' . substr($cleanNumber, 1);
                                        }
                                        // Jika sudah pakai +62, hapus tanda +
                                        if (
                                            substr($cleanNumber, 0, 3) === '62' ||
                                            substr($cleanNumber, 0, 2) === '62'
                                        ) {
                                            // pastikan tidak double 62
                                        }
                                    @endphp
                                    <a href="https://wa.me/{{ $cleanNumber }}" target="_blank"
                                        rel="noopener noreferrer">
                                        {{ $siteSetting->whatsapp }}
                                    </a>
                                </div>
                            </div>
                        @endif

                        @if ($siteSetting->email)
                            <div class="contact-item">
                                <i class="fas fa-envelope"></i>
                                <div>
                                    <strong>Email</strong>
                                    <a href="mailto:{{ $siteSetting->email }}">{{ $siteSetting->email }}</a>
                                </div>
                            </div>
                        @endif

                        @if ($siteSetting->jam_operasional)
                            <div class="contact-item">
                                <i class="fas fa-clock"></i>
                                <div>
                                    <strong>Jam Operasional</strong>
                                    <p>{{ $siteSetting->jam_operasional }}</p>
                                </div>
                            </div>
                        @endif

                        <div class="social-links">
                            @if ($siteSetting->instagram)
                                <a href="{{ $siteSetting->instagram }}" target="_blank" class="social-btn">
                                    <i class="fab fa-instagram"></i>
                                </a>
                            @endif
                            @if ($siteSetting->youtube)
                                <a href="{{ $siteSetting->youtube }}" target="_blank" class="social-btn">
                                    <i class="fab fa-youtube"></i>
                                </a>
                            @endif
                            @if ($siteSetting->tiktok)
                                <a href="{{ $siteSetting->tiktok }}" target="_blank" class="social-btn">
                                    <i class="fab fa-tiktok"></i>
                                </a>
                            @endif
                            @if ($siteSetting->whatsapp)
                                @php
                                    // Bersihkan nomor: hapus semua non-digit
                                    $cleanNumber = preg_replace('/\D/', '', $siteSetting->whatsapp);
                                    // Jika nomor mulai dengan '0', ganti jadi '62'
                                    if (substr($cleanNumber, 0, 1) === '0') {
                                        $cleanNumber = '62' . substr($cleanNumber, 1);
                                    }
                                    // Jika sudah pakai +62, hapus tanda +
                                    if (substr($cleanNumber, 0, 3) === '62' || substr($cleanNumber, 0, 2) === '62') {
                                        // pastikan tidak double 62
                                    }
                                @endphp
                                <a href="https://wa.me/{{ $cleanNumber }}" target="_blank" class="social-btn">
                                    <i class="fab fa-whatsapp"></i>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        // Initialize Map
        const latitude = {{ $siteSetting->latitude ?? -6.2088 }};
        const longitude = {{ $siteSetting->longitude ?? 106.8456 }};

        // ✅ Initialize dengan zoom normal dulu (agar tiles loaded dengan benar)
        const map = L.map('map').setView([latitude, longitude], 15);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
            maxZoom: 19,
        }).addTo(map);

        // Custom marker icon
        const customIcon = L.divIcon({
            html: '<i class="fas fa-map-marker-alt fa-3x" style="color: #B10D14;"></i>',
            iconSize: [40, 40],
            className: 'custom-marker'
        });

        // Add marker
        const marker = L.marker([latitude, longitude], {
            icon: customIcon
        }).addTo(map);

        // Popup untuk detail
        const popupContent = `
    <div style="text-align: center; padding: 10px;">
        <strong>{{ $siteSetting->nama_sekolah }}</strong><br>
        <span style="font-size: 0.9rem;">{{ $siteSetting->alamat }}</span><br>
        <a href="https://www.google.com/maps/search/?api=1&query={{ $siteSetting->nama_sekolah }}@{{ $siteSetting - > latitude }},{{ $siteSetting->longitude }}" target="_blank" style="color: #B10D14; text-decoration: underline; font-size: 0.9rem;">Kunjungi Peta</a>
    </div>
`;

        marker.bindPopup(popupContent);

        // Variable untuk track apakah animasi sudah dijalankan
        let mapAnimated = false;

        // Zoom otomatis dan buka popup saat section peta muncul di viewport
        const mapSection = document.querySelector('.map-section');

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting && !mapAnimated) {
                    mapAnimated = true; // Tandai sudah animasi (hanya sekali)

                    console.log("Map section is visible, starting zoom animation");

                    // ✅ Set zoom ke level rendah dulu (tanpa animasi)
                    map.setView([latitude, longitude], 8, {
                        animate: false
                    });

                    // ✅ Tunggu sebentar agar tiles loaded, baru zoom in dengan animasi
                    setTimeout(() => {
                        map.flyTo([latitude, longitude], 18, {
                            duration: 2, // Durasi 2 detik
                            easeLinearity: 0.25 // Smooth easing
                        });

                        // Buka popup setelah animasi zoom selesai
                        setTimeout(() => {
                            marker.openPopup();
                        }, 2100); // 2s animasi + 100ms buffer
                    }, 300); // Delay 300ms untuk load tiles
                }
            });
        }, {
            threshold: 0.3, // Aktifkan saat 30% dari section terlihat
        });

        if (mapSection) {
            observer.observe(mapSection);
            console.log("Intersection Observer started for map section.");
        } else {
            console.warn("Map section element was not found, observer not started.");
        }

        // Smooth scroll animations untuk elemen lain
        const elementObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        });

        document.querySelectorAll('.visi-card, .misi-card').forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(30px)';
            el.style.transition = 'all 0.6s ease';
            elementObserver.observe(el);
        });

        // --- Script untuk Carousel Staff dan Fasilitas ---
        // Staff Carousel Logic
        const staffCards = document.querySelectorAll('.staff-card');
        const staffPrevBtn = document.querySelector('.staff-prev-btn');
        const staffNextBtn = document.querySelector('.staff-next-btn');
        let currentStaffIndex = 0;

        function updateStaffCarousel() {
            staffCards.forEach((card, index) => {
                card.classList.remove('active', 'prev', 'next');

                if (index === currentStaffIndex) {
                    card.classList.add('active');
                } else if (index === (currentStaffIndex - 1 + staffCards.length) % staffCards.length) {
                    card.classList.add('prev');
                } else if (index === (currentStaffIndex + 1) % staffCards.length) {
                    card.classList.add('next');
                }
            });
        }

        function nextStaff() {
            currentStaffIndex = (currentStaffIndex + 1) % staffCards.length;
            updateStaffCarousel();
        }

        function prevStaff() {
            currentStaffIndex = (currentStaffIndex - 1 + staffCards.length) % staffCards.length;
            updateStaffCarousel();
        }

        if (staffCards.length > 0) {
            updateStaffCarousel();

            if (staffNextBtn) {
                staffNextBtn.addEventListener('click', nextStaff);
            }

            if (staffPrevBtn) {
                staffPrevBtn.addEventListener('click', prevStaff);
            }

            // Auto slide untuk staff (opsional)
            // setInterval(nextStaff, 5000);
        }

        // Facility Carousel Logic
        const facilityCards = document.querySelectorAll('.facility-card-dynamic');
        const facilityPrevBtn = document.querySelector('.facility-prev-btn');
        const facilityNextBtn = document.querySelector('.facility-next-btn');
        let currentFacilityIndex = 0;

        function updateFacilityCarousel() {
            facilityCards.forEach((card, index) => {
                card.classList.remove('active', 'prev', 'next');

                if (index === currentFacilityIndex) {
                    card.classList.add('active');
                } else if (index === (currentFacilityIndex - 1 + facilityCards.length) % facilityCards.length) {
                    card.classList.add('prev');
                } else if (index === (currentFacilityIndex + 1) % facilityCards.length) {
                    card.classList.add('next');
                }
            });
        }

        function nextFacility() {
            currentFacilityIndex = (currentFacilityIndex + 1) % facilityCards.length;
            updateFacilityCarousel();
        }

        function prevFacility() {
            currentFacilityIndex = (currentFacilityIndex - 1 + facilityCards.length) % facilityCards.length;
            updateFacilityCarousel();
        }

        if (facilityCards.length > 0) {
            updateFacilityCarousel();

            if (facilityNextBtn) {
                facilityNextBtn.addEventListener('click', nextFacility);
            }

            if (facilityPrevBtn) {
                facilityPrevBtn.addEventListener('click', prevFacility);
            }

            // Auto slide untuk fasilitas (opsional)
            // setInterval(nextFacility, 5000);
        }

        // Modal Preview untuk Gambar (tetap seperti sebelumnya)
        const modalPreview = document.createElement('div');
        modalPreview.className = 'modal-preview';
        modalPreview.id = 'imageModalPreview';
        modalPreview.innerHTML = `
            <div class="modal-close" id="imageModalClose">
                <i class="fas fa-times"></i>
            </div>
            <div class="modal-media" id="imageModalMedia"></div>
            <div class="modal-info" id="imageModalInfo">
                <h3 id="imageModalTitle"></h3>
            </div>
        `;
        document.body.appendChild(modalPreview);

        const imageModalClose = document.getElementById('imageModalClose');
        const imageModalMedia = document.getElementById('imageModalMedia');
        const imageModalInfo = document.getElementById('imageModalInfo');
        const imageModalTitle = document.getElementById('imageModalTitle');

        function openImageModal(imageSrc, name) {
            if (!imageSrc) {
                imageModalMedia.innerHTML = '<div class="no-image-message">Tidak ada gambar tersedia</div>';
                imageModalTitle.textContent = name;
            } else {
                imageModalMedia.innerHTML = `<img src="${imageSrc}" alt="${name}">`;
                imageModalTitle.textContent = name;
            }
            modalPreview.classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function closeImageModal() {
            modalPreview.classList.remove('active');
            document.body.style.overflow = 'auto';
            imageModalMedia.innerHTML = '';
        }

        imageModalClose.addEventListener('click', closeImageModal);

        modalPreview.addEventListener('click', function(e) {
            if (e.target === modalPreview) {
                closeImageModal();
            }
        });

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && modalPreview.classList.contains('active')) {
                closeImageModal();
            }
        });

        // Event listener untuk staff images
        document.querySelectorAll('.staff-image').forEach(imageElement => {
            imageElement.addEventListener('click', function() {
                const name = this.getAttribute('data-staff-name');
                const imageSrc = this.getAttribute('data-staff-image');
                openImageModal(imageSrc, name);
            });
        });

        // Event listener untuk facility images
        document.querySelectorAll('.facility-image').forEach(imageElement => {
            imageElement.addEventListener('click', function() {
                const name = this.getAttribute('data-facility-name');
                const imageSrc = this.getAttribute('data-facility-image');
                openImageModal(imageSrc, name);
            });
        });

        // Keyboard navigation untuk carousel
        document.addEventListener('keydown', function(e) {
            // Staff carousel navigation
            if (staffCards.length > 1) {
                if (e.key === 'ArrowLeft' && !modalPreview.classList.contains('active')) {
                    prevStaff();
                } else if (e.key === 'ArrowRight' && !modalPreview.classList.contains('active')) {
                    nextStaff();
                }
            }
            // Facility carousel navigation
            if (facilityCards.length > 1) {
                if (e.key === 'ArrowLeft' && !modalPreview.classList.contains('active')) {
                    prevFacility();
                } else if (e.key === 'ArrowRight' && !modalPreview.classList.contains('active')) {
                    nextFacility();
                }
            }
        });

        // --- Script tambahan untuk smooth scroll ke anchor saat halaman dimuat ---
        document.addEventListener('DOMContentLoaded', function() {
            // Ambil hash dari URL saat halaman dimuat
            const hash = window.location.hash;
            if (hash) {
                // Cari elemen yang sesuai dengan hash (misalnya, #fasilitas)
                const targetElement = document.querySelector(hash);
                if (targetElement) {
                    // Hitung posisi scroll dengan offset navbar
                    const offset = 80; // Gunakan nilai offset yang sama seperti di navbar
                    const targetPosition = targetElement.offsetTop - offset;

                    // Lakukan scroll smooth ke posisi target
                    window.scrollTo({
                        top: targetPosition,
                        behavior: 'smooth'
                    });
                }
            }
        });

        // Smooth scrolling for anchor links (jika belum ada di layout utama)
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    const offset = 80; // Offset untuk navbar
                    const targetPosition = target.offsetTop - offset;
                    window.scrollTo({
                        top: targetPosition,
                        behavior: 'smooth' // <-- Ini yang membuat animasi smooth scroll
                    });
                }
            });
        });
    </script>
@endsection
