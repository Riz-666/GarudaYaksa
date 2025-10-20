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
                                    <a href="tel:{{ $siteSetting->telepon }}">{{ $siteSetting->telepon ?? 'Telepon belum tersedia' }}</a>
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

<!-- Modal Kebijakan Privasi untuk Guru -->
<div class="modal fade" id="kebijakanPrivasiModal" tabindex="-1" aria-labelledby="kebijakanPrivasiModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="kebijakanPrivasiModalLabel">
                    <i class="fas fa-shield-alt"></i> Kebijakan Privasi - Portal Guru
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="privacy-policy-content">
                    <div class="policy-section">
                        <h6><i class="fas fa-info-circle"></i> Pendahuluan</h6>
                        <p>Sebagai pengguna Portal Guru {{ $siteSetting->nama_sekolah }}, Anda memiliki akses untuk mengelola berbagai informasi sekolah. Kebijakan Privasi ini menjelaskan tanggung jawab dan hak Anda dalam mengelola data melalui sistem.</p>
                    </div>

                    <div class="policy-section">
                        <h6><i class="fas fa-user-shield"></i> Akun dan Akses Anda</h6>
                        <p>Sebagai guru, Anda memiliki akses ke portal dengan fitur:</p>
                        <ul>
                            <li>Pengelolaan data guru dan staf</li>
                            <li>Pengelolaan galeri kegiatan sekolah</li>
                            <li>Pengelolaan kalender acara sekolah</li>
                            <li>Pengelolaan fasilitas sekolah</li>
                            <li>Pengelolaan program unggulan</li>
                            <li>Pengelolaan informasi biaya pendidikan</li>
                        </ul>
                        <p class="mt-2"><strong>Penting:</strong> Anda bertanggung jawab penuh atas kerahasiaan akun dan password Anda. Segera laporkan jika terjadi penggunaan tidak sah.</p>
                    </div>

                    <div class="policy-section">
                        <h6><i class="fas fa-database"></i> Data yang Anda Kelola</h6>
                        <p>Melalui portal ini, Anda dapat mengelola data berikut:</p>
                        <ul>
                            <li><strong>Data Guru & Staf:</strong> Nama, NIP, jabatan, kualifikasi, foto, dan deskripsi</li>
                            <li><strong>Galeri:</strong> Foto kegiatan sekolah, judul, deskripsi, dan tanggal kegiatan</li>
                            <li><strong>Kalender Acara:</strong> Judul acara, deskripsi, lokasi, tanggal, dan warna label</li>
                            <li><strong>Fasilitas:</strong> Nama fasilitas, foto, deskripsi, dan status</li>
                            <li><strong>Program Unggulan:</strong> Nama program, foto, deskripsi lengkap</li>
                            <li><strong>Biaya Pendidikan:</strong> Jenis biaya, nominal, dan keterangan</li>
                        </ul>
                    </div>

                    <div class="policy-section">
                        <h6><i class="fas fa-tasks"></i> Tanggung Jawab Anda</h6>
                        <p>Dalam mengelola data, Anda wajib:</p>
                        <ul>
                            <li>Memastikan keakuratan data yang diinput</li>
                            <li>Menjaga kerahasiaan informasi sensitif</li>
                            <li>Tidak membagikan akses akun kepada pihak lain</li>
                            <li>Menggunakan foto yang sesuai dan tidak melanggar hak cipta</li>
                            <li>Menghormati privasi individu yang ada dalam foto/data</li>
                            <li>Segera memperbarui data yang sudah tidak relevan</li>
                            <li>Menggunakan sistem hanya untuk kepentingan sekolah</li>
                        </ul>
                    </div>

                    <div class="policy-section">
                        <h6><i class="fas fa-lock"></i> Keamanan Data</h6>
                        <p>Sistem kami telah menerapkan berbagai langkah keamanan:</p>
                        <ul>
                            <li>Enkripsi password menggunakan teknologi hash</li>
                            <li>Session timeout otomatis untuk keamanan</li>
                            <li>Log aktivitas untuk audit sistem</li>
                            <li>Backup data secara berkala</li>
                            <li>Akses terbatas berdasarkan role pengguna</li>
                            <li>Soft delete untuk data penting (dapat dipulihkan)</li>
                        </ul>
                        <p class="mt-2"><strong>Tips Keamanan:</strong> Gunakan password yang kuat, jangan gunakan password yang sama dengan akun lain, dan logout setelah selesai menggunakan sistem.</p>
                    </div>

                    <div class="policy-section">
                        <h6><i class="fas fa-image"></i> Kebijakan Penggunaan Foto</h6>
                        <p>Saat mengunggah foto ke galeri atau data guru/staf:</p>
                        <ul>
                            <li>Pastikan Anda memiliki izin untuk menggunakan foto tersebut</li>
                            <li>Jangan mengunggah foto yang melanggar privasi individu</li>
                            <li>Hindari foto dengan konten sensitif atau tidak pantas</li>
                            <li>Maksimal ukuran file 2MB dengan format JPG, JPEG, atau PNG</li>
                            <li>Foto yang diunggah akan ditampilkan di website publik sekolah</li>
                            <li>Sekolah berhak menghapus foto yang tidak sesuai kebijakan</li>
                        </ul>
                    </div>

                    <div class="policy-section">
                        <h6><i class="fas fa-edit"></i> Hak Edit dan Hapus Data</h6>
                        <p>Anda memiliki hak untuk:</p>
                        <ul>
                            <li>Mengedit data yang Anda buat sendiri</li>
                            <li>Menghapus data yang sudah tidak relevan (soft delete)</li>
                            <li>Memulihkan data dari tempat sampah dalam waktu tertentu</li>
                            <li>Melihat riwayat data yang Anda buat</li>
                        </ul>
                        <p class="mt-2"><strong>Catatan:</strong> Data yang dihapus akan dipindahkan ke tempat sampah dan dapat dipulihkan oleh Kepala Sekolah atau Admin.</p>
                    </div>

                    <div class="policy-section">
                        <h6><i class="fas fa-eye"></i> Transparansi dan Akuntabilitas</h6>
                        <p>Sistem mencatat aktivitas pengguna untuk:</p>
                        <ul>
                            <li>Audit dan peningkatan keamanan</li>
                            <li>Identifikasi masalah sistem</li>
                            <li>Akuntabilitas perubahan data</li>
                            <li>Kepatuhan terhadap regulasi</li>
                        </ul>
                        <p class="mt-2">Log aktivitas mencakup: waktu login/logout, data yang dibuat/diubah/dihapus, dan alamat IP yang digunakan.</p>
                    </div>

                    <div class="policy-section">
                        <h6><i class="fas fa-exclamation-triangle"></i> Pelanggaran Kebijakan</h6>
                        <p>Pelanggaran terhadap kebijakan ini dapat mengakibatkan:</p>
                        <ul>
                            <li>Peringatan tertulis</li>
                            <li>Pembekuan akses sementara</li>
                            <li>Pencabutan akses permanen</li>
                            <li>Tindakan disipliner sesuai peraturan sekolah</li>
                        </ul>
                    </div>

                    <div class="policy-section">
                        <h6><i class="fas fa-sync-alt"></i> Perubahan Kebijakan</h6>
                        <p>Sekolah berhak memperbarui kebijakan ini sewaktu-waktu. Perubahan akan diberitahukan melalui:</p>
                        <ul>
                            <li>Notifikasi di dashboard</li>
                            <li>Email resmi sekolah</li>
                            <li>Pengumuman di grup WhatsApp guru</li>
                        </ul>
                        <p class="mt-2">Dengan terus menggunakan sistem setelah perubahan kebijakan, Anda dianggap menyetujui perubahan tersebut.</p>
                    </div>

                    <div class="policy-section">
                        <h6><i class="fas fa-envelope"></i> Dukungan dan Bantuan</h6>
                        <p>Jika Anda mengalami masalah teknis atau memiliki pertanyaan, hubungi:</p>
                        <ul class="list-unstyled">
                            <li><i class="fas fa-user-tie text-primary"></i> Admin Sistem: Kepala Sekolah</li>
                            <li><i class="fas fa-envelope text-primary"></i> Email: {{ $siteSetting->email ?? 'Email tidak tersedia' }}</li>
                            <li><i class="fas fa-phone text-primary"></i> Telepon: {{ $siteSetting->telp ?? 'Telepon tidak tersedia' }}</li>
                            <li><i class="fab fa-whatsapp text-success"></i> WhatsApp: {{ $siteSetting->whatsapp ?? 'WhatsApp tidak tersedia' }}</li>
                        </ul>
                    </div>

                    <div class="policy-section">
                        <h6><i class="fas fa-check-circle"></i> Persetujuan</h6>
                        <p>Dengan menggunakan Portal Guru ini, Anda menyatakan bahwa:</p>
                        <ul>
                            <li>Anda telah membaca dan memahami kebijakan ini</li>
                            <li>Anda setuju untuk mematuhi semua ketentuan yang berlaku</li>
                            <li>Anda akan bertanggung jawab atas penggunaan akun Anda</li>
                            <li>Anda akan melaporkan setiap masalah atau pelanggaran yang ditemukan</li>
                        </ul>
                    </div>

                    <div class="policy-footer">
                        <div class="alert alert-info mb-3">
                            <i class="fas fa-lightbulb"></i>
                            <strong>Ingat:</strong> Data yang Anda kelola akan ditampilkan di website publik sekolah dan dapat diakses oleh calon siswa dan orang tua. Pastikan semua informasi akurat dan representatif!
                        </div>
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
                <button type="button" class="btn btn-primary" data-bs-dismiss="modal">
                    <i class="fas fa-check"></i> Saya Mengerti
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
