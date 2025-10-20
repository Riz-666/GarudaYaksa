@extends('layouts.app')
@section('title', 'Program Unggulan KB & TK | ' . $siteSetting->nama_sekolah)

@section('css')
    <link rel="stylesheet" href="{{ asset('css/program/program-unggulan.css') }}">
@endsection

@section('body')
    <!-- Header Section -->
    <section class="program-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8 mx-auto text-center">
                    <h1>Program Unggulan KB & TK</h1>
                    <p>Beragam program pendidikan berkualitas untuk tumbuh kembang optimal anak</p>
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
                        <input type="text" id="searchInput" placeholder="Cari berdasarkan judul program...">
                    </div>
                </div>

                <!-- Category Filter -->
                <div class="col-lg-7">
                    <div class="filter-buttons">
                        <button class="filter-btn active" data-filter="semua">
                            <i class="fas fa-th"></i> Semua Program
                        </button>
                        <button class="filter-btn" data-filter="kb">
                            <i class="fas fa-baby"></i> KB
                        </button>
                        <button class="filter-btn" data-filter="tk">
                            <i class="fas fa-child"></i> TK
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Program Grid Section -->
    <section class="program-grid-section">
        <div class="container">
            <div class="row g-4" id="programContainer">
                @forelse($programs as $program)
                    <div class="col-lg-4 col-md-6 program-item" data-program="{{ $program->nama_program }}"
                        data-judul="{{ strtolower($program->judul) }}">
                        <div class="program-card">
                            <div class="program-image">
                                <img src="{{ $program->foto ? asset('storage/' . $program->foto) : asset('images/default-program.jpg') }}"
                                    alt="{{ $program->judul }}">
                                <span class="program-badge badge-{{ $program->nama_program }}">
                                    {{ strtoupper($program->nama_program) }}
                                </span>
                            </div>

                            <div class="program-content">
                                <h3>{{ $program->judul }}</h3>
                                <p>{{ Str::limit($program->deskripsi, 120) }}</p>

                                <div class="program-meta">
                                    <div class="program-date">
                                        <i class="fas fa-calendar-alt"></i>
                                        <span>{{ $program->created_at->format('d M Y') }}</span>
                                    </div>
                                    <button class="read-more-btn" onclick="openModal({{ $loop->index }})">
                                        Selengkapnya
                                        <i class="fas fa-arrow-right"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="empty-state">
                            <i class="fas fa-graduation-cap"></i>
                            <h3>Belum Ada Program</h3>
                            <p>Program unggulan KB & TK akan ditampilkan di sini</p>
                        </div>
                    </div>
                @endforelse
            </div>

            <!-- No Results Message -->
            <div id="noResults" class="empty-state" style="display: none;">
                <i class="fas fa-search"></i>
                <h3>Tidak Ada Hasil</h3>
                <p>Tidak ditemukan program yang sesuai dengan pencarian Anda</p>
            </div>
        </div>
    </section>

    <!-- Modal Detail Program -->
    <div class="modal-preview" id="modalPreview">
        <div class="modal-close" id="modalClose">
            <i class="fas fa-times"></i>
        </div>
        <div class="modal-content-wrapper">
            <!-- Modal Header with Image -->
            <div class="modal-header" id="modalHeader"> <!-- Tambahkan ID untuk elemen header -->
                <img id="modalImage" src="" alt="" onclick="openImagePreview()"> <!-- Tambahkan onclick -->
                <div class="preview-icon"> <!-- Tambahkan ikon kaca pembesar -->
                    <i class="fas fa-search-plus"></i>
                </div>
                <div class="modal-header-overlay">
                    <div class="modal-header-content">
                        <span class="modal-program-badge" id="modalBadge"></span>
                        <h2 id="modalTitle"></h2>
                    </div>
                </div>
            </div>
            <!-- Modal Body -->
            <div class="modal-body">
                <!-- Deskripsi Section -->
                <div class="modal-section">
                    <div class="section-title">
                        <i class="fas fa-align-left"></i>
                        <span>Deskripsi Program</span>
                    </div>
                    <p class="modal-description" id="modalDescription"></p>
                </div>
                <!-- Meta Information -->
                <div class="modal-section">
                    <div class="section-title">
                        <i class="fas fa-info-circle"></i>
                        <span>Informasi</span>
                    </div>
                    <div class="modal-meta-grid">
                        <div class="modal-meta-item" id="modalMetaBorder">
                            <div class="modal-meta-label">
                                <i class="fas fa-layer-group"></i>
                                Kategori Program
                            </div>
                            <div class="modal-meta-value" id="modalKategori"></div>
                        </div>
                        <div class="modal-meta-item" id="modalMetaBorder2">
                            <div class="modal-meta-label">
                                <i class="fas fa-calendar-check"></i>
                                Tanggal Dibuat
                            </div>
                            <div class="modal-meta-value" id="modalDate"></div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Modal Footer -->
            <div class="modal-footer">
                <div class="share-section">
                    <span>Bagikan:</span>
                    <div class="share-buttons">
                        <!-- Gunakan kelas asli 'facebook' untuk Copy Link (Instagram) -->
                        <a href="#" class="share-btn facebook" id="shareInstagram" target="_blank" title="Bagikan ke Instagram (Salin Tautan)">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <!-- Gunakan kelas asli 'twitter' untuk Copy Link (TikTok) -->
                        <a href="#" class="share-btn twitter" id="shareTikTok" target="_blank" title="Bagikan ke TikTok (Salin Tautan)">
                            <i class="fab fa-tiktok"></i>
                        </a>
                        <!-- Gunakan kelas asli 'whatsapp', link akan diatur oleh JS -->
                        <a href="#" class="share-btn whatsapp" id="shareWhatsapp" target="_blank" title="Bagikan ke WhatsApp">
                            <i class="fab fa-whatsapp"></i>
                        </a>
                    </div>
                </div>
                <button class="close-modal-btn" onclick="closeModal()">
                    <i class="fas fa-times"></i>
                    Tutup
                </button>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        // Program data from backend
        const programs = @json($programs);
        const baseUrl = "{{ url('/') }}";
        const siteName = "{{ $siteSetting->nama_sekolah }}";

        // Filter functionality
        const filterButtons = document.querySelectorAll('.filter-btn');
        const programItems = document.querySelectorAll('.program-item');
        const searchInput = document.getElementById('searchInput');
        const noResults = document.getElementById('noResults');
        const programContainer = document.getElementById('programContainer');

        // Modal elements
        const modal = document.getElementById('modalPreview');
        const modalClose = document.getElementById('modalClose');
        const modalImage = document.getElementById('modalImage');
        const modalHeader = document.getElementById('modalHeader');
        const modalTitle = document.getElementById('modalTitle');
        const modalDescription = document.getElementById('modalDescription');
        const modalBadge = document.getElementById('modalBadge');
        const modalKategori = document.getElementById('modalKategori');
        const modalDate = document.getElementById('modalDate');
        const modalMetaBorder = document.getElementById('modalMetaBorder');
        const modalMetaBorder2 = document.getElementById('modalMetaBorder2');

        // Share buttons - Gunakan ID sesuai HTML yang baru
        const shareInstagram = document.getElementById('shareInstagram'); // Menggantikan shareFacebook
        const shareTikTok = document.getElementById('shareTikTok'); // Menggantikan shareTwitter
        const shareWhatsapp = document.getElementById('shareWhatsapp');

        // Filter by category
        filterButtons.forEach(button => {
            button.addEventListener('click', function() {
                const filter = this.dataset.filter;

                // Update active button
                filterButtons.forEach(btn => btn.classList.remove('active'));
                this.classList.add('active');

                // Filter items
                filterPrograms();
            });
        });

        // Search functionality
        searchInput.addEventListener('input', function() {
            filterPrograms();
        });

        function filterPrograms() {
            const activeFilter = document.querySelector('.filter-btn.active').dataset.filter;
            const searchTerm = searchInput.value.toLowerCase();
            let visibleCount = 0;

            programItems.forEach(item => {
                const program = item.dataset.program;
                const judul = item.dataset.judul;

                const matchesFilter = activeFilter === 'semua' || program === activeFilter;
                const matchesSearch = judul.includes(searchTerm);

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
                programContainer.style.display = 'none';
            } else {
                noResults.style.display = 'none';
                programContainer.style.display = 'flex';
            }
        }

        // Fungsi untuk membuka preview gambar penuh
        function openImagePreview() {
            // Cek apakah elemen gambar memiliki src yang valid
            if (modalImage.src && modalImage.src !== window.location.href) {
                // Buka gambar di tab/window baru
                window.open(modalImage.src, '_blank');
            }
        }

        // Event listener untuk klik pada header modal (gambar) -> preview
        modalHeader.addEventListener('click', function(e) {
            if (!e.target.closest('.modal-header-overlay')) {
                 openImagePreview();
            }
        });

        // Fungsi untuk menyalin teks ke clipboard
        function copyToClipboard(text) {
            navigator.clipboard.writeText(text).then(() => {
                alert('Tautan berhasil disalin ke clipboard! Silakan tempel di aplikasi Instagram atau TikTok Anda.');
            }).catch(err => {
                console.error('Gagal menyalin tautan: ', err);
                alert('Gagal menyalin tautan. Silakan coba lagi atau salin secara manual.');
            });
        }

        // Open modal function
        function openModal(index) {
            const program = programs[index];

            // Set modal content
            const imageSrc = program.foto ? `/storage/${program.foto}` : '/images/default-program.jpg';
            modalImage.src = imageSrc;
            modalTitle.textContent = program.judul;
            modalDescription.textContent = program.deskripsi || 'Tidak ada deskripsi tersedia untuk program ini.';

            // Set badge
            const badgeText = program.nama_program.toUpperCase();
            modalBadge.textContent = badgeText;
            modalBadge.className = `modal-program-badge badge-${program.nama_program}`;

            // Set meta info
            modalKategori.textContent = badgeText;
            modalDate.textContent = new Date(program.created_at).toLocaleDateString('id-ID', {
                day: 'numeric',
                month: 'long',
                year: 'numeric'
            });

            // Set border color based on program type
            const borderClass = program.nama_program === 'kb' ? 'kb-border' : 'tk-border';
            modalMetaBorder.className = `modal-meta-item ${borderClass}`;
            modalMetaBorder2.className = `modal-meta-item ${borderClass}`;

            // Set share links
            const shareUrl = window.location.href; // URL halaman saat ini
            const shareText = `${program.judul} - Program ${badgeText} ${siteName}\n\nLink: ${shareUrl}`;

            // Instagram & TikTok: Event listener untuk copy link
            shareInstagram.onclick = function(e) {
                 e.preventDefault();
                 copyToClipboard(shareText); // Salin teks dan URL
            };

            shareTikTok.onclick = function(e) {
                 e.preventDefault();
                 copyToClipboard(shareText); // Salin teks dan URL
            };

            // WhatsApp: Bangun URL
            const encodedShareText = encodeURIComponent(shareText);
            shareWhatsapp.href = `https://wa.me/?text=${encodedShareText}`;

            // Show modal
            modal.classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        // Close modal function
        function closeModal() {
            modal.classList.remove('active');
            document.body.style.overflow = 'auto';
        }

        // Close modal on X button click
        modalClose.addEventListener('click', closeModal);

        // Close modal on backdrop click
        modal.addEventListener('click', function(e) {
            if (e.target === modal) {
                closeModal();
            }
        });

        // Close modal with Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && modal.classList.contains('active')) {
                closeModal();
            }
        });
    </script>
@endsection
