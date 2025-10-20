<!-- Footer -->
<footer id="kontak">
    <div class="container">
        <div class="row">
            <div class="col-lg-4 col-md-6 footer-section">
                <h5>{{ $siteSetting->nama_sekolah }}</h5>
                <p>Sekolah Taman Kanak-kanak yang berkomitmen memberikan pendidikan berkualitas untuk membentuk generasi
                    cerdas dan berkarakter.</p>
                <div class="social-icons">
                    <!-- Instagram -->
                    @if ($siteSetting->instagram)
                        <a href="{{ $siteSetting->instagram }}" target="_blank" rel="noopener noreferrer">
                            <i class="fab fa-instagram"></i>
                        </a>
                    @endif
                    <!-- Instagram -->
                    @if ($siteSetting->tiktok)
                        <a href="{{ $siteSetting->tiktok }}" target="_blank" rel="noopener noreferrer">
                            <i class="fab fa-tiktok"></i>
                        </a>
                    @endif

                    <!-- WhatsApp -->
                    @if ($siteSetting->telp)
                        @php
                            $cleanNumber = preg_replace('/\D/', '', $siteSetting->whatsapp);
                            $waNumber =
                                substr($cleanNumber, 0, 1) === '0' ? '62' . substr($cleanNumber, 1) : $cleanNumber;
                        @endphp
                        @if (strlen($waNumber) >= 10)
                            <a href="https://wa.me/{{ $waNumber }}" target="_blank" rel="noopener noreferrer">
                                <i class="fab fa-whatsapp"></i>
                            </a>
                        @endif
                    @endif

                    <!-- YouTube -->
                    @if ($siteSetting->youtube)
                        <a href="{{ $siteSetting->youtube }}" target="_blank" rel="noopener noreferrer">
                            <i class="fab fa-youtube"></i>
                        </a>
                    @endif
                </div>
            </div>
            <div class="col-lg-2 col-md-6 footer-section">
                <h5>Link Cepat</h5>
                <ul>
                    <li><a href="/">Beranda</a></li>
                    <li><a href="{{ Route('profile') }}">Tentang Kami</a></li>
                    <li><a href="{{ Route('program.kbtk') }}">Program</a></li>
                    <li><a href="{{ Route('gallery.foto.index') }}">Galeri</a></li>
                    <li><a href="{{ Route('biaya.index') }}">Biaya Pendidikan</a></li>
                    <li><a href="{{ Route('formulir.pendaftaran') }}">Pendaftaran</a></li>
                </ul>
            </div>
            <div class="col-lg-2 col-md-6 footer-section">
                <h5>Layanan</h5>
                <ul>
                    <li><a href="{{ Route('program.kbtk') }}">Program KB - TK</a></li>
                    <li><a href="{{ Route('program.ekskul') }}">Ekstrakurikuler</a></li>
                    <li><a href="{{ Route('program.kurikulum') }}">Kurikulum</a></li>
                </ul>
            </div>
            <div class="col-lg-4 col-md-6 footer-section">
                <h5>Kontak Kami</h5>
                <ul>
                    <li>
                        <i class="fas fa-map-marker-alt"></i>
                        <a href="{{ $siteSetting->peta_embed }}" target="_blank" rel="noopener noreferrer">
                            {{ $siteSetting->alamat }}
                        </a>
                    </li>
                    <li>
                        <i class="fab fa-whatsapp"></i>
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
                        <a href="https://wa.me/{{ $cleanNumber }}" target="_blank" rel="noopener noreferrer">
                            {{ $siteSetting->whatsapp }}
                        </a>
                    </li>
                    <li>
                        <i class="fas fa-envelope"></i>
                        <a href="mailto:{{ $siteSetting->email }}">{{ $siteSetting->email }}</a>
                    </li>
                    <li><i class="fas fa-clock"></i> {{ $siteSetting->jam_operasional }}</li>

                    @php
                        $username = null;
                        if (!empty($siteSetting->instagram)) {
                            // Ambil path dari URL
                            $path = parse_url($siteSetting->instagram, PHP_URL_PATH);
                            if ($path) {
                                // Ambil bagian setelah /, lalu hapus slash di awal/akhir
                                $parts = explode('/', trim($path, '/'));
                                if (!empty($parts[0])) {
                                    $username = '@' . $parts[0];
                                }
                            }
                        }
                    @endphp

                    @if ($username)
                        <li>
                            <i class="fab fa-instagram"></i>
                            <a href="{{ $siteSetting->instagram }}" target="_blank" rel="noopener noreferrer">
                                {{ $username }}
                            </a>
                        </li>
                    @endif
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2025 {{ $siteSetting->nama_sekolah }}. All Rights Reserved. Developed with <i
                    class="fas fa-heart" style="color: #b10d14;"></i></p>
        </div>
    </div>
</footer>
