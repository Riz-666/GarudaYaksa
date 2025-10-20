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
                        <p class="text-muted">Kami siap membantu Anda. Hubungi kami melalui salah satu kontak di bawah ini.</p>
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
                                    <p>{{ $siteSetting->alamat ?? 'Alamat belum tersedia' }}</p>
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
                                    <a href="mailto:{{ $siteSetting->email }}">{{ $siteSetting->email ?? 'Email belum tersedia' }}</a>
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
                                    <a href="tel:{{ $siteSetting->telp }}">{{ $siteSetting->telepon ?? 'Telepon belum tersedia' }}</a>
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
                                    <p>Senin - Jumat: 07:00 - 15:00</p>
                                    <p class="mb-0">Sabtu: 07:00 - 12:00</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Social Media -->
                    @if($siteSetting->facebook || $siteSetting->instagram || $siteSetting->twitter || $siteSetting->youtube)
                    <div class="social-media-section mt-4">
                        <h6 class="mb-3">Ikuti Kami di Media Sosial</h6>
                        <div class="social-links">
                            @if($siteSetting->facebook)
                            <a href="{{ $siteSetting->facebook }}" target="_blank" class="social-link facebook">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            @endif
                            @if($siteSetting->instagram)
                            <a href="{{ $siteSetting->instagram }}" target="_blank" class="social-link instagram">
                                <i class="fab fa-instagram"></i>
                            </a>
                            @endif
                            @if($siteSetting->twitter)
                            <a href="{{ $siteSetting->twitter }}" target="_blank" class="social-link twitter">
                                <i class="fab fa-twitter"></i>
                            </a>
                            @endif
                            @if($siteSetting->youtube)
                            <a href="{{ $siteSetting->youtube }}" target="_blank" class="social-link youtube">
                                <i class="fab fa-youtube"></i>
                            </a>
                            @endif
                        </div>
                    </div>
                    @endif
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times"></i> Tutup
                </button>
                @if($siteSetting->whatsapp)
                <a href="https://wa.me/{{ $cleanNumber }}" target="_blank" class="btn btn-success">
                    <i class="fab fa-whatsapp"></i> Chat WhatsApp
                </a>
                @endif
            </div>
        </div>
    </div>
</div>
<!-- Modal Kebijakan Privasi untuk Kepala Sekolah -->
<div class="modal fade" id="kebijakanPrivasiModal" tabindex="-1" aria-labelledby="kebijakanPrivasiModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="kebijakanPrivasiModalLabel">
                    <i class="fas fa-shield-alt"></i> Kebijakan Privasi - Portal Kepala Sekolah
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="privacy-policy-content">
                    <div class="policy-section">
                        <h6><i class="fas fa-info-circle"></i> Pendahuluan</h6>
                        <p>Sebagai Kepala Sekolah {{ $siteSetting->nama_sekolah }}, Anda memiliki akses penuh ke sistem manajemen sekolah. Kebijakan Privasi ini menjelaskan tanggung jawab tertinggi Anda dalam mengelola seluruh data dan sistem yang ada.</p>
                    </div>

                    <div class="policy-section">
                        <h6><i class="fas fa-crown"></i> Akses dan Wewenang Penuh</h6>
                        <p>Sebagai administrator tertinggi, Anda memiliki akses ke seluruh fitur sistem:</p>
                        <ul>
                            <li><strong>Manajemen Pengguna:</strong> Mengelola akun orang tua dan guru</li>
                            <li><strong>Pendaftaran Siswa:</strong> Verifikasi dan persetujuan pendaftaran</li>
                            <li><strong>Data Guru & Staf:</strong> Pengelolaan lengkap profil dan informasi</li>
                            <li><strong>Galeri Sekolah:</strong> Moderasi dan publikasi konten</li>
                            <li><strong>Kalender Acara:</strong> Penjadwalan dan koordinasi kegiatan</li>
                            <li><strong>Fasilitas Sekolah:</strong> Inventaris dan maintenance</li>
                            <li><strong>Program Unggulan:</strong> Pengembangan dan promosi program</li>
                            <li><strong>Biaya Pendidikan:</strong> Penetapan dan update informasi biaya</li>
                            <li><strong>Testimoni:</strong> Moderasi dan publikasi testimoni</li>
                            <li><strong>Pengaturan Website:</strong> Konfigurasi tampilan dan informasi umum</li>
                            <li><strong>Tempat Sampah:</strong> Pengelolaan data yang dihapus</li>
                        </ul>
                    </div>

                    <div class="policy-section">
                        <h6><i class="fas fa-balance-scale"></i> Tanggung Jawab Tertinggi</h6>
                        <p>Sebagai administrator sistem, Anda bertanggung jawab atas:</p>
                        <ul>
                            <li>Keamanan dan integritas seluruh data sekolah</li>
                            <li>Kerahasiaan informasi pribadi siswa dan orang tua</li>
                            <li>Pengawasan penggunaan sistem oleh pengguna lain</li>
                            <li>Kepatuhan terhadap regulasi perlindungan data (UU ITE, GDPR)</li>
                            <li>Kebijakan akses dan penggunaan sistem</li>
                            <li>Backup dan recovery data secara berkala</li>
                            <li>Audit dan monitoring aktivitas sistem</li>
                            <li>Pelatihan pengguna tentang keamanan data</li>
                        </ul>
                    </div>

                    <div class="policy-section">
                        <h6><i class="fas fa-database"></i> Data Sensitif yang Dikelola</h6>
                        <p>Sistem ini menyimpan data sensitif yang wajib dilindungi:</p>
                        <ul>
                            <li><strong>Data Pribadi Siswa:</strong> NIK, tanggal lahir, alamat, informasi kesehatan</li>
                            <li><strong>Data Orang Tua:</strong> NIK, pekerjaan, penghasilan, kontak</li>
                            <li><strong>Dokumen Resmi:</strong> Akta kelahiran, kartu keluarga, ijazah</li>
                            <li><strong>Data Guru & Staf:</strong> NIP, kualifikasi, riwayat pendidikan</li>
                            <li><strong>Data Finansial:</strong> Informasi biaya pendidikan</li>
                            <li><strong>Foto dan Media:</strong> Dokumentasi kegiatan sekolah</li>
                        </ul>
                        <p class="mt-2"><strong>Catatan Penting:</strong> Semua data ini dilindungi oleh UU No. 27 Tahun 2022 tentang Perlindungan Data Pribadi (PDP).</p>
                    </div>

                    <div class="policy-section">
                        <h6><i class="fas fa-user-shield"></i> Manajemen Pengguna</h6>
                        <p>Dalam mengelola akun pengguna, Anda wajib:</p>
                        <ul>
                            <li>Memverifikasi identitas sebelum memberikan akses</li>
                            <li>Menerapkan prinsip least privilege (akses minimal yang diperlukan)</li>
                            <li>Mencabut akses pengguna yang sudah tidak aktif</li>
                            <li>Monitor aktivitas pengguna yang mencurigakan</li>
                            <li>Tidak membagikan kredensial akses kepada pihak lain</li>
                            <li>Segera menanggapi laporan penyalahgunaan sistem</li>
                        </ul>
                    </div>

                    <div class="policy-section">
                        <h6><i class="fas fa-check-double"></i> Verifikasi Pendaftaran</h6>
                        <p>Dalam memproses pendaftaran siswa, Anda harus:</p>
                        <ul>
                            <li>Memverifikasi keabsahan dokumen yang diunggah</li>
                            <li>Melindungi data pendaftar dari akses tidak sah</li>
                            <li>Menghapus data pendaftar yang ditolak sesuai ketentuan</li>
                            <li>Memberikan feedback yang jelas kepada pendaftar</li>
                            <li>Menjaga kerahasiaan alasan penolakan (jika ada)</li>
                            <li>Memastikan proses pendaftaran adil dan transparan</li>
                        </ul>
                    </div>

                    <div class="policy-section">
                        <h6><i class="fas fa-lock"></i> Keamanan Sistem Tingkat Lanjut</h6>
                        <p>Langkah-langkah keamanan yang telah diterapkan:</p>
                        <ul>
                            <li>Enkripsi password menggunakan bcrypt/argon2</li>
                            <li>Session management dengan timeout otomatis</li>
                            <li>CSRF protection pada semua form</li>
                            <li>SQL injection prevention dengan prepared statements</li>
                            <li>File upload validation dan sanitization</li>
                            <li>Role-based access control (RBAC)</li>
                            <li>Activity logging untuk audit trail</li>
                            <li>Soft delete untuk data penting</li>
                            <li>Regular backup otomatis</li>
                        </ul>
                        <p class="mt-2"><strong>Rekomendasi:</strong> Gunakan password minimal 12 karakter dengan kombinasi huruf besar, kecil, angka, dan simbol. Aktifkan 2FA jika tersedia.</p>
                    </div>

                    <div class="policy-section">
                        <h6><i class="fas fa-globe"></i> Pengaturan Website Publik</h6>
                        <p>Saat mengelola pengaturan website yang dapat diakses publik:</p>
                        <ul>
                            <li>Jangan menampilkan informasi pribadi sensitif</li>
                            <li>Pastikan foto yang dipublikasikan memiliki izin</li>
                            <li>Cek kembali informasi kontak sebelum dipublikasikan</li>
                            <li>Hindari menampilkan data yang dapat disalahgunakan</li>
                            <li>Update informasi secara berkala</li>
                            <li>Pastikan informasi biaya pendidikan akurat</li>
                        </ul>
                    </div>

                    <div class="policy-section">
                        <h6><i class="fas fa-trash-restore"></i> Pengelolaan Tempat Sampah</h6>
                        <p>Fitur tempat sampah memungkinkan recovery data yang terhapus:</p>
                        <ul>
                            <li>Data yang dihapus disimpan sementara di tempat sampah</li>
                            <li>Anda dapat memulihkan atau menghapus permanen</li>
                            <li>Penghapusan permanen tidak dapat dikembalikan</li>
                            <li>Pertimbangkan dampak sebelum menghapus permanen</li>
                            <li>Backup manual sebelum operasi penghapusan massal</li>
                            <li>Dokumentasikan alasan penghapusan untuk audit</li>
                        </ul>
                    </div>

                    <div class="policy-section">
                        <h6><i class="fas fa-chart-line"></i> Monitoring dan Audit</h6>
                        <p>Sistem mencatat aktivitas untuk keperluan audit:</p>
                        <ul>
                            <li>Login/logout semua pengguna dengan timestamp dan IP</li>
                            <li>Perubahan data (create, update, delete)</li>
                            <li>Akses ke data sensitif</li>
                            <li>Perubahan pengaturan sistem</li>
                            <li>Aktivitas mencurigakan atau error</li>
                        </ul>
                        <p class="mt-2"><strong>Penggunaan Log:</strong> Log hanya boleh diakses untuk investigasi insiden keamanan, audit internal, atau kepatuhan regulasi.</p>
                    </div>

                    <div class="policy-section">
                        <h6><i class="fas fa-gavel"></i> Kepatuhan Hukum</h6>
                        <p>Sistem ini harus mematuhi regulasi berikut:</p>
                        <ul>
                            <li><strong>UU No. 27 Tahun 2022:</strong> Perlindungan Data Pribadi (PDP)</li>
                            <li><strong>UU No. 19 Tahun 2016:</strong> Informasi dan Transaksi Elektronik (ITE)</li>
                            <li><strong>Permendikbud:</strong> Terkait administrasi pendidikan</li>
                            <li><strong>Peraturan Daerah:</strong> Yang berlaku di wilayah sekolah</li>
                        </ul>
                        <p class="mt-2">Pelanggaran terhadap regulasi ini dapat berakibat sanksi administratif, perdata, hingga pidana.</p>
                    </div>

                    <div class="policy-section">
                        <h6><i class="fas fa-exclamation-triangle"></i> Insiden Keamanan</h6>
                        <p>Jika terjadi insiden keamanan (data breach, akses tidak sah, dll):</p>
                        <ul>
                            <li><strong>Segera:</strong> Amankan sistem dan hentikan akses tidak sah</li>
                            <li><strong>Dokumentasi:</strong> Catat detail insiden untuk investigasi</li>
                            <li><strong>Notifikasi:</strong> Laporkan ke pihak berwenang sesuai regulasi</li>
                            <li><strong>Transparansi:</strong> Informasikan kepada pihak yang terdampak</li>
                            <li><strong>Mitigasi:</strong> Ambil langkah untuk mencegah terulang</li>
                            <li><strong>Evaluasi:</strong> Review dan perbaiki prosedur keamanan</li>
                        </ul>
                    </div>

                    <div class="policy-section">
                        <h6><i class="fas fa-graduation-cap"></i> Backup dan Recovery</h6>
                        <p>Strategi backup untuk melindungi data:</p>
                        <ul>
                            <li>Backup otomatis harian ke server terpisah</li>
                            <li>Backup mingguan ke storage cloud</li>
                            <li>Backup bulanan untuk arsip jangka panjang</li>
                            <li>Test recovery secara berkala</li>
                            <li>Enkripsi backup untuk keamanan</li>
                            <li>Dokumentasi prosedur recovery</li>
                        </ul>
                        <p class="mt-2"><strong>Penting:</strong> Pastikan backup dapat diakses saat emergency dan test prosedur recovery minimal 2x setahun.</p>
                    </div>

                    <div class="policy-section">
                        <h6><i class="fas fa-users-cog"></i> Delegasi Wewenang</h6>
                        <p>Jika mendelegasikan tugas kepada staff:</p>
                        <ul>
                            <li>Berikan akses sesuai kebutuhan (principle of least privilege)</li>
                            <li>Dokumentasikan siapa yang memiliki akses apa</li>
                            <li>Monitor aktivitas pengguna yang diberi wewenang</li>
                            <li>Lakukan review akses secara berkala</li>
                            <li>Cabut akses segera saat tidak diperlukan</li>
                            <li>Pastikan staff memahami tanggung jawab mereka</li>
                        </ul>
                    </div>

                    <div class="policy-section">
                        <h6><i class="fas fa-sync-alt"></i> Perubahan Kebijakan</h6>
                        <p>Sebagai Kepala Sekolah, Anda dapat merevisi kebijakan ini sesuai kebutuhan sekolah dan perubahan regulasi. Setiap perubahan harus:</p>
                        <ul>
                            <li>Dikomunikasikan ke seluruh pengguna sistem</li>
                            <li>Didokumentasikan dengan tanggal perubahan</li>
                            <li>Mempertimbangkan feedback dari stakeholder</li>
                            <li>Selaras dengan regulasi yang berlaku</li>
                        </ul>
                    </div>

                    <div class="policy-section">
                        <h6><i class="fas fa-envelope"></i> Kontak Darurat</h6>
                        <p>Untuk masalah teknis atau insiden keamanan:</p>
                        <ul class="list-unstyled">
                            <li><i class="fas fa-user-shield text-primary"></i> Administrator Sistem: Kepala Sekolah</li>
                            <li><i class="fas fa-envelope text-primary"></i> Email: {{ $siteSetting->email ?? 'Email tidak tersedia' }}</li>
                            <li><i class="fas fa-phone text-primary"></i> Telepon: {{ $siteSetting->telp ?? 'Telepon tidak tersedia' }}</li>
                            <li><i class="fab fa-whatsapp text-success"></i> WhatsApp: {{ $siteSetting->whatsapp ?? 'WhatsApp tidak tersedia' }}</li>
                        </ul>
                    </div>

                    <div class="policy-section">
                        <h6><i class="fas fa-check-circle"></i> Pernyataan Tanggung Jawab</h6>
                        <p>Dengan menggunakan Portal Kepala Sekolah ini, Anda menyatakan:</p>
                        <ul>
                            <li>Memahami dan menerima tanggung jawab sebagai administrator sistem</li>
                            <li>Akan menjaga kerahasiaan data pribadi yang dikelola</li>
                            <li>Mematuhi seluruh regulasi perlindungan data yang berlaku</li>
                            <li>Menggunakan wewenang dengan bijaksana dan profesional</li>
                            <li>Bertanggung jawab penuh atas konsekuensi dari tindakan Anda</li>
                            <li>Akan melaporkan insiden keamanan segera setelah terdeteksi</li>
                        </ul>
                    </div>

                    <div class="policy-footer">
                        <div class="alert alert-danger mb-3">
                            <i class="fas fa-exclamation-triangle"></i>
                            <strong>Peringatan:</strong> Penyalahgunaan wewenang atau kelalaian dalam melindungi data dapat berakibat sanksi administratif, tuntutan hukum perdata, atau bahkan pidana sesuai UU PDP dan UU ITE. Gunakan sistem dengan penuh tanggung jawab!
                        </div>
                        <p class="text-muted mb-0">
                            <small>Terakhir diperbarui: {{ date('d F Y') }} | Versi 1.0</small>
                        </p>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times"></i> Tutup
                </button>
                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">
                    <i class="fas fa-shield-alt"></i> Saya Memahami Tanggung Jawab Saya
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
