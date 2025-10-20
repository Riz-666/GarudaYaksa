@extends('layouts.app')
@section('title', 'Formulir Pendaftaran | ' . $siteSetting->nama_sekolah)

@section('css')
    <link rel="stylesheet" href="{{ asset('css/formulir-pendaftaran.css') }}">
@endsection

@section('body')
    <!-- Header Section -->
    <section class="formulir-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-10 mx-auto text-center">
                    <h1>Formulir Pendaftaran Siswa Baru</h1>
                    <p>Panduan lengkap proses pendaftaran untuk tahun ajaran {{ date('Y') }}/{{ date('Y') + 1 }}</p>

                    <div class="header-info-cards">
                        <div class="info-card">
                            <i class="fas fa-clock"></i>
                            <h4>Cepat</h4>
                            <p>Proses 15 Menit</p>
                        </div>
                        <div class="info-card">
                            <i class="fas fa-shield-alt"></i>
                            <h4>Aman</h4>
                            <p>Data Terenkripsi</p>
                        </div>
                        <div class="info-card">
                            <i class="fas fa-mobile-alt"></i>
                            <h4>Mudah</h4>
                            <p>Dari Mana Saja</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Step Process Section -->
    <section class="step-process-section">
        <div class="container">
            <div class="section-header text-center">
                <h2>Langkah Pendaftaran</h2>
                <p>Ikuti 4 langkah mudah untuk mendaftarkan putra-putri Anda</p>
            </div>

            <div class="steps-container">
                <div class="step-item">
                    <div class="step-number">1</div>
                    <div class="step-icon">
                        <i class="fas fa-user-plus"></i>
                    </div>
                    <h3>Buat Akun</h3>
                    <p>Daftar dan buat akun dengan email dan password Anda</p>
                </div>

                <div class="step-arrow">
                    <i class="fas fa-arrow-right"></i>
                </div>

                <div class="step-item">
                    <div class="step-number">2</div>
                    <div class="step-icon">
                        <i class="fas fa-edit"></i>
                    </div>
                    <h3>Isi Formulir</h3>
                    <p>Lengkapi data siswa dan orang tua dengan benar</p>
                </div>

                <div class="step-arrow">
                    <i class="fas fa-arrow-right"></i>
                </div>

                <div class="step-item">
                    <div class="step-number">3</div>
                    <div class="step-icon">
                        <i class="fas fa-file-upload"></i>
                    </div>
                    <h3>Upload Dokumen</h3>
                    <p>Unggah dokumen pendukung yang diperlukan</p>
                </div>

                <div class="step-arrow">
                    <i class="fas fa-arrow-right"></i>
                </div>

                <div class="step-item">
                    <div class="step-number">4</div>
                    <div class="step-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <h3>Submit</h3>
                    <p>Kirim pendaftaran dan tunggu konfirmasi</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Requirements Section -->
    <section class="requirements-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 mb-4">
                    <div class="requirement-card">
                        <div class="requirement-header">
                            <i class="fas fa-clipboard-list"></i>
                            <h3>Data Yang Diperlukan</h3>
                        </div>
                        <ul class="requirement-list">
                            <li>
                                <i class="fas fa-check"></i>
                                <div>
                                    <strong>Data Siswa</strong>
                                    <p>Nama lengkap, NIK, tempat tanggal lahir, jenis kelamin</p>
                                </div>
                            </li>
                            <li>
                                <i class="fas fa-check"></i>
                                <div>
                                    <strong>Data Orang Tua</strong>
                                    <p>Nama, pekerjaan, pendidikan, penghasilan ayah dan ibu</p>
                                </div>
                            </li>
                            <li>
                                <i class="fas fa-check"></i>
                                <div>
                                    <strong>Data Kesehatan</strong>
                                    <p>Tinggi badan, berat badan, golongan darah</p>
                                </div>
                            </li>
                            <li>
                                <i class="fas fa-check"></i>
                                <div>
                                    <strong>Kontak Darurat</strong>
                                    <p>Nomor HP orang tua dan kontak darurat</p>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="col-lg-6 mb-4">
                    <div class="requirement-card">
                        <div class="requirement-header">
                            <i class="fas fa-file-alt"></i>
                            <h3>Dokumen Pendukung</h3>
                        </div>
                        <ul class="requirement-list">
                            <li>
                                <i class="fas fa-check"></i>
                                <div>
                                    <strong>Akta Kelahiran</strong>
                                    <p>Scan atau foto akta kelahiran anak (PDF/JPG)</p>
                                </div>
                            </li>
                            <li>
                                <i class="fas fa-check"></i>
                                <div>
                                    <strong>Kartu Keluarga</strong>
                                    <p>Scan atau foto kartu keluarga (PDF/JPG)</p>
                                </div>
                            </li>
                            <li>
                                <i class="fas fa-check"></i>
                                <div>
                                    <strong>Foto Siswa</strong>
                                    <p>Pas foto terbaru ukuran 3x4 (JPG/PNG)</p>
                                </div>
                            </li>
                            <li>
                                <i class="fas fa-check"></i>
                                <div>
                                    <strong>KTP Orang Tua</strong>
                                    <p>Scan KTP ayah dan ibu (PDF/JPG)</p>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Program Selection Section -->
    <section class="program-section">
        <div class="container">
            <div class="section-header text-center">
                <h2>Pilihan Program</h2>
                <p>Pilih program yang sesuai dengan usia anak Anda</p>
            </div>

            <div class="row">
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="program-card">
                        <div class="program-icon kb-a">
                            <i class="fas fa-baby"></i>
                        </div>
                        <h4>KB A</h4>
                        <p class="age">Usia 2-3 Tahun</p>
                        <p>Kelompok Bermain A untuk anak usia dini dengan program stimulasi dan sosialisasi</p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="program-card">
                        <div class="program-icon kb-b">
                            <i class="fas fa-child"></i>
                        </div>
                        <h4>KB B</h4>
                        <p class="age">Usia 3-4 Tahun</p>
                        <p>Kelompok Bermain B dengan fokus pada perkembangan motorik dan kognitif</p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="program-card">
                        <div class="program-icon tk-a">
                            <i class="fas fa-user-graduate"></i>
                        </div>
                        <h4>TK A</h4>
                        <p class="age">Usia 4-5 Tahun</p>
                        <p>Taman Kanak-Kanak A dengan kurikulum persiapan pembelajaran dasar</p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="program-card">
                        <div class="program-icon tk-b">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                        <h4>TK B</h4>
                        <p class="age">Usia 5-6 Tahun</p>
                        <p>Taman Kanak-Kanak B sebagai persiapan masuk Sekolah Dasar</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Notes Section -->
    <section class="notes-section">
        <div class="container">
            <div class="notes-card">
                <h4>
                    <i class="fas fa-info-circle"></i>
                    Catatan Penting
                </h4>
                <ul>
                    <li>
                        <i class="fas fa-check-circle"></i>
                        Pastikan semua data yang diisi adalah benar dan sesuai dengan dokumen resmi
                    </li>
                    <li>
                        <i class="fas fa-check-circle"></i>
                        File dokumen yang diupload maksimal 2MB dengan format PDF, JPG, atau PNG
                    </li>
                    <li>
                        <i class="fas fa-check-circle"></i>
                        Proses verifikasi pendaftaran memakan waktu 1-3 hari kerja
                    </li>
                    <li>
                        <i class="fas fa-check-circle"></i>
                        Anda akan menerima notifikasi melalui email setelah pendaftaran diverifikasi
                    </li>
                    <li>
                        <i class="fas fa-check-circle"></i>
                        Pendaftaran yang sudah disubmit tidak dapat dibatalkan
                    </li>
                    <li>
                        <i class="fas fa-check-circle"></i>
                        Hubungi admin jika mengalami kendala dalam proses pendaftaran
                    </li>
                </ul>
            </div>
        </div>
    </section>

    @if (!Auth::check())
        <!-- CTA Section for Guests -->
        <section class="formulir-cta-section">
            <div class="container">
                <div class="cta-card">
                    <h2>Siap Memulai Pendaftaran?</h2>
                    <p>Daftar sekarang dan bergabung bersama keluarga besar kami!</p>
                    <div class="cta-buttons">
                        <a href="{{ route('register') }}" class="cta-btn cta-btn-primary">
                            <i class="fas fa-user-plus"></i>
                            Daftar Akun Baru
                        </a>
                        <a href="{{ route('login') }}" class="cta-btn cta-btn-secondary">
                            <i class="fas fa-sign-in-alt"></i>
                            Sudah Punya Akun? Login
                        </a>
                    </div>
                    <div class="cta-help">
                        <p>Butuh bantuan?</p>
                        @php
                            $cleanNumber = preg_replace('/\D/', '', $siteSetting->whatsapp);
                            if (substr($cleanNumber, 0, 1) === '0') {
                                $cleanNumber = '62' . substr($cleanNumber, 1);
                            }
                        @endphp
                        <a href="https://wa.me/{{ $cleanNumber }}" target="_blank" class="whatsapp-link">
                            <i class="fab fa-whatsapp"></i>
                            Hubungi Kami via WhatsApp
                        </a>
                    </div>
                </div>
            </div>
        </section>
    @endif

    @if (Auth::check() && Auth::user()->role == 'ortu')
        <!-- CTA Section for Logged-in 'ortu' -->
        <section class="formulir-cta-section">
            <div class="container">
                <div class="cta-card">
                    <h2>Selamat Datang, {{ Auth::user()->nama }}!</h2> <!-- Judul berbeda -->
                    <p>Lanjutkan proses pendaftaran anak Anda.</p> <!-- Deskripsi berbeda -->
                    <div class="cta-buttons">
                        <a href="{{ route('ortu.formulir.index') }}" class="cta-btn cta-btn-primary">
                            <!-- Link aksi berbeda -->
                            <i class="fas fa-edit"></i> <!-- Ikon aksi berbeda -->
                            Isi Formulir Pendaftaran
                        </a>
                        <a href="{{ route('ortu.status') }}" class="cta-btn cta-btn-secondary">
                            <!-- Link aksi kedua -->
                            <i class="fas fa-info-circle"></i> <!-- Ikon aksi kedua berbeda -->
                            Cek Status Pendaftaran
                        </a>
                    </div>
                    <div class="cta-help">
                        <p>Butuh bantuan?</p>
                        @php
                            $cleanNumber = preg_replace('/\D/', '', $siteSetting->whatsapp);
                            if (substr($cleanNumber, 0, 1) === '0') {
                                $cleanNumber = '62' . substr($cleanNumber, 1);
                            }
                        @endphp
                        <a href="https://wa.me/{{ $cleanNumber }}" target="_blank" class="whatsapp-link">
                            <i class="fab fa-whatsapp"></i>
                            Hubungi Kami via WhatsApp
                        </a>
                    </div>
                </div>
            </div>
        </section>
    @endif
@endsection

@section('scripts')
    <script>
        // Smooth scroll animation
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Animate on scroll
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        document.querySelectorAll('.step-item, .program-card, .requirement-card').forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(30px)';
            el.style.transition = 'all 0.6s ease';
            observer.observe(el);
        });
    </script>
@endsection
