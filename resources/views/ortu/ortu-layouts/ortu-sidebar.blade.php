<!-- CSS untuk Modal Bantuan - Tambahkan ke file CSS atau <style> -->
<style>
    /* Help Modal Styles */
    .help-content {
        padding: 10px;
    }

    .help-welcome {
        text-align: center;
        padding: 30px 20px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 15px;
        color: white;
        margin-bottom: 30px;
    }

    .welcome-icon {
        width: 80px;
        height: 80px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        font-size: 2.5rem;
    }

    .help-welcome h4 {
        font-size: 1.8rem;
        font-weight: 700;
        margin-bottom: 10px;
    }

    .help-welcome p {
        font-size: 1.1rem;
        opacity: 0.95;
        margin: 0;
    }

    .help-section {
        margin-bottom: 35px;
        padding-bottom: 25px;
        border-bottom: 2px solid #e9ecef;
    }

    .help-section:last-child {
        border-bottom: none;
    }

    .help-title {
        font-size: 1.3rem;
        font-weight: 700;
        color: #2d3748;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .help-title i {
        color: #667eea;
    }

    .help-step {
        display: flex;
        gap: 20px;
        margin-bottom: 25px;
        padding: 20px;
        background: #f8f9fa;
        border-radius: 12px;
        border-left: 4px solid #667eea;
    }

    .step-number {
        width: 40px;
        height: 40px;
        background: linear-gradient(135deg, #667eea, #764ba2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.2rem;
        font-weight: 700;
        flex-shrink: 0;
    }

    .step-content h6 {
        font-size: 1.1rem;
        font-weight: 600;
        color: #2d3748;
        margin-bottom: 10px;
    }

    .step-content p {
        color: #4a5568;
        line-height: 1.7;
        margin-bottom: 12px;
    }

    .step-content ul {
        margin: 10px 0;
        padding-left: 20px;
    }

    .step-content ul li {
        color: #4a5568;
        margin-bottom: 8px;
        line-height: 1.6;
    }

    .status-info {
        margin-top: 15px;
        padding: 15px;
        background: white;
        border-radius: 8px;
    }

    .status-info .badge {
        font-size: 0.9rem;
        padding: 8px 15px;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .status-info p {
        margin: 8px 0 0 0;
        font-size: 0.9rem;
    }

    .tips-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 15px;
    }

    .tip-item {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 15px;
        background: #f8f9fa;
        border-radius: 10px;
        transition: all 0.3s ease;
    }

    .tip-item:hover {
        background: #e9ecef;
        transform: translateX(5px);
    }

    .tip-item i {
        color: #48bb78;
        font-size: 1.3rem;
        flex-shrink: 0;
        margin-top: 2px;
    }

    .tip-item p {
        margin: 0;
        color: #4a5568;
        font-size: 0.95rem;
        line-height: 1.6;
    }

    .faq-item {
        margin-bottom: 20px;
        padding: 20px;
        background: #f8f9fa;
        border-radius: 12px;
        border-left: 4px solid #4299e1;
    }

    .faq-question {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        margin-bottom: 12px;
    }

    .faq-question i {
        color: #4299e1;
        font-size: 1.2rem;
        flex-shrink: 0;
        margin-top: 2px;
    }

    .faq-question strong {
        color: #2d3748;
        font-size: 1.05rem;
    }

    .faq-answer {
        color: #4a5568;
        line-height: 1.7;
        padding-left: 30px;
    }

    .support-section {
        background: linear-gradient(135deg, #667eea15, #764ba215);
        padding: 25px;
        border-radius: 15px;
    }

    .support-section p {
        color: #4a5568;
        font-size: 1.05rem;
        margin-bottom: 20px;
    }

    .support-contacts {
        display: flex;
        gap: 15px;
        flex-wrap: wrap;
    }

    .support-btn {
        padding: 12px 30px;
        border-radius: 50px;
        text-decoration: none;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s ease;
        color: white;
    }

    .support-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.2);
        color: white;
    }

    .support-btn.whatsapp {
        background: linear-gradient(135deg, #25D366, #128C7E);
    }

    .support-btn.email {
        background: linear-gradient(135deg, #4299e1, #3182ce);
    }

    .support-btn.phone {
        background: linear-gradient(135deg, #667eea, #764ba2);
    }

    /* Responsive */
    @media (max-width: 767px) {
        .help-welcome {
            padding: 25px 15px;
        }

        .help-welcome h4 {
            font-size: 1.4rem;
        }

        .help-step {
            flex-direction: column;
            padding: 15px;
        }

        .step-number {
            width: 35px;
            height: 35px;
            font-size: 1rem;
        }

        .tips-grid {
            grid-template-columns: 1fr;
        }

        .support-contacts {
            flex-direction: column;
        }

        .support-btn {
            width: 100%;
            justify-content: center;
        }
    }

    /* Tooltip styling */
    #androidTooltipUser {
        pointer-events: none;
        transition: opacity 0.2s ease;
    }

    #androidTooltipUser .alert {
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }

    /* Badge animation */
    .badge {
        animation: pulse 2s infinite;
    }

    @keyframes pulse {

        0%,
        100% {
            opacity: 1;
        }

        50% {
            opacity: 0.7;
        }
    }
</style>
<!-- Sidebar Overlay (Mobile) -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>
<!-- Sidebar -->
<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <div class="sidebar-logo">
            <img src="{{ $siteSetting->logo ? asset('storage/' . $siteSetting->logo) : asset('images/garudayaksa-bg.png') }}"
                alt="" width="70px">
        </div>
        <div class="sidebar-brand">
            <h3>{{ $siteSetting->nama_sekolah }}</h3>
            <p>Portal Orang Tua</p>
        </div>
    </div>

    <nav class="sidebar-menu">
        <div class="menu-section">
            <div class="menu-label">Menu Utama</div>
            <a href="{{ Route('ortu.dashboard') }}"
                class="menu-item {{ request()->routeIs('ortu.dashboard') ? 'active' : '' }}">
                <i class="fas fa-home"></i>
                <span>Dashboard</span>
            </a>
            <!-- ✅ FORMULIR PENDAFTARAN WITH CONDITIONAL DISABLE -->
        @php
            $pendingCount = \App\Models\Pendaftaran::where('user_id', Auth::id())
                ->whereIn('status', ['diajukan', 'diproses'])
                ->count();
            $hasReachedMax = $pendingCount >= 3;
        @endphp

        @if($hasReachedMax)
            <!-- DISABLED STATE -->
            <a href="javascript:void(0)"
                class="menu-item disabled"
                style="opacity: 0.5; cursor: not-allowed; pointer-events: none;"
                title="Batas maksimal pendaftaran tercapai">
                <i class="fas fa-file-alt"></i>
                <span>Formulir Pendaftaran</span>
                <span class="menu-badge bg-danger" style="font-size: 0.7rem;">Penuh</span>
            </a>
        @else
            <!-- NORMAL STATE -->
            <a href="{{ Route('ortu.formulir.index') }}"
                class="menu-item {{ request()->routeIs('ortu.formulir.index') ? 'active' : '' }}">
                <i class="fas fa-file-alt"></i>
                <span>Formulir Pendaftaran</span>
                @if($pendingCount > 0)
                    <span class="menu-badge bg-info" style="font-size: 0.7rem;">{{ 3 - $pendingCount }} slot</span>
                @endif
            </a>
        @endif
            <a href="{{ Route('ortu.status.mark-and-redirect') }}"
                class="menu-item {{ request()->routeIs('ortu.status') ? 'active' : '' }}">
                <i class="fas fa-clipboard-check"></i>
                <span>Status Pendaftaran</span>
                @if ($jumlahNotifikasiSidebar > 0)
                    <span class="menu-badge" id="notification-badge-ortu">{{ $jumlahNotifikasiSidebar }}</span>
                @endif
            </a>
            <a href="{{ Route('ortu.kalender-acara.index') }}"
                class="menu-item {{ request()->routeIs('ortu.kalender-acara.index') ? 'active' : '' }}"
                onclick="markAsReadKalender()">
                <i class="fas fa-calendar-days"></i>
                <span>Kalender Acara</span>
                @if ($jumlahNotifikasiKalender > 0)
                    <span class="menu-badge" id="notification-badge-kalender">{{ $jumlahNotifikasiKalender }}</span>
                @endif
            </a>
        </div>

        <div class="menu-section">
            <div class="menu-label">Lainnya</div>
            <a href="#" class="menu-item" id="downloadApkOrtu">
                <i class="fas fa-mobile-alt"></i>
                <span>Download Aplikasi</span>
                <span class="badge bg-success ms-auto" style="font-size: 0.7rem;">Android</span>
            </a>
            <a href="{{ Route('ortu.testimoni.create') }}"
                class="menu-item {{ request()->routeIs('ortu.testimoni.create') ? 'active' : '' }}">
                <i class="fas fa-star"></i>
                <span>Berikan Pendapat</span>
            </a>
            <a href="#" class="menu-item" data-bs-toggle="modal" data-bs-target="#bantuanModal">
                <i class="fas fa-question-circle"></i>
                <span>Bantuan</span>
            </a>
            <a href="#" class="menu-item">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </a>
        </div>
    </nav>
</aside>

<!-- Tooltip Info Android (Shared untuk Ortu & Guru) -->
<div class="position-fixed" id="androidTooltipUser" style="display: none; z-index: 9999;">
    <div class="alert alert-info mb-0 shadow-sm animate__animated animate__fadeIn"
        style="font-size: 0.85rem; max-width: 280px; border-left: 4px solid #0dcaf0;">
        <div class="d-flex align-items-start">
            <i class="fas fa-info-circle me-2 mt-1" style="font-size: 1.2rem;"></i>
            <div>
                <strong>Khusus Android</strong><br>
                <small>Aplikasi ini hanya tersedia untuk perangkat Android</small>
            </div>
        </div>
    </div>
</div>
<!-- Modal Bantuan - Letakkan sebelum closing </body> atau di bawah sidebar -->
<div class="modal fade" id="bantuanModal" tabindex="-1" aria-labelledby="bantuanModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="bantuanModalLabel">
                    <i class="fas fa-question-circle"></i> Bantuan Pendaftaran
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="help-content">
                    <!-- Welcome Section -->
                    <div class="help-welcome">
                        <div class="welcome-icon">
                            <i class="fas fa-hand-holding-heart"></i>
                        </div>
                        <h4>Selamat Datang di Portal Orang Tua</h4>
                        <p>Panduan lengkap untuk mendaftarkan putra-putri Anda</p>
                    </div>

                    <!-- Step by Step -->
                    <div class="help-section">
                        <h5 class="help-title">
                            <i class="fas fa-list-ol"></i> Langkah-Langkah Pendaftaran
                        </h5>

                        <div class="help-step">
                            <div class="step-number">1</div>
                            <div class="step-content">
                                <h6>Buat Akun / Login</h6>
                                <p>Jika belum memiliki akun, silakan daftar terlebih dahulu di halaman registrasi. Jika
                                    sudah punya akun, langsung login ke portal orang tua.</p>
                            </div>
                        </div>

                        <div class="help-step">
                            <div class="step-number">2</div>
                            <div class="step-content">
                                <h6>Isi Formulir Pendaftaran</h6>
                                <p>Klik menu <strong>"Formulir Pendaftaran"</strong> di sidebar, lalu klik tombol
                                    <strong>"Buat Pendaftaran Baru"</strong>. Isi data dengan lengkap dan benar:
                                </p>
                                <ul>
                                    <li><strong>Data Siswa:</strong> Nama, NIK, tempat tanggal lahir, jenis kelamin</li>
                                    <li><strong>Data Kesehatan:</strong> Tinggi badan, berat badan, golongan darah</li>
                                    <li><strong>Data Orang Tua:</strong> Nama, pekerjaan, pendidikan, penghasilan (ayah
                                        & ibu)</li>
                                    <li><strong>Kontak:</strong> Nomor HP orang tua dan kontak darurat</li>
                                    <li><strong>Program:</strong> Pilih program yang sesuai (KB A, KB B, TK A, TK B)
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <div class="help-step">
                            <div class="step-number">3</div>
                            <div class="step-content">
                                <h6>Upload Dokumen Pendukung</h6>
                                <p>Setelah mengisi formulir, upload dokumen-dokumen berikut:</p>
                                <ul>
                                    <li><i class="fas fa-file-pdf text-danger"></i> Akta Kelahiran (PDF/JPG, maks 2MB)
                                    </li>
                                    <li><i class="fas fa-file-pdf text-danger"></i> Kartu Keluarga (PDF/JPG, maks 2MB)
                                    </li>
                                    <li><i class="fas fa-image text-primary"></i> Foto Siswa 3x4 (JPG/PNG, maks 2MB)
                                    </li>
                                    <li><i class="fas fa-file-pdf text-danger"></i> KTP Ayah/Ibu (PDF/JPG, maks 2MB)
                                    </li>
                                </ul>
                                <div class="alert alert-info mt-2">
                                    <i class="fas fa-info-circle"></i> Pastikan dokumen yang diupload jelas dan terbaca
                                    dengan baik
                                </div>
                            </div>
                        </div>

                        <div class="help-step">
                            <div class="step-number">4</div>
                            <div class="step-content">
                                <h6>Submit & Tunggu Verifikasi</h6>
                                <p>Setelah semua data terisi dan dokumen terupload, klik tombol <strong>"Submit
                                        Pendaftaran"</strong>. Sistem akan memberikan nomor pendaftaran dan status akan
                                    menjadi:</p>
                                <div class="status-info">
                                    <span class="badge bg-warning"><i class="fas fa-clock"></i> Diajukan</span>
                                    <p>Pendaftaran Anda sedang menunggu review admin</p>
                                </div>
                            </div>
                        </div>

                        <div class="help-step">
                            <div class="step-number">5</div>
                            <div class="step-content">
                                <h6>Cek Status Pendaftaran</h6>
                                <p>Pantau status pendaftaran Anda di menu <strong>"Status Pendaftaran"</strong>. Ada 3
                                    status:</p>
                                <div class="status-info">
                                    <span class="badge bg-warning mb-2"><i class="fas fa-clock"></i> Diajukan</span>
                                    <p>Pendaftaran baru masuk, menunggu verifikasi</p>

                                    <span class="badge bg-info mb-2"><i class="fas fa-sync"></i> Diproses</span>
                                    <p>Sedang diverifikasi oleh admin sekolah</p>

                                    <span class="badge bg-success mb-2"><i class="fas fa-check-circle"></i>
                                        Diterima</span>
                                    <p>Selamat! Pendaftaran Anda diterima</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tips -->
                    <div class="help-section">
                        <h5 class="help-title">
                            <i class="fas fa-lightbulb"></i> Tips Penting
                        </h5>
                        <div class="tips-grid">
                            <div class="tip-item">
                                <i class="fas fa-check-circle"></i>
                                <p>Pastikan data yang diisi sesuai dengan dokumen resmi</p>
                            </div>
                            <div class="tip-item">
                                <i class="fas fa-check-circle"></i>
                                <p>Upload dokumen dengan kualitas gambar yang jelas</p>
                            </div>
                            <div class="tip-item">
                                <i class="fas fa-check-circle"></i>
                                <p>Ukuran file maksimal 2MB per dokumen</p>
                            </div>
                            <div class="tip-item">
                                <i class="fas fa-check-circle"></i>
                                <p>Format file: PDF, JPG, atau PNG</p>
                            </div>
                            <div class="tip-item">
                                <i class="fas fa-check-circle"></i>
                                <p>Verifikasi memakan waktu 1-3 hari kerja</p>
                            </div>
                            <div class="tip-item">
                                <i class="fas fa-check-circle"></i>
                                <p>Anda akan mendapat notifikasi via email</p>
                            </div>
                        </div>
                    </div>

                    <!-- FAQ -->
                    <div class="help-section">
                        <h5 class="help-title">
                            <i class="fas fa-comments"></i> Pertanyaan yang Sering Diajukan
                        </h5>

                        <div class="faq-item">
                            <div class="faq-question">
                                <i class="fas fa-question-circle"></i>
                                <strong>Berapa lama proses verifikasi?</strong>
                            </div>
                            <div class="faq-answer">
                                Proses verifikasi biasanya memakan waktu 1-3 hari kerja. Anda akan mendapat notifikasi
                                via email setelah pendaftaran diverifikasi.
                            </div>
                        </div>

                        <div class="faq-item">
                            <div class="faq-question">
                                <i class="fas fa-question-circle"></i>
                                <strong>Apakah bisa mengedit pendaftaran setelah disubmit?</strong>
                            </div>
                            <div class="faq-answer">
                                Pendaftaran yang sudah disubmit tidak dapat diedit. Jika ada kesalahan, silakan hubungi
                                admin sekolah melalui WhatsApp atau email.
                            </div>
                        </div>

                        <div class="faq-item">
                            <div class="faq-question">
                                <i class="fas fa-question-circle"></i>
                                <strong>Bagaimana jika dokumen gagal diupload?</strong>
                            </div>
                            <div class="faq-answer">
                                Pastikan ukuran file tidak melebihi 2MB dan format file adalah PDF, JPG, atau PNG. Jika
                                masih gagal, coba compress file terlebih dahulu atau hubungi admin.
                            </div>
                        </div>

                        <div class="faq-item">
                            <div class="faq-question">
                                <i class="fas fa-question-circle"></i>
                                <strong>Bisakah mendaftar lebih dari 1 anak?</strong>
                            </div>
                            <div class="faq-answer">
                                Ya, Anda dapat mendaftarkan beberapa anak dengan mengisi formulir pendaftaran terpisah
                                untuk setiap anak.
                            </div>
                        </div>
                    </div>

                    <!-- Contact Support -->
                    <div class="help-section support-section">
                        <h5 class="help-title">
                            <i class="fas fa-headset"></i> Butuh Bantuan Lebih Lanjut?
                        </h5>
                        <p>Tim kami siap membantu Anda! Hubungi kami melalui:</p>
                        <div class="support-contacts">
                            @if ($siteSetting->whatsapp)
                                @php
                                    $cleanNumber = preg_replace('/\D/', '', $siteSetting->whatsapp);
                                    if (substr($cleanNumber, 0, 1) === '0') {
                                        $cleanNumber = '62' . substr($cleanNumber, 1);
                                    }
                                @endphp
                                <a href="https://wa.me/{{ $cleanNumber }}" target="_blank"
                                    class="support-btn whatsapp">
                                    <i class="fab fa-whatsapp"></i> WhatsApp
                                </a>
                            @endif
                            @if ($siteSetting->email)
                                <a href="mailto:{{ $siteSetting->email }}" class="support-btn email">
                                    <i class="fas fa-envelope"></i> Email
                                </a>
                            @endif
                            @if ($siteSetting->telepon)
                                <a href="tel:{{ $siteSetting->telepon }}" class="support-btn phone">
                                    <i class="fas fa-phone"></i> Telepon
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
                <a href="{{ Route('ortu.formulir.index') }}" class="btn btn-primary">
                    <i class="fas fa-edit"></i> Mulai Pendaftaran
                </a>
            </div>
        </div>
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const downloadBtn = document.getElementById('downloadApkOrtu');
        if (!downloadBtn) return;

        const tooltip = document.getElementById('androidTooltipUser');

        // Tooltip hover effect
        downloadBtn.addEventListener('mouseenter', function(e) {
            const rect = e.target.getBoundingClientRect();
            const tooltipWidth = 280;

            let leftPos = rect.right + 15;
            let topPos = rect.top;

            if (leftPos + tooltipWidth > window.innerWidth) {
                leftPos = rect.left - tooltipWidth - 15;
            }

            tooltip.style.top = topPos + 'px';
            tooltip.style.left = leftPos + 'px';
            tooltip.style.display = 'block';

            setTimeout(() => {
                tooltip.style.opacity = '1';
            }, 10);
        });

        downloadBtn.addEventListener('mouseleave', function() {
            tooltip.style.opacity = '0';
            setTimeout(() => {
                tooltip.style.display = 'none';
            }, 200);
        });

        // Download handler with SweetAlert2
        downloadBtn.addEventListener('click', function(e) {
            e.preventDefault();

            // Show loading
            const originalHTML = downloadBtn.innerHTML;
            downloadBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> <span>Memeriksa...</span>';
            downloadBtn.style.pointerEvents = 'none';

            // Check profile completion first
            fetch('{{ route("ortu.profile.check-completion") }}')
                .then(response => response.json())
                .then(profileData => {
                    // If profile is incomplete, show warning and redirect
                    if (!profileData.complete) {
                        downloadBtn.innerHTML = originalHTML;
                        downloadBtn.style.pointerEvents = 'auto';

                        Swal.fire({
                            icon: 'warning',
                            title: 'Profil Belum Lengkap',
                            html: `
                                <div style="text-align: left; padding: 15px;">
                                    <p class="mb-3">Anda harus melengkapi profil terlebih dahulu sebelum dapat mengunduh aplikasi.</p>
                                    <div class="alert alert-warning" style="border-radius: 10px; border-left: 4px solid #f59e0b;">
                                        <strong>Data yang belum lengkap:</strong>
                                        <ul class="mb-0 mt-2" style="padding-left: 20px;">
                                            ${profileData.missing_fields.map(field => `<li>${field}</li>`).join('')}
                                        </ul>
                                    </div>
                                </div>
                            `,
                            showCancelButton: true,
                            confirmButtonColor: '#667eea',
                            cancelButtonColor: '#6c757d',
                            confirmButtonText: '<i class="fas fa-user-edit me-2"></i>Lengkapi Profil',
                            cancelButtonText: '<i class="fas fa-times me-2"></i>Nanti Saja',
                            customClass: {
                                confirmButton: 'btn-lg',
                                cancelButton: 'btn-lg'
                            }
                        }).then((result) => {
                            if (result.isConfirmed) {
                                window.location.href = '{{ route("ortu.profile.edit", Auth::user()->id) }}';
                            }
                        });
                        return;
                    }

                    // If profile is complete, proceed to check aplikasi
                    fetch('{{ route("aplikasi.info") }}')
                        .then(response => response.json())
                        .then(data => {
                            downloadBtn.innerHTML = originalHTML;
                            downloadBtn.style.pointerEvents = 'auto';

                            if (data.exists) {
                                // Show confirmation dialog with info
                                Swal.fire({
                                    title: 'Download Aplikasi Sekolah?',
                                    html: `
                                        <div style="text-align: left; padding: 15px;">
                                            <div class="mb-3">
                                                <h6 style="color: #667eea; margin-bottom: 15px;">
                                                    <i class="fas fa-info-circle me-2"></i>Informasi Aplikasi:
                                                </h6>
                                            </div>
                                            <div class="mb-2">
                                                <i class="fas fa-file text-primary me-2"></i>
                                                <span class="text-muted">Nama File:</span>
                                                <strong>${data.filename}</strong>
                                            </div>
                                            <div class="mb-2">
                                                <i class="fas fa-hdd text-success me-2"></i>
                                                <span class="text-muted">Ukuran:</span>
                                                <strong>${data.size_formatted}</strong>
                                            </div>
                                            <div class="mb-3">
                                                <i class="fas fa-clock text-warning me-2"></i>
                                                <span class="text-muted">Update Terakhir:</span>
                                                <strong>${data.last_modified}</strong>
                                            </div>
                                            <div class="alert alert-info mb-0" style="border-radius: 10px; border-left: 4px solid #0dcaf0;">
                                                <i class="fas fa-mobile-alt me-2"></i>
                                                <strong>Pastikan perangkat Anda adalah Android!</strong>
                                            </div>
                                        </div>
                                    `,
                                    icon: 'question',
                                    showCancelButton: true,
                                    confirmButtonColor: '#48bb78',
                                    cancelButtonColor: '#6c757d',
                                    confirmButtonText: '<i class="fas fa-download me-2"></i>Download Sekarang',
                                    cancelButtonText: '<i class="fas fa-times me-2"></i>Batal',
                                    customClass: {
                                        confirmButton: 'btn-lg',
                                        cancelButton: 'btn-lg'
                                    }
                                }).then((result) => {
                                    if (result.isConfirmed) {
                                        // Show downloading state
                                        Swal.fire({
                                            title: 'Memulai Download...',
                                            html: `
                                                <div class="text-center py-3">
                                                    <i class="fas fa-download fa-3x mb-3" style="color: #48bb78; animation: bounce 1s infinite;"></i>
                                                    <p class="mb-0">Download akan dimulai sebentar lagi</p>
                                                </div>
                                                <style>
                                                    @keyframes bounce {
                                                        0%, 100% { transform: translateY(0); }
                                                        50% { transform: translateY(-10px); }
                                                    }
                                                </style>
                                            `,
                                            showConfirmButton: false,
                                            timer: 1500,
                                            allowOutsideClick: false
                                        });

                                        // Start download
                                        const link = document.createElement('a');
                                        link.href = '{{ route("aplikasi.download") }}';
                                        link.download = 'SekolahApp.apk';
                                        document.body.appendChild(link);
                                        link.click();
                                        document.body.removeChild(link);

                                        // Show success after download starts
                                        setTimeout(() => {
                                            Swal.fire({
                                                icon: 'success',
                                                title: 'Download Dimulai!',
                                                html: `
                                                    <p>File sedang didownload</p>
                                                    <small class="text-muted">Periksa folder <strong>Download</strong> Anda</small>
                                                `,
                                                confirmButtonColor: '#48bb78',
                                                confirmButtonText: 'OK',
                                                timer: 3000
                                            });
                                        }, 1500);
                                    }
                                });
                            } else {
                                Swal.fire({
                                    icon: 'warning',
                                    title: 'Aplikasi Belum Tersedia',
                                    html: `
                                        <p>Aplikasi belum diupload oleh administrator</p>
                                        <small class="text-muted">Silakan hubungi admin sekolah untuk informasi lebih lanjut</small>
                                    `,
                                    confirmButtonColor: '#f59e0b',
                                    confirmButtonText: 'Mengerti'
                                });
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            downloadBtn.innerHTML = originalHTML;
                            downloadBtn.style.pointerEvents = 'auto';

                            Swal.fire({
                                icon: 'error',
                                title: 'Terjadi Kesalahan',
                                html: `
                                    <p>Tidak dapat mengecek ketersediaan aplikasi</p>
                                    <small class="text-muted">Silakan coba lagi nanti atau hubungi admin</small>
                                `,
                                confirmButtonColor: '#dc3545',
                                confirmButtonText: 'OK'
                            });
                        });
                })
                .catch(error => {
                    console.error('Error checking profile:', error);
                    downloadBtn.innerHTML = originalHTML;
                    downloadBtn.style.pointerEvents = 'auto';

                    Swal.fire({
                        icon: 'error',
                        title: 'Terjadi Kesalahan',
                        html: `
                            <p>Tidak dapat mengecek profil</p>
                            <small class="text-muted">Silakan coba lagi nanti</small>
                        `,
                        confirmButtonColor: '#dc3545',
                        confirmButtonText: 'OK'
                    });
                });
        });

        // Auto-hide tooltip when scrolling
        window.addEventListener('scroll', function() {
            if (tooltip.style.display === 'block') {
                tooltip.style.opacity = '0';
                setTimeout(() => {
                    tooltip.style.display = 'none';
                }, 200);
            }
        });

        // Hide tooltip when sidebar closes (mobile)
        const sidebar = document.getElementById('sidebar');
        if (sidebar) {
            const observer = new MutationObserver(function(mutations) {
                mutations.forEach(function(mutation) {
                    if (!sidebar.classList.contains('show')) {
                        tooltip.style.display = 'none';
                    }
                });
            });

            observer.observe(sidebar, {
                attributes: true,
                attributeFilter: ['class']
            });
        }
    });
</script>
<script>
    // Simpan URL rute yang dibutuhkan oleh JS eksternal ke dalam window object
    window.ortuRoutes = {
        markAsReadUrl: "{{ route('ortu.notifications.mark-as-read') }}"
    };
</script>

<!-- Load the external JS file -->
<script src="{{ asset('js/ortu/layouts/sidebar.js') }}"></script>
