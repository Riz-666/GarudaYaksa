@extends('layouts.app')
@section('title', $siteSetting->nama_sekolah)

@section('css')
    <link rel="stylesheet" href="{{ asset('css/index.css') }}">
@endsection

@section('body')
    <!-- Hero Section -->
    <section class="hero" id="home">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7 hero-content">
                    <h1>Selamat Datang di {{ $siteSetting->nama_sekolah }}</h1>
                    <p>Rumah kedua bagi buah hati Anda. Lingkungan belajar yang aman, nyaman, dan penuh
                        kasih sayang, dirancang untuk menginspirasi rasa ingin tahu dan semangat belajar.</p>
                    <div class="d-flex gap-3 flex-wrap">
                        @auth
                            @if (Auth::user()->role === 'ortu')
                                <!-- Tombol untuk Ortu -->
                                <a href="{{ Route('ortu.formulir.index') }}" class="btn-primary-custom">Isi Formulir
                                    Pendaftaran</a>
                                <a href="{{ Route('ortu.status') }}" class="btn-outline-custom">Cek status Pendaftaran</a>
                            @elseif (in_array(Auth::user()->role, ['kepsek', 'guru']))
                                <!-- Tidak ada tombol untuk Kepsek/Guru -->
                                <!-- Kamu bisa menambahkan pesan atau elemen lain di sini jika diperlukan -->
                            @endif
                        @else
                            <!-- Tombol untuk Guest -->
                            <a href="{{ Route('register') }}" class="btn-primary-custom">Daftar Sekarang</a>
                            <a href="#tentang" class="btn-outline-custom">Pelajari Lebih Lanjut</a>
                        @endauth
                    </div>
                </div>
                <div class="col-lg-5 text-center mt-5 mt-lg-0">
                    <i class="fas fa-child-reaching" style="font-size: 20rem; color: rgba(255,255,255,0.2);"></i>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="tentang">
        <div class="container">
            <div class="section-title">
                <h2>Mengapa Memilih {{ $siteSetting->nama_sekolah }}?</h2>
                <p>Kami berkomitmen memberikan pendidikan terbaik untuk anak Anda</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="about-card">
                        <div class="icon-box">
                            <i class="fas fa-award"></i>
                        </div>
                        <h4>Kurikulum Terakreditasi</h4>
                        <p>Menggunakan kurikulum nasional yang disesuaikan dengan perkembangan anak usia dini, didukung
                            dengan metode pembelajaran yang inovatif dan menyenangkan.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="about-card">
                        <div class="icon-box">
                            <i class="fas fa-chalkboard-teacher"></i>
                        </div>
                        <h4>Tenaga Pengajar Profesional</h4>
                        <p>Guru-guru berpengalaman dan bersertifikat yang mencintai dunia anak-anak serta memahami kebutuhan
                            tumbuh kembang mereka dengan baik.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="about-card">
                        <div class="icon-box">
                            <i class="fas fa-building"></i>
                        </div>
                        <h4>Fasilitas Lengkap</h4>
                        <p>Ruang kelas nyaman, area bermain outdoor & indoor, perpustakaan mini, dan fasilitas pendukung
                            lainnya untuk kenyamanan belajar anak.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>



    <!-- Program Section -->
    <section class="program-section" id="program">
        <div class="container">
            <div class="section-title">
                <h2>Program Pendidikan Kami</h2>
                <p>Berbagai program yang dirancang khusus untuk tumbuh kembang optimal anak</p>
            </div>
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="program-card">
                        <div class="program-header">
                            <div class="program-icon">
                                <i class="fas fa-baby"></i>
                            </div>
                            <h4>Kelompok Bermain (KB)</h4>
                            <p>Usia 2-4 Tahun</p>
                        </div>
                        <div class="program-body">
                            <ul>
                                <li>Pengenalan lingkungan sosial</li>
                                <li>Stimulasi motorik halus & kasar</li>
                                <li>Pembelajaran melalui bermain</li>
                                <li>Pengembangan kreativitas</li>
                                <li>Pembentukan kemandirian dasar</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="program-card">
                        <div class="program-header">
                            <div class="program-icon">
                                <i class="fas fa-child"></i>
                            </div>
                            <h4>Taman Kanak-kanak</h4>
                            <p>Usia 4-6 Tahun</p>
                        </div>
                        <div class="program-body">
                            <ul>
                                <li>Persiapan masuk SD</li>
                                <li>Pengenalan baca, tulis, hitung</li>
                                <li>Pengembangan karakter</li>
                                <li>Pembelajaran tematik</li>
                                <li>Kegiatan berbasis proyek</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="program-card">
                        <div class="program-header">
                            <div class="program-icon">
                                <i class="fas fa-palette"></i>
                            </div>
                            <h4>Ekstrakurikuler</h4>
                            <p>Program Tambahan</p>
                        </div>
                        <div class="program-body">
                            <ul>
                                <li>Berenang</li>
                                <li>Karate</li>
                                <li>Bahasa Inggris</li>
                                <li>Baca Tulis Qur'an</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Gallery Section -->
    <section id="galeri">
        <div class="container">
            <div class="section-title">
                <h2>Galeri Kegiatan</h2>
                <p>Dokumentasi momen berharga dan kegiatan seru di {{ $siteSetting->nama_sekolah }}</p>
            </div>
            <div class="row">
                @forelse($galleries as $item)
                    <div class="col-lg-4 col-md-6">
                        <div class="gallery-item" data-bs-toggle="modal" data-bs-target="#galleryModal"
                            data-title="{{ $item->judul }}"
                            data-description="{{ $item->deskripsi ?? 'Tidak ada deskripsi' }}"
                            data-type="{{ $item->tipe }}" data-path="{{ asset('storage/' . $item->file_path) }}">

                            @if ($item->tipe === 'foto')
                                <img src="{{ asset('storage/' . $item->file_path) }}" alt="{{ $item->judul }}"
                                    class="img-fluid">
                            @else
                                <div class="video-wrapper">
                                    <video src="{{ asset('storage/' . $item->file_path) }}" controls class="img-fluid"
                                        muted loop playsinline>
                                        Browser Anda tidak mendukung pemutaran video.
                                    </video>
                                </div>
                            @endif

                            <div class="gallery-overlay">
                                <i class="fas fa-search-plus"></i>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center">
                        <p>Belum ada galeri yang disetujui.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Gallery Preview Modal -->
    <div class="modal fade" id="galleryModal" tabindex="-1" aria-labelledby="galleryModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="galleryModalLabel">Preview</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <div id="modalMediaContainer"></div>
                    <p class="mt-3" id="modalDescription"></p>
                </div>
            </div>
        </div>
    </div>
    <!-- CTA Section -->

    @auth
        @if (Auth::user()->role === 'ortu')
            <section class="cta-section" id="pendaftaran">
                <div class="container">
                    <div class="cta-content">
                        <h2 id="tahun-ajaran">Formulir Pendaftaran</h2>
                        <p>Isi formulir pendaftaran untuk anak Anda.</p>
                        <a href="{{ Route('ortu.formulir.index') }}" class="btn-primary-custom">Isi Formulir</a>
                    </div>

                </div>
            </section>
        @elseif (in_array(Auth::user()->role, ['kepsek', 'guru']))
            <!-- Tidak ada CTA untuk Kepsek/Guru -->
            <!-- Kamu bisa menambahkan pesan atau elemen lain di sini jika diperlukan -->
        @endif
    @else
        <section class="cta-section" id="pendaftaran">
            <div class="container">
                <div class="cta-content">
                    <h2 id="tahun-ajaran">Daftar Sekarang</h2>
                    <p>Berikan kesempatan terbaik untuk masa depan anak Anda. Kuota terbatas!</p>
                    <a href="{{ Route('register') }}" class="btn-primary-custom">Daftar Online</a>
                </div>

            </div>
        </section>
    @endauth

    <!-- Testimonial Section -->
    <section class="testimonial-section">
        <div class="container">
            <div class="section-title">
                <h2>Apa Kata Mereka?</h2>
                <p>Testimoni dari orang tua siswa {{ $siteSetting->nama_sekolah }}</p>
            </div>

            @if ($testimonials->count() > 0)
                <div class="testimonial-slider-wrapper">
                    <div class="testimonial-slider">
                        @foreach ($testimonials as $index => $testimoni)
                            <div class="testimonial-card" data-index="{{ $index }}">
                                <div class="testimonial-header">
                                    <div class="testimonial-avatar">
                                        <i class="fas fa-user-circle"></i>
                                    </div>
                                    <div class="testimonial-info">
                                        <h5>{{ $testimoni->user->nama ?? 'Anonim' }}</h5>
                                        <p class="testimonial-role">Orang Tua Siswa</p>
                                    </div>
                                </div>
                                <div class="testimonial-body">
                                    <i class="fas fa-quote-left quote-icon"></i>
                                    <p>{{ $testimoni->isi }}</p>
                                </div>
                                <div class="testimonial-footer">
                                    <div class="testimonial-stars">
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    @if ($testimonials->count() > 1)
                        <div class="slider-controls">
                            <button class="slider-btn prev-btn">
                                <i class="fas fa-chevron-up"></i>
                            </button>
                            <button class="slider-btn next-btn">
                                <i class="fas fa-chevron-down"></i>
                            </button>
                        </div>
                    @endif
                </div>
            @else
                <div class="text-center">
                    <p>Belum ada testimoni yang ditampilkan.</p>
                </div>
            @endif
        </div>
    </section>
    <script>
        const tahunSekarang = new Date().getFullYear();
        const tahunDepan = tahunSekarang + 1;
        document.getElementById("tahun-ajaran").innerText =
            `Daftar Sekarang untuk Tahun Ajaran  ${tahunSekarang}/${tahunDepan}`;
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const galleryModal = document.getElementById('galleryModal');
            galleryModal.addEventListener('show.bs.modal', function(event) {
                const button = event.relatedTarget;
                const title = button.getAttribute('data-title');
                const description = button.getAttribute('data-description');
                const type = button.getAttribute('data-type');
                const path = button.getAttribute('data-path'); // <-- path ada di sini

                // 🔍 Tambahkan log di sini
                console.log('Jenis:', type);
                console.log('Path file:', path);
                console.log('Ekstensi:', path ? path.split('.').pop().toLowerCase() : 'tidak ada');

                let mediaHtml = '';
                if (type === 'foto') {
                    mediaHtml = `<img src="${path}" class="img-fluid" alt="${title}">`;
                } else if (type === 'video') {
                    // Coba cara paling sederhana dulu
                    mediaHtml =
                        `<video src="${path}" controls style="width:100%; max-height:70vh;"></video>`;
                }

                document.getElementById('modalMediaContainer').innerHTML = mediaHtml;
                document.getElementById('modalDescription').textContent = description;
                document.querySelector('.modal-title').textContent = title;
            });
        });
    </script>

    <script>
        // Testimonial Slider
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.testimonial-card');
            const prevBtn = document.querySelector('.prev-btn');
            const nextBtn = document.querySelector('.next-btn');

            if (cards.length === 0) return;

            let currentIndex = 0;

            function updateSlider() {
                cards.forEach((card, index) => {
                    card.classList.remove('active', 'prev', 'next');

                    if (index === currentIndex) {
                        card.classList.add('active');
                    } else if (index === (currentIndex - 1 + cards.length) % cards.length) {
                        card.classList.add('prev');
                    } else if (index === (currentIndex + 1) % cards.length) {
                        card.classList.add('next');
                    }
                });
            }

            function nextSlide() {
                currentIndex = (currentIndex + 1) % cards.length;
                updateSlider();
            }

            function prevSlide() {
                currentIndex = (currentIndex - 1 + cards.length) % cards.length;
                updateSlider();
            }

            if (prevBtn) prevBtn.addEventListener('click', prevSlide);
            if (nextBtn) nextBtn.addEventListener('click', nextSlide);

            // Auto slide every 5 seconds
            setInterval(nextSlide, 5000);

            // Initialize
            updateSlider();
        });
    </script>
@endsection
