<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Penerimaan Siswa Baru</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 12pt;
            line-height: 1.8;
            color: #000;
            padding: 40px 50px;
        }

        .kop-surat {
            display: table;
            width: 100%;
            border-bottom: 3px solid #000;
            padding-bottom: 15px;
            margin-bottom: 30px;
        }

        .kop-surat .logo-wrapper {
            display: table-cell;
            width: 120px;
            vertical-align: middle;
            padding-right: 20px;
        }

        .kop-surat .logo {
            width: 100px;
            height: 100px;
            object-fit: contain;
            display: block;
        }

        .kop-surat .text-wrapper {
            display: table-cell;
            vertical-align: middle;
            text-align: center;
        }

        .kop-surat h1 {
            font-size: 18pt;
            font-weight: bold;
            margin: 0 0 5px 0;
            color: #b10d14;
        }

        .kop-surat h2 {
            font-size: 16pt;
            font-weight: bold;
            margin: 0 0 3px 0;
        }

        .kop-surat p {
            font-size: 10pt;
            margin: 2px 0;
        }

        .nomor-surat {
            text-align: center;
            margin: 20px 0;
        }

        .nomor-surat p {
            font-size: 11pt;
            margin: 3px 0;
        }

        .nomor-surat .no {
            font-weight: bold;
            text-decoration: underline;
        }

        .isi-surat {
            text-align: justify;
            margin: 50px 50px 50px 50px;
        }

        .isi-surat p {
            margin-bottom: 18px;
            line-height: 2;
        }

        .data-siswa {
            margin: 30px 0 30px 40px;
        }

        .data-siswa table {
            width: 100%;
            border-collapse: collapse;
        }

        .data-siswa td {
            padding: 7px 0;
            vertical-align: top;
            line-height: 1.6;
        }

        .data-siswa td:first-child {
            width: 240px;
            font-weight: 500;
        }

        .data-siswa td:nth-child(2) {
            width: 20px;
            text-align: center;
        }

        .ketentuan {
            margin: 30px 0;
            padding-left: 20px;
        }

        .ketentuan p {
            margin-bottom: 15px;
        }

        .ketentuan ol {
            margin-left: 20px;
            line-height: 2;
        }

        .ketentuan li {
            margin-bottom: 12px;
        }

        .ketentuan ul {
            margin-top: 8px;
            margin-left: 20px;
        }

        .ketentuan ul li {
            margin-bottom: 6px;
        }

        .ttd {
            margin-top: 50px;
            text-align: right;
        }

        .ttd-section {
            margin-top: 5px;
            margin-left: 50%;
            text-align: center;
        }

        .ttd-section p {
            margin: 3px 0;
        }

        .ttd-box {
            display: inline-block;
            text-align: center;
            margin-top: 10px;
        }

        .ttd-space {
            height: 80px;
            margin: 20px 0;
        }

        .nama-ttd {
            font-weight: bold;
            text-decoration: underline;
        }

        .footer {
            position: fixed;
            bottom: 30px;
            left: 50px;
            right: 50px;
            font-size: 9pt;
            text-align: center;
            color: #666;
            border-top: 1px solid #ccc;
            padding-top: 10px;
        }

        .badge-terima {
            background-color: #28a745;
            color: white;
            padding: 10px 25px;
            border-radius: 5px;
            font-weight: bold;
            display: inline-block;
            margin: 20px 0;
            font-size: 11pt;
            letter-spacing: 0.5px;
        }

        .highlight {
            background-color: #fff3cd;
            padding: 2px 5px;
            font-weight: bold;
        }

        .catatan-penting {
            margin: 25px 0;
            padding: 15px 20px;
            background-color: #fff3cd;
            border-left: 4px solid #f0ad4e;
            line-height: 2;
        }

        .catatan-penting strong {
            color: #856404;
        }
    </style>
</head>

<body>
    <!-- KOP SURAT -->
    <div class="kop-surat">
        <div class="logo-wrapper">
            <img src="{{ public_path('storage/' . $siteSetting->logo) }}" alt="{{ $siteSetting->nama_sekolah }}"
                class="logo">
        </div>
        <div class="text-wrapper">
            <h1>{{ strtoupper($siteSetting->nama_sekolah) }}</h1>
            <h2>KELOMPOK BERMAIN DAN TAMAN KANAK-KANAK</h2>
            <p>{{ $siteSetting->alamat }}</p>
            <p>Telp: {{ $siteSetting->telp }} | Email: {{ $siteSetting->email }}</p>
        </div>
    </div>

    <!-- NOMOR SURAT -->
    <div class="nomor-surat">
        <p class="no">Nomor: {{ $pendaftaran->no_pendaftaran }}/PSB/{{ date('Y') }}</p>
        <p style="margin-top: 15px;"><strong>SURAT PENERIMAAN SISWA BARU</strong></p>
        <p><strong>TAHUN AJARAN {{ $pendaftaran->tahun_ajaran }}/{{ $pendaftaran->tahun_ajaran + 1 }}</strong></p>
    </div>

    <!-- ISI SURAT -->
    <div class="isi-surat">
        <p>Kepada Yth.<br>
            <strong>Bapak/Ibu {{ $pendaftaran->nama_ayah }} / {{ $pendaftaran->nama_ibu }}</strong><br>
            Di tempat
        </p>

        <p style="margin-top: 25px;"><em>Assalamu'alaikum Warahmatullahi Wabarakatuh</em>,</p>

        <p>Dengan hormat,</p>

        <p>Berdasarkan hasil seleksi dan verifikasi berkas pendaftaran siswa baru Tahun Ajaran {{ $pendaftaran->tahun_ajaran }}/{{ $pendaftaran->tahun_ajaran + 1 }}, dengan ini kami sampaikan bahwa putra/putri Bapak/Ibu dengan identitas sebagai berikut:</p>

        <!-- DATA SISWA -->
        <div class="data-siswa">
            <table>
                <tr>
                    <td>Nama Lengkap</td>
                    <td>:</td>
                    <td><strong>{{ strtoupper($pendaftaran->nama_siswa) }}</strong></td>
                </tr>
                <tr>
                    <td>Nomor Induk Kependudukan </td>
                    <td>:</td>
                    <td>{{ $pendaftaran->nik_siswa }}</td>
                </tr>
                <tr>
                    <td>Tempat, Tanggal Lahir</td>
                    <td>:</td>
                    <td>
                        @if ($pendaftaran->ttl_siswa)
                            @php
                                $parts = explode(',', $pendaftaran->ttl_siswa, 2);
                                $cityPart = trim($parts[0] ?? '');
                                $datePart = trim($parts[1] ?? $parts[0]);

                                $bulanInggris = [
                                    'January', 'February', 'March', 'April', 'May', 'June',
                                    'July', 'August', 'September', 'October', 'November', 'December',
                                ];
                                $bulanIndonesia = [
                                    'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                                    'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
                                ];

                                $translatedDatePart = str_replace($bulanInggris, $bulanIndonesia, $datePart);

                                if (count($parts) > 1) {
                                    $finalOutput = $cityPart . ', ' . $translatedDatePart;
                                } else {
                                    $finalOutput = $translatedDatePart;
                                }
                            @endphp
                            {{ $finalOutput }}
                        @else
                            -
                        @endif
                    </td>
                </tr>
                <tr>
                    <td>Jenis Kelamin</td>
                    <td>:</td>
                    <td>{{ $pendaftaran->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                </tr>
                <tr>
                    <td>Program Pendidikan</td>
                    <td>:</td>
                    <td><strong class="highlight">{{ $pendaftaran->program_name }}</strong></td>
                </tr>
            </table>
        </div>

        <p>Telah <strong>DITERIMA</strong> sebagai siswa baru di {{ $siteSetting->nama_sekolah }}. Kami mengucapkan selamat dan menyambut dengan penuh sukacita kehadiran putra/putri Bapak/Ibu di lingkungan sekolah kami.</p>

        <!-- KETENTUAN -->
        <div class="ketentuan">
            <p><strong>Selanjutnya, kami mohon kesediaan Bapak/Ibu untuk melaksanakan hal-hal sebagai berikut:</strong></p>
            <ol>
                <li><strong>Registrasi Ulang</strong><br>
                    Melakukan registrasi ulang paling lambat <strong>14 (empat belas) hari kalender</strong> sejak tanggal diterbitkannya surat ini dengan membawa kelengkapan berkas:
                    <ul>
                        <li>Surat penerimaan ini (dalam bentuk cetak/print)</li>
                        <li>Fotokopi dokumen pendaftaran (KTP Orang Tua, Kartu Keluarga, Akta Kelahiran, dan Kartu Menuju Sehat)</li>
                        <li>Pas foto berwarna terbaru ukuran 3x4 cm sebanyak 4 (empat) lembar</li>
                    </ul>
                </li>
                <li><strong>Pembayaran Administrasi</strong><br>
                    Melakukan pembayaran uang pangkal dan Sumbangan Pembinaan Pendidikan (SPP) bulan pertama pada saat registrasi ulang sesuai dengan ketentuan yang berlaku</li>
                <li><strong>Masa Pengenalan Lingkungan Sekolah (MPLS)</strong><br>
                    Mengikuti kegiatan Masa Pengenalan Lingkungan Sekolah yang akan dijadwalkan dan diinformasikan kemudian melalui pengumuman resmi sekolah</li>
                <li><strong>Ketentuan dan Tata Tertib</strong><br>
                    Mematuhi seluruh peraturan, tata tertib, dan norma-norma yang berlaku di lingkungan {{ $siteSetting->nama_sekolah }}</li>
            </ol>
        </div>

        <!-- CATATAN PENTING -->
        <div class="catatan-penting">
            <p><strong>PERHATIAN PENTING:</strong></p>
            <p>Apabila dalam jangka waktu <strong>14 (empat belas) hari kalender</strong> sejak diterbitkannya surat ini Bapak/Ibu tidak melakukan registrasi ulang tanpa pemberitahuan tertulis kepada pihak sekolah, maka penerimaan ini akan <strong>DIBATALKAN</strong> secara otomatis dan kesempatan akan diberikan kepada calon siswa lain yang terdaftar dalam daftar tunggu.</p>
        </div>

        <p style="margin-top: 25px;">Demikian surat penerimaan ini kami sampaikan. Atas perhatian dan kerja sama yang baik dari Bapak/Ibu, kami ucapkan terima kasih.</p>

        <p style="margin-top: 20px;"><em>Wassalamu'alaikum Warahmatullahi Wabarakatuh</em></p>
    </div>

    <!-- TTD -->
    <div class="row ttd-class">
        <div class="col-md-8"></div>
        <div class="col-md-6">
            <div class="ttd-section" style="position: relative;">
                <p>{{ $siteSetting->kota ?? 'Bogor' }}, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</p>
                <p>{{ $kepalaSekolah->jabatan ?? 'Kepala Sekolah' }}</p>
                <p>{{ $siteSetting->nama_sekolah }}</p>

                <div style="height: 90px; margin: 5px 0;"></div>

                <p class="nama-ttd">{{ $kepalaSekolah->nama }}</p>
                @if ($kepalaSekolah->nip)
                    <p>NIP. {{ $kepalaSekolah->nip }}</p>
                @endif

                <div style="position: absolute; top: 10px; left: 32%; transform: translateX(-50%); width: 160px; height: auto; z-index: 10; opacity: 0.7; pointer-events: none;">
                    <img src="{{ public_path('images/ttd.png') }}" alt="Tanda Tangan" style="width: 250px; height: auto; max-height: 350px; object-fit: contain;">
                </div>
            </div>
        </div>
    </div>

    <!-- FOOTER -->
    <div class="footer">
        <p><em>Dokumen ini dicetak secara otomatis melalui sistem dan sah tanpa tanda tangan basah</em></p>
        <p>Dicetak pada: {{ \Carbon\Carbon::now()->translatedFormat('d F Y, H:i:s') }} WIB | Nomor Pendaftaran: {{ $pendaftaran->no_pendaftaran }}</p>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>

</html>
