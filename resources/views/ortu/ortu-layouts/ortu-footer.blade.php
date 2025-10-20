<!-- Footer -->
<footer class="dashboard-footer">
    <div class="footer-content">
        <div class="footer-text">
            © 2025 {{ $siteSetting->nama_sekolah }}. All rights reserved.
        </div>
        <div class="footer-links">
            <a href="{{ Route('profile') }}">Tentang Kami</a>
            <a href="#" data-bs-toggle="modal" data-bs-target="#kontakModal">Kontak</a>
            <a href="#" data-bs-toggle="modal" data-bs-target="#kebijakanPrivasiModal">Kebijakan Privasi</a>
        </div>
    </div>
</footer>

<!-- Modal Kontak -->
<div class="modal fade" id="kontakModal" tabindex="-1" aria-labelledby="kontakModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="kontakModalLabel">
                    <i class="fas fa-address-book"></i> Hubungi Kami
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="contact-info-container">
                    <div class="contact-header">
                        <h4>{{ $siteSetting->nama_sekolah }}</h4>
                        <p class="text-muted">Kami siap membantu Anda. Hubungi kami melalui salah satu kontak di bawah
                            ini.</p>
                    </div>

                    <div class="row g-4 mt-3">
                        <!-- Alamat -->
                        <div class="col-md-12">
                            <div class="contact-item">
                                <div class="contact-icon">
                                    <i class="fas fa-map-marker-alt"></i>
                                </div>
                                <div class="contact-details">
                                    <h6>Alamat</h6>
                                    <a href="{{ $siteSetting->peta_embed }}"
                                        target="_blank">{{ $siteSetting->alamat ?? 'Alamat belum tersedia' }}</a>
                                </div>
                            </div>
                        </div>

                        <!-- Email -->
                        <div class="col-md-6">
                            <div class="contact-item">
                                <div class="contact-icon">
                                    <i class="fas fa-envelope"></i>
                                </div>
                                <div class="contact-details">
                                    <h6>Email</h6>
                                    <a
                                        href="mailto:{{ $siteSetting->email }}">{{ $siteSetting->email ?? 'Email belum tersedia' }}</a>
                                </div>
                            </div>
                        </div>

                        <!-- Telepon -->
                        <div class="col-md-6">
                            <div class="contact-item">
                                <div class="contact-icon">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div class="contact-details">
                                    <h6>Telepon</h6>
                                    <a
                                        href="tel:{{ $siteSetting->telp }}">{{ $siteSetting->telp ?? 'Telepon belum tersedia' }}</a>
                                </div>
                            </div>
                        </div>

                        <!-- WhatsApp -->
                        <div class="col-md-6">
                            <div class="contact-item">
                                <div class="contact-icon whatsapp">
                                    <i class="fab fa-whatsapp"></i>
                                </div>
                                <div class="contact-details">
                                    <h6>WhatsApp</h6>
                                    @php
                                        $cleanNumber = preg_replace('/\D/', '', $siteSetting->whatsapp ?? '');
                                        if (substr($cleanNumber, 0, 1) === '0') {
                                            $cleanNumber = '62' . substr($cleanNumber, 1);
                                        }
                                    @endphp
                                    <a href="https://wa.me/{{ $cleanNumber }}" target="_blank">
                                        {{ $siteSetting->whatsapp ?? 'WhatsApp belum tersedia' }}
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Jam Operasional -->
                        <div class="col-md-6">
                            <div class="contact-item">
                                <div class="contact-icon">
                                    <i class="fas fa-clock"></i>
                                </div>
                                <div class="contact-details">
                                    <h6>Jam Operasional</h6>
                                    <p>{{ $siteSetting->jam_operasional }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Social Media -->
                    <div class="social-media-section mt-4">
                        <h6 class="mb-3">Ikuti Kami di Media Sosial</h6>
                        <div class="social-links">
                            <a href="{{ $siteSetting->instagram }}" target="_blank" class="social-link instagram">
                                <i class="fab fa-instagram"></i>
                            </a>
                            <a href="{{ $siteSetting->youtube }}" target="_blank" class="social-link youtube">
                                <i class="fab fa-youtube"></i>
                            </a>
                            @if ($siteSetting->tiktok)
                                <a href="{{ $siteSetting->tiktok }}" target="_blank"
                                    class="social-link social-link-tiktok">
                                    <i class="fab fa-tiktok"></i>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times"></i> Tutup
                </button>
                @if ($siteSetting->whatsapp)
                    <a href="https://wa.me/{{ $cleanNumber }}" target="_blank" class="btn btn-success">
                        <i class="fab fa-whatsapp"></i> Chat WhatsApp
                    </a>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Modal Kebijakan Privasi -->
<div class="modal fade" id="kebijakanPrivasiModal" tabindex="-1" aria-labelledby="kebijakanPrivasiModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="kebijakanPrivasiModalLabel">
                    <i class="fas fa-shield-alt"></i> Kebijakan Privasi
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="privacy-policy-content">
                    <div class="policy-section">
                        <h6><i class="fas fa-info-circle"></i> Pendahuluan</h6>
                        <p>{{ $siteSetting->nama_sekolah }} berkomitmen untuk melindungi privasi Anda. Kebijakan
                            Privasi ini menjelaskan bagaimana kami mengumpulkan, menggunakan, dan melindungi informasi
                            pribadi Anda.</p>
                    </div>

                    <div class="policy-section">
                        <h6><i class="fas fa-database"></i> Informasi yang Kami Kumpulkan</h6>
                        <p>Kami mengumpulkan informasi yang Anda berikan secara langsung kepada kami, termasuk:</p>
                        <ul>
                            <li>Data pribadi siswa (nama, NIK, tanggal lahir, jenis kelamin)</li>
                            <li>Data orang tua/wali (nama, pekerjaan, pendidikan, kontak)</li>
                            <li>Informasi kesehatan dasar (tinggi badan, berat badan, golongan darah)</li>
                            <li>Dokumen pendukung (akta kelahiran, kartu keluarga, foto)</li>
                            <li>Informasi akun (email, password terenkripsi)</li>
                        </ul>
                    </div>

                    <div class="policy-section">
                        <h6><i class="fas fa-cogs"></i> Bagaimana Kami Menggunakan Informasi</h6>
                        <p>Informasi yang kami kumpulkan digunakan untuk:</p>
                        <ul>
                            <li>Memproses pendaftaran siswa baru</li>
                            <li>Mengelola administrasi sekolah</li>
                            <li>Komunikasi dengan orang tua/wali</li>
                            <li>Meningkatkan kualitas layanan pendidikan</li>
                            <li>Memenuhi kewajiban hukum dan regulasi</li>
                        </ul>
                    </div>

                    <div class="policy-section">
                        <h6><i class="fas fa-lock"></i> Keamanan Data</h6>
                        <p>Kami mengambil langkah-langkah keamanan yang wajar untuk melindungi informasi pribadi Anda
                            dari akses tidak sah, termasuk:</p>
                        <ul>
                            <li>Enkripsi data sensitif</li>
                            <li>Akses terbatas hanya untuk staf yang berwenang</li>
                            <li>Sistem autentikasi yang aman</li>
                            <li>Backup data secara berkala</li>
                            <li>Monitoring keamanan sistem</li>
                        </ul>
                    </div>

                    <div class="policy-section">
                        <h6><i class="fas fa-share-alt"></i> Pembagian Informasi</h6>
                        <p>Kami tidak akan menjual, menyewakan, atau membagikan informasi pribadi Anda kepada pihak
                            ketiga, kecuali:</p>
                        <ul>
                            <li>Dengan izin Anda</li>
                            <li>Untuk memenuhi persyaratan hukum</li>
                            <li>Kepada vendor layanan yang membantu operasional kami (dengan perjanjian kerahasiaan)
                            </li>
                        </ul>
                    </div>

                    <div class="policy-section">
                        <h6><i class="fas fa-user-shield"></i> Hak Anda</h6>
                        <p>Anda memiliki hak untuk:</p>
                        <ul>
                            <li>Mengakses informasi pribadi Anda</li>
                            <li>Memperbarui atau memperbaiki data yang tidak akurat</li>
                            <li>Meminta penghapusan data (dengan ketentuan tertentu)</li>
                            <li>Menarik persetujuan penggunaan data</li>
                            <li>Mengajukan keluhan terkait penggunaan data</li>
                        </ul>
                    </div>

                    <div class="policy-section">
                        <h6><i class="fas fa-cookie-bite"></i> Cookies dan Teknologi Pelacakan</h6>
                        <p>Kami menggunakan cookies untuk meningkatkan pengalaman pengguna. Cookies adalah file kecil
                            yang disimpan di perangkat Anda. Anda dapat mengatur browser Anda untuk menolak cookies,
                            namun beberapa fitur mungkin tidak berfungsi dengan baik.</p>
                    </div>

                    <div class="policy-section">
                        <h6><i class="fas fa-child"></i> Privasi Anak</h6>
                        <p>Kami sangat serius dalam melindungi privasi anak-anak. Kami tidak dengan sengaja mengumpulkan
                            informasi pribadi dari anak di bawah 13 tahun tanpa persetujuan orang tua/wali.</p>
                    </div>

                    <div class="policy-section">
                        <h6><i class="fas fa-sync-alt"></i> Perubahan Kebijakan</h6>
                        <p>Kami dapat memperbarui Kebijakan Privasi ini dari waktu ke waktu. Perubahan akan
                            diberitahukan melalui website atau email. Tanggal pembaruan terakhir akan ditampilkan di
                            bagian atas kebijakan.</p>
                    </div>

                    <div class="policy-section">
                        <h6><i class="fas fa-envelope"></i> Hubungi Kami</h6>
                        <p>Jika Anda memiliki pertanyaan tentang Kebijakan Privasi ini, silakan hubungi kami:</p>
                        <ul class="list-unstyled">
                            <li><i class="fas fa-envelope text-primary"></i> Email:
                                {{ $siteSetting->email ?? 'Email tidak tersedia' }}</li>
                            <li><i class="fas fa-phone text-primary"></i> Telepon:
                                {{ $siteSetting->telp ?? 'Telepon tidak tersedia' }}</li>
                            <li><i class="fab fa-whatsapp text-success"></i> WhatsApp:
                                {{ $siteSetting->whatsapp ?? 'WhatsApp tidak tersedia' }}</li>
                        </ul>
                    </div>

                    <div class="policy-footer">
                        <p class="text-muted mb-0">
                            <small>Terakhir diperbarui: {{ date('d F Y') }}</small>
                        </p>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times"></i> Tutup
                </button>
            </div>
        </div>
    </div>
</div>

<style>
    /* Modal Kontak Styles */
    .contact-info-container {
        padding: 10px;
    }

    .contact-header h4 {
        color: var(--dark-gray);
        font-weight: 700;
        margin-bottom: 10px;
    }

    .contact-item {
        display: flex;
        align-items: flex-start;
        gap: 15px;
        padding: 20px;
        background: #f8f9fa;
        border-radius: 12px;
        transition: all 0.3s ease;
        height: 100%;
    }

    .contact-item:hover {
        background: #e9ecef;
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }

    .contact-icon {
        width: 50px;
        height: 50px;
        background: linear-gradient(135deg, var(--blue), var(--purple));
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.5rem;
        flex-shrink: 0;
    }

    .contact-icon.whatsapp {
        background: linear-gradient(135deg, #25D366, #128C7E);
    }

    .contact-details h6 {
        font-weight: 600;
        color: var(--dark-gray);
        margin-bottom: 8px;
        font-size: 0.95rem;
    }

    .contact-details p,
    .contact-details a {
        color: #666;
        margin-bottom: 5px;
        font-size: 0.9rem;
    }

    .contact-details a {
        text-decoration: none;
        transition: color 0.3s ease;
    }

    .contact-details a:hover {
        color: var(--blue);
    }

    .social-media-section {
        border-top: 2px solid #e9ecef;
        padding-top: 20px;
    }

    .social-media-section h6 {
        font-weight: 600;
        color: var(--dark-gray);
    }

    .social-links {
        display: flex;
        gap: 15px;
        flex-wrap: wrap;
    }

    .social-link {
        width: 45px;
        height: 45px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.2rem;
        transition: all 0.3s ease;
        text-decoration: none;
    }

    .social-link:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
    }

    .social-link.facebook {
        background: #1877f2;
    }

    .social-link.instagram {
        background: linear-gradient(45deg, #f09433, #e6683c, #dc2743, #cc2366, #bc1888);
    }

    .social-link.twitter {
        background: #1da1f2;
    }

    .social-link.youtube {
        background: #ff0000;
    }

    /* Gaya umum untuk link sosial media (jika belum ada) */
    .social-link {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        /* Atau ukuran yang kamu inginkan */
        height: 40px;
        /* Atau ukuran yang kamu inginkan */
        border-radius: 50%;
        /* Membuatnya bulat */
        text-decoration: none;
        color: #ffffff;
        /* Warna ikon default (putih) */
        font-size: 1.2rem;
        /* Ukuran ikon */
        margin: 0 5px;
        /* Jarak antar link */
        transition: background-color 0.3s ease;
        /* Animasi perubahan warna */
    }

    /* Gaya khusus untuk link TikTok */
    .social-link-tiktok {
        background-color: #000000;
        /* Warna latar belakang hitam khas TikTok */
        /* border: 1px solid #000000; /* Opsional: border jika diperlukan */
    }

    /* Gaya saat hover (opsional) */
    .social-link-tiktok:hover {
        background-color: #252525;
        /* Sedikit lebih terang saat hover */
        /* Atau gunakan warna yang berbeda jika diinginkan */
        opacity: 0.9;
        /* Sedikit efek transparansi saat hover */
    }

    /* Pastikan ikon tetap berwarna putih */
    .social-link-tiktok i {
        color: #ffffff;
    }

    /* Modal Kebijakan Privasi Styles */
    .privacy-policy-content {
        padding: 10px;
    }

    .policy-section {
        margin-bottom: 25px;
        padding-bottom: 20px;
        border-bottom: 1px solid #e9ecef;
    }

    .policy-section:last-of-type {
        border-bottom: none;
    }

    .policy-section h6 {
        font-weight: 700;
        color: var(--dark-gray);
        margin-bottom: 15px;
        font-size: 1.1rem;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .policy-section h6 i {
        color: var(--blue);
    }

    .policy-section p {
        color: #666;
        line-height: 1.8;
        margin-bottom: 12px;
    }

    .policy-section ul {
        color: #666;
        line-height: 1.8;
        padding-left: 20px;
    }

    .policy-section ul li {
        margin-bottom: 8px;
    }

    .policy-footer {
        margin-top: 30px;
        padding-top: 20px;
        border-top: 2px solid #e9ecef;
        text-align: center;
    }

    /* Modal Custom Styles */
    .modal-header {
        background: linear-gradient(135deg, var(--blue), var(--purple));
        color: white;
        border-bottom: none;
    }

    .modal-header .modal-title {
        display: flex;
        align-items: center;
        gap: 10px;
        font-weight: 700;
    }

    .modal-header .btn-close {
        filter: brightness(0) invert(1);
    }

    .modal-footer {
        border-top: 2px solid #e9ecef;
    }

    /* Responsive */
    @media (max-width: 767px) {
        .contact-item {
            padding: 15px;
        }

        .contact-icon {
            width: 40px;
            height: 40px;
            font-size: 1.2rem;
        }

        .social-link {
            width: 40px;
            height: 40px;
            font-size: 1rem;
        }
    }
</style>
