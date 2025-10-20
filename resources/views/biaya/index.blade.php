@extends('layouts.app')
@section('title', 'Biaya Pendidikan - ' . $siteSetting->nama_sekolah)

@section('css')
    <link rel="stylesheet" href="{{ asset('css/biaya-pendidikan.css') }}">
@endsection

@section('body')
    <!-- Header Section -->
    <section class="biaya-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-10 mx-auto text-center">
                    <h1>Biaya Pendidikan KB & TK</h1>
                    <p>Informasi lengkap biaya pendidikan untuk tahun ajaran {{ date('Y') }}/{{ date('Y') + 1 }}</p>

                    <div class="header-info-cards">
                        <div class="info-card">
                            <i class="fas fa-graduation-cap"></i>
                            <h4>3 Program</h4>
                            <p>KB, TK A, TK B</p>
                        </div>
                        <div class="info-card">
                            <i class="fas fa-money-bill-wave"></i>
                            <h4>Transparan</h4>
                            <p>Tanpa Biaya Tersembunyi</p>
                        </div>
                        <div class="info-card">
                            <i class="fas fa-hand-holding-usd"></i>
                            <h4>Terjangkau</h4>
                            <p>Cicilan Tersedia</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Biaya Content Section -->
    <section class="biaya-content-section">
        <div class="container">
            <!-- Tab Navigation -->
            <div class="tab-navigation">
                <button class="tab-btn active" data-tab="kb">
                    <i class="fas fa-baby"></i>
                    Kelompok Bermain (KB)
                </button>
                <button class="tab-btn" data-tab="tk-a">
                    <i class="fas fa-child"></i>
                    TK A
                </button>
                <button class="tab-btn" data-tab="tk-b">
                    <i class="fas fa-user-graduate"></i>
                    TK B
                </button>
            </div>

            <!-- KB Tab Content -->
            <div class="tab-content active" id="kb-content">
                <div class="biaya-card">
                    <div class="card-header-biaya">
                        <span class="program-badge-large badge-kb">Kelompok Bermain</span>
                        <h2>Biaya Pendidikan KB</h2>
                        <p>Rincian biaya untuk Kelompok Bermain (usia 3-4 tahun)</p>
                    </div>

                    <div class="biaya-items">
                        @php
                            $totalKB = 0;
                            $biayaKB = $biayaData->where('program', 'kb');
                        @endphp

                        @foreach ($biayaKB as $biaya)
                            @php
                                $totalKB += $biaya->nominal;
                                $jenisClass = str_replace('_', '-', $biaya->jenis_biaya);
                            @endphp
                            <div class="biaya-item {{ $jenisClass }}">
                                <div class="biaya-label">
                                    <div class="biaya-icon {{ $jenisClass }}">
                                        <i class="fas fa-{{ $icons[$biaya->jenis_biaya] }}"></i>
                                    </div>
                                    <div class="biaya-label-text">
                                        <h4>{{ $labels[$biaya->jenis_biaya] }}</h4>
                                        <p>{{ $descriptions[$biaya->jenis_biaya] }}</p>
                                    </div>
                                </div>
                                <div class="biaya-nominal">
                                    Rp {{ number_format($biaya->nominal, 0, ',', '.') }}
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="biaya-total">
                        <div class="total-label">
                            <i class="fas fa-calculator"></i>
                            <div>
                                <h3>Total Biaya Pendidikan</h3>
                                <p>Kelompok Bermain (KB)</p>
                            </div>
                        </div>
                        <div class="total-nominal">
                            Rp {{ number_format($totalKB, 0, ',', '.') }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- TK A Tab Content -->
            <div class="tab-content" id="tk-a-content">
                <div class="biaya-card">
                    <div class="card-header-biaya">
                        <span class="program-badge-large badge-tk-a">Taman Kanak-Kanak A</span>
                        <h2>Biaya Pendidikan TK A</h2>
                        <p>Rincian biaya untuk Taman Kanak-Kanak A (usia 4-5 tahun)</p>
                    </div>

                    <div class="biaya-items">
                        @php
                            $totalTKA = 0;
                            $biayaTKA = $biayaData->where('program', 'tk_a');
                        @endphp

                        @foreach ($biayaTKA as $biaya)
                            @php
                                $totalTKA += $biaya->nominal;
                                $jenisClass = str_replace('_', '-', $biaya->jenis_biaya);
                            @endphp
                            <div class="biaya-item {{ $jenisClass }}">
                                <div class="biaya-label">
                                    <div class="biaya-icon {{ $jenisClass }}">
                                        <i class="fas fa-{{ $icons[$biaya->jenis_biaya] }}"></i>
                                    </div>
                                    <div class="biaya-label-text">
                                        <h4>{{ $labels[$biaya->jenis_biaya] }}</h4>
                                        <p>{{ $descriptions[$biaya->jenis_biaya] }}</p>
                                    </div>
                                </div>
                                <div class="biaya-nominal">
                                    Rp {{ number_format($biaya->nominal, 0, ',', '.') }}
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="biaya-total">
                        <div class="total-label">
                            <i class="fas fa-calculator"></i>
                            <div>
                                <h3>Total Biaya Pendidikan</h3>
                                <p>Taman Kanak-Kanak A</p>
                            </div>
                        </div>
                        <div class="total-nominal">
                            Rp {{ number_format($totalTKA, 0, ',', '.') }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- TK B Tab Content -->
            <div class="tab-content" id="tk-b-content">
                <div class="biaya-card">
                    <div class="card-header-biaya">
                        <span class="program-badge-large badge-tk-b">Taman Kanak-Kanak B</span>
                        <h2>Biaya Pendidikan TK B</h2>
                        <p>Rincian biaya untuk Taman Kanak-Kanak B (usia 5-6 tahun)</p>
                    </div>

                    <div class="biaya-items">
                        @php
                            $totalTKB = 0;
                            $biayaTKB = $biayaData->where('program', 'tk_b');
                        @endphp

                        @foreach ($biayaTKB as $biaya)
                            @php
                                $totalTKB += $biaya->nominal;
                                $jenisClass = str_replace('_', '-', $biaya->jenis_biaya);
                            @endphp
                            <div class="biaya-item {{ $jenisClass }}">
                                <div class="biaya-label">
                                    <div class="biaya-icon {{ $jenisClass }}">
                                        <i class="fas fa-{{ $icons[$biaya->jenis_biaya] }}"></i>
                                    </div>
                                    <div class="biaya-label-text">
                                        <h4>{{ $labels[$biaya->jenis_biaya] }}</h4>
                                        <p>{{ $descriptions[$biaya->jenis_biaya] }}</p>
                                    </div>
                                </div>
                                <div class="biaya-nominal">
                                    Rp {{ number_format($biaya->nominal, 0, ',', '.') }}
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="biaya-total">
                        <div class="total-label">
                            <i class="fas fa-calculator"></i>
                            <div>
                                <h3>Total Biaya Pendidikan</h3>
                                <p>Taman Kanak-Kanak B</p>
                            </div>
                        </div>
                        <div class="total-nominal">
                            Rp {{ number_format($totalTKB, 0, ',', '.') }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Notes Section -->
            <div class="biaya-notes">
                <h4>
                    <i class="fas fa-info-circle"></i>
                    Catatan Penting
                </h4>
                <ul>
                    <li>
                        <i class="fas fa-check-circle"></i>
                        Biaya di atas adalah untuk satu tahun ajaran penuh
                    </li>
                    <li>
                        <i class="fas fa-check-circle"></i>
                        SPP dapat dibayar per bulan atau per semester
                    </li>
                    <li>
                        <i class="fas fa-check-circle"></i>
                        Tersedia program cicilan untuk uang pangkal (bebas bunga)
                    </li>
                    <li>
                        <i class="fas fa-check-circle"></i>
                        Biaya sudah termasuk fasilitas pembelajaran dan kegiatan rutin
                    </li>
                    <li>
                        <i class="fas fa-check-circle"></i>
                        Seragam sudah termasuk seragam harian, olahraga, dan batik
                    </li>
                    <li>
                        <i class="fas fa-check-circle"></i>
                        Potongan khusus untuk pendaftaran lebih awal (early bird)
                    </li>
                </ul>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    @auth
        @if (Auth::user()->role === 'ortu')
            <section class="biaya-cta-section">
                <div class="container">
                    <div class="cta-card">
                        <h2>Siap Mendaftar?</h2>
                        <p>Daftarkan putra-putri Anda sekarang dan dapatkan pendidikan terbaik!</p>
                        <div class="cta-buttons">
                            <!-- Tombol untuk Ortu -->
                            <a href="{{ route('ortu.formulir.index') }}" class="cta-btn cta-btn-primary">
                                <i class="fas fa-edit"></i>
                                Isi Formulir
                            </a>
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
                            <a href="https://wa.me/{{ $cleanNumber }}" target="_blank" class="cta-btn cta-btn-secondary">
                                <i class="fab fa-whatsapp"></i>
                                Hubungi Kami
                            </a>
                        </div>
                    </div>
                </div>
            </section>
        @elseif (in_array(Auth::user()->role, ['kepsek', 'guru']))
            <!-- Tidak ada tombol untuk Kepsek/Guru -->
            <!-- Kamu bisa menambahkan pesan atau elemen lain di sini jika diperlukan -->
        @endif
    @else
        <section class="biaya-cta-section">
            <div class="container">
                <div class="cta-card">
                    <h2>Siap Mendaftar?</h2>
                    <p>Daftarkan putra-putri Anda sekarang dan dapatkan pendidikan terbaik!</p>
                    <div class="cta-buttons">
                        <!-- Tombol untuk Guest -->
                        <a href="{{ route('login') }}" class="cta-btn cta-btn-primary">
                            <i class="fas fa-edit"></i>
                            Daftar Sekarang
                        </a>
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
                        <a href="https://wa.me/{{ $cleanNumber }}" target="_blank" class="cta-btn cta-btn-secondary">
                            <i class="fab fa-whatsapp"></i>
                            Hubungi Kami
                        </a>
                    </div>
                </div>
            </div>
        </section>
    @endauth
@endsection

@section('scripts')
    <script>
        // Tab functionality
        const tabButtons = document.querySelectorAll('.tab-btn');
        const tabContents = document.querySelectorAll('.tab-content');

        tabButtons.forEach(button => {
            button.addEventListener('click', function() {
                const targetTab = this.dataset.tab;

                // Remove active class from all buttons and contents
                tabButtons.forEach(btn => btn.classList.remove('active'));
                tabContents.forEach(content => content.classList.remove('active'));

                // Add active class to clicked button and corresponding content
                this.classList.add('active');
                document.getElementById(`${targetTab}-content`).classList.add('active');

                // Smooth scroll to content
                document.querySelector('.biaya-content-section').scrollIntoView({
                    behavior: 'smooth',
                    block: 'nearest'
                });
            });
        });
    </script>
@endsection
