@extends('layouts.app')
@section('title', 'Galeri - ' . $siteSetting->nama_sekolah)

@section('css')
    <link rel="stylesheet" href="{{ asset('css/gallery/gallery-detail.css') }}">
@endsection

@section('body')
    <!-- Header Section -->
    <section class="gallery-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8 mx-auto text-center">
                    <h1>Galeri {{ $siteSetting->nama_sekolah }}</h1>
                    <p>Dokumentasi kegiatan, fasilitas, dan acara spesial kami</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Filter & Search Section -->
    <section class="filter-section">
        <div class="container">
            <div class="row g-4 align-items-center">
                <!-- Search Bar -->
                <div class="col-lg-5">
                    <div class="search-box">
                        <i class="fas fa-search"></i>
                        <input type="text" id="searchInput" placeholder="Cari berdasarkan judul atau deskripsi...">
                    </div>
                </div>

                <!-- Category Filter -->
                <div class="col-lg-7">
                    <div class="filter-buttons">
                        <button class="filter-btn active" data-filter="semua">
                            <i class="fas fa-th"></i> Semua
                        </button>
                        <button class="filter-btn" data-filter="kegiatan">
                            <i class="fas fa-running"></i> Kegiatan
                        </button>
                        <button class="filter-btn" data-filter="fasilitas">
                            <i class="fas fa-building"></i> Fasilitas
                        </button>
                        <button class="filter-btn" data-filter="acara">
                            <i class="fas fa-calendar-alt"></i> Acara
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Gallery Grid Section -->
    <section class="gallery-grid-section">
        <div class="container">
            <div class="row g-4" id="galleryContainer">
                @forelse($galleries as $gallery)
                    <div class="col-lg-4 col-md-6 gallery-item" data-kategori="{{ $gallery->kategori }}"
                        data-judul="{{ strtolower($gallery->judul) }}"
                        data-deskripsi="{{ strtolower($gallery->deskripsi) }}">
                        <div class="gallery-card">
                            <div class="gallery-image">
                                @if ($gallery->tipe === 'foto')
                                    <img src="{{ asset('storage/' . $gallery->file_path) }}" alt="{{ $gallery->judul }}">
                                    <div class="play-icon">
                                        <i class="fas fa-search-plus"></i>
                                    </div>
                                @else
                                    <video src="{{ asset('storage/' . $gallery->file_path) }}"
                                        poster="{{ asset('storage/' . $gallery->file_path) }}"></video>
                                    <div class="play-icon">
                                        <i class="fas fa-play"></i>
                                    </div>
                                @endif

                                <div class="gallery-overlay">
                                    <div class="overlay-content">
                                        <span class="badge-status badge-{{ $gallery->kategori }}">
                                            {{ ucfirst($gallery->kategori) }}
                                        </span>
                                        <h4>{{ $gallery->judul }}</h4>
                                        <p>{{ Str::limit($gallery->deskripsi, 100) }}</p>
                                        <div class="gallery-meta">
                                            <i class="fas fa-calendar"></i>
                                            {{ $gallery->created_at->format('d M Y') }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="empty-state">
                            <i class="fas fa-images"></i>
                            <h3>Belum Ada Galeri</h3>
                            <p>Galeri foto dan video akan ditampilkan di sini</p>
                        </div>
                    </div>
                @endforelse
            </div>

            <!-- No Results Message -->
            <div id="noResults" class="empty-state" style="display: none;">
                <i class="fas fa-search"></i>
                <h3>Tidak Ada Hasil</h3>
                <p>Tidak ditemukan galeri yang sesuai dengan pencarian Anda</p>
            </div>
        </div>
    </section>

    <!-- Modal Preview -->
    <div class="modal-preview" id="modalPreview">
        <div class="modal-close" id="modalClose">
            <i class="fas fa-times"></i>
        </div>
        <div class="modal-content-wrapper">
            <div class="modal-media" id="modalMedia"></div>
            <div class="modal-info">
                <span class="modal-badge" id="modalBadge"></span>
                <h3 id="modalTitle"></h3>
                <p id="modalDescription"></p>
                <div class="modal-meta">
                    <div class="meta-item">
                        <i class="fas fa-calendar"></i>
                        <span id="modalDate"></span>
                    </div>
                    <div class="meta-item">
                        <i class="fas fa-tag"></i>
                        <span id="modalKategori"></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        // Gallery data from backend
        const galleries = @json($galleries);
        const baseUrl = "{{ url('/') }}";

        // Filter functionality
        const filterButtons = document.querySelectorAll('.filter-btn');
        const galleryItems = document.querySelectorAll('.gallery-item');
        const searchInput = document.getElementById('searchInput');
        const noResults = document.getElementById('noResults');
        const galleryContainer = document.getElementById('galleryContainer');

        // Filter by category
        filterButtons.forEach(button => {
            button.addEventListener('click', function() {
                const filter = this.dataset.filter;

                // Update active button
                filterButtons.forEach(btn => btn.classList.remove('active'));
                this.classList.add('active');

                // Filter items
                filterGallery();
            });
        });

        // Search functionality
        searchInput.addEventListener('input', function() {
            filterGallery();
        });

        function filterGallery() {
            const activeFilter = document.querySelector('.filter-btn.active').dataset.filter;
            const searchTerm = searchInput.value.toLowerCase();
            let visibleCount = 0;

            galleryItems.forEach(item => {
                const kategori = item.dataset.kategori;
                const judul = item.dataset.judul;
                const deskripsi = item.dataset.deskripsi;

                const matchesFilter = activeFilter === 'semua' || kategori === activeFilter;
                const matchesSearch = judul.includes(searchTerm) || deskripsi.includes(searchTerm);

                if (matchesFilter && matchesSearch) {
                    item.style.display = 'block';
                    visibleCount++;

                    // Animate in
                    setTimeout(() => {
                        item.style.opacity = '1';
                        item.style.transform = 'scale(1)';
                    }, 50);
                } else {
                    item.style.opacity = '0';
                    item.style.transform = 'scale(0.8)';
                    setTimeout(() => {
                        item.style.display = 'none';
                    }, 300);
                }
            });

            // Show/hide no results message
            if (visibleCount === 0) {
                noResults.style.display = 'block';
                galleryContainer.style.display = 'none';
            } else {
                noResults.style.display = 'none';
                galleryContainer.style.display = 'flex';
            }
        }

        // Modal functionality
        const modal = document.getElementById('modalPreview');
        const modalClose = document.getElementById('modalClose');
        const modalMedia = document.getElementById('modalMedia');
        const modalTitle = document.getElementById('modalTitle');
        const modalDescription = document.getElementById('modalDescription');
        const modalDate = document.getElementById('modalDate');
        const modalKategori = document.getElementById('modalKategori');
        const modalBadge = document.getElementById('modalBadge');

        // Open modal on gallery item click
        document.querySelectorAll('.gallery-card').forEach((card, index) => {
            card.addEventListener('click', function() {
                const gallery = galleries[index];

                // Set modal content
                if (gallery.tipe === 'foto') {
                    modalMedia.innerHTML =
                        `<img src="/storage/${gallery.file_path}" alt="${gallery.judul}">`;
                } else {
                    modalMedia.innerHTML = `
                    <video controls>
                        <source src="/storage/${gallery.file_path}" type="video/mp4">
                    </video>
                `;
                }

                modalTitle.textContent = gallery.judul;
                modalDescription.textContent = gallery.deskripsi || 'Tidak ada deskripsi';
                modalDate.textContent = new Date(gallery.created_at).toLocaleDateString('id-ID', {
                    day: 'numeric',
                    month: 'long',
                    year: 'numeric'
                });
                modalKategori.textContent = gallery.kategori.charAt(0).toUpperCase() + gallery.kategori
                    .slice(1);

                modalBadge.textContent = gallery.kategori.charAt(0).toUpperCase() + gallery.kategori.slice(
                    1);
                modalBadge.className = `modal-badge badge-status badge-${gallery.kategori}`;

                // Show modal
                modal.classList.add('active');
                document.body.style.overflow = 'hidden';
            });
        });

        // Close modal
        modalClose.addEventListener('click', closeModal);
        modal.addEventListener('click', function(e) {
            if (e.target === modal) {
                closeModal();
            }
        });

        function closeModal() {
            modal.classList.remove('active');
            document.body.style.overflow = 'auto';

            // Stop video if playing
            const video = modalMedia.querySelector('video');
            if (video) {
                video.pause();
                video.currentTime = 0;
            }
        }

        // Close modal with Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && modal.classList.contains('active')) {
                closeModal();
            }
        });
    </script>
@endsection
