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
            line-height: 1.6;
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
            margin: 75px 50px 75px 50px;
        }

        .isi-surat p {
            margin-bottom: 15px;
        }

        .data-siswa {
            margin: 25px 0 25px 40px;
        }

        .data-siswa table {
            width: 100%;
            border-collapse: collapse;
        }

        .data-siswa td {
            padding: 5px 0;
            vertical-align: top;
        }

        .data-siswa td:first-child {
            width: 200px;
            font-weight: 500;
        }

        .data-siswa td:nth-child(2) {
            width: 20px;
            text-align: center;
        }

        .ketentuan {
            margin: 25px 0;
            padding-left: 20px;
        }

        .ketentuan ol {
            margin-left: 20px;
        }

        .ketentuan li {
            margin-bottom: 8px;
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
            padding: 8px 20px;
            border-radius: 5px;
            font-weight: bold;
            display: inline-block;
            margin: 20px 0;
        }

        .highlight {
            background-color: #fff3cd;
            padding: 2px 5px;
            font-weight: bold;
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
            <strong>Bapak {{ $pendaftaran->nama_ayah }} & Ibu {{ $pendaftaran->nama_ibu }}</strong><br>
            Di tempat
        </p>

        <p style="margin-top: 20px;">Assalamu'alaikum Warahmatullahi Wabarakatuh,</p>

        <p>Dengan hormat,</p>

        <p>Berdasarkan hasil seleksi dan verifikasi dokumen pendaftaran siswa baru Tahun Ajaran
            {{ $pendaftaran->tahun_ajaran }}/{{ $pendaftaran->tahun_ajaran + 1 }}, dengan ini kami menyampaikan bahwa:
        </p>

        <!-- DATA SISWA -->
        <div class="data-siswa">
            <table>
                <tr>
                    <td>Nama Calon Siswa</td>
                    <td>:</td>
                    <td><strong>{{ strtoupper($pendaftaran->nama_siswa) }}</strong></td>
                </tr>
                <tr>
                    <td>NIK</td>
                    <td>:</td>
                    <td>{{ $pendaftaran->nik_siswa }}</td>
                </tr>
                <tr>
                    <td>Tempat, Tanggal Lahir</td>
                    <td>:</td>
                    <td>
                        @if ($pendaftaran->ttl_siswa)
                            @php
                                // 1. Pisahkan string berdasarkan koma
                                $parts = explode(',', $pendaftaran->ttl_siswa, 2);

                                // 2. Ambil bagian kota (sebelum koma)
                                $cityPart = trim($parts[0] ?? '');

                                // 3. Ambil bagian tanggal (setelah koma) dan hilangkan spasi
                                $datePart = trim($parts[1] ?? $parts[0]); // Fallback jika tidak ada koma

                                // 4. Array untuk menerjemahkan nama bulan Inggris ke Indonesia
                                $bulanInggris = [
                                    'January',
                                    'February',
                                    'March',
                                    'April',
                                    'May',
                                    'June',
                                    'July',
                                    'August',
                                    'September',
                                    'October',
                                    'November',
                                    'December',
                                ];
                                $bulanIndonesia = [
                                    'Januari',
                                    'Februari',
                                    'Maret',
                                    'April',
                                    'Mei',
                                    'Juni',
                                    'Juli',
                                    'Agustus',
                                    'September',
                                    'Oktober',
                                    'November',
                                    'Desember',
                                ];

                                // 5. Terjemahkan nama bulan dalam string tanggal
                                $translatedDatePart = str_replace($bulanInggris, $bulanIndonesia, $datePart);

                                // 6. Gabungkan kembali kota dan tanggal yang sudah diterjemahkan
                                // Jika tidak ada koma asli, $cityPart akan berisi seluruh string awal, jadi kita tampilkan yang sudah diterjemahkan saja.
                                // Jika ada koma, kita gabungkan.
                                if (count($parts) > 1) {
                                    $finalOutput = $cityPart . ', ' . $translatedDatePart;
                                } else {
                                    $finalOutput = $translatedDatePart; // Atau $pendaftaran->ttl_siswa jika ingin fallback ke string asli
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
                    <td>Program</td>
                    <td>:</td>
                    <td><strong class="highlight">{{ $pendaftaran->program_name }}</strong></td>
                </tr>
            </table>
        </div>

        <p style="text-align: center;">
            <span class="badge-terima"><i class="fa fa-check"></i> DITERIMA SEBAGAI SISWA BARU</span>
        </p>

        <p>Kami ucapkan selamat kepada putra/putri Bapak/Ibu yang telah
            <strong>{{ strtoupper($pendaftaran->status) }}</strong> sebagai siswa baru di
            {{ $siteSetting->nama_sekolah }}.
        </p>

        <!-- KETENTUAN -->
        <div class="ketentuan">
            <p><strong>Selanjutnya, mohon untuk melakukan hal-hal berikut:</strong></p>
            <ol>
                <li>Melakukan <strong>registrasi ulang</strong> paling lambat <strong>14 hari</strong> sejak surat ini
                    diterbitkan dengan membawa:
                    <ul style="margin-top: 5px; margin-left: 20px;">
                        <li>Surat penerimaan ini (print/cetak)</li>
                        <li>Fotocopy dokumen pendaftaran (KTP, KK, Akta Kelahiran, KMS)</li>
                        <li>Pas foto 3x4 sebanyak 4 lembar</li>
                    </ul>
                </li>
                <li>Melakukan pembayaran <strong>uang pangkal</strong> dan <strong>SPP bulan pertama</strong> saat
                    registrasi ulang</li>
                <li>Mengikuti <strong>Masa Pengenalan Lingkungan Sekolah (MPLS)</strong> yang akan dijadwalkan kemudian
                </li>
                <li>Mematuhi seluruh peraturan dan tata tertib yang berlaku di {{ $siteSetting->nama_sekolah }}</li>
            </ol>
        </div>

        <p><strong>Catatan Penting:</strong><br>
            Apabila dalam waktu <strong>14 hari</strong> tidak melakukan registrasi ulang, maka penerimaan ini
            dinyatakan <strong>BATAL</strong> dan kursi akan diberikan kepada calon siswa lain yang terdaftar dalam
            daftar tunggu.</p>

        <p style="margin-top: 20px;">Demikian surat penerimaan ini kami sampaikan. Atas perhatian dan kerjasamanya, kami
            ucapkan terima kasih.</p>

        <p style="margin-top: 15px;">Wassalamu'alaikum Warahmatullahi Wabarakatuh</p>
    </div>

    <!-- TTD -->
    <div class="row ttd-class">
        <div class="col-md-8"></div>
        <div class="col-md-6">
            <div class="ttd-section" style="position: relative;"> <!-- Tambahkan position: relative ke container -->

                <p>{{ $siteSetting->kota ?? 'Bogor' }}, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</p>
                <p>{{ $kepalaSekolah->jabatan ?? 'Kepala Sekolah' }}</p>
                <p>{{ $siteSetting->nama_sekolah }}</p>

                <!-- Placeholder untuk menjaga ruang agar tidak tumpang tindih sebelum gambar muncul -->
                <div style="height: 90px; margin: 5px 0;"></div>

                <p class="nama-ttd">{{ $kepalaSekolah->nama }}</p>
                @if ($kepalaSekolah->nip)
                    <p>NIP. {{ $kepalaSekolah->nip }}</p>
                @endif

                <!-- Gambar Tanda Tangan (Diletakkan di lapisan atas) -->
                <div
                    style="
                position: absolute;
                top: 10px; /* Sesuaikan ini untuk mengatur jarak dari atas container */
                left: 32%;
                transform: translateX(-50%); /* Untuk memusatkan gambar secara horizontal */
                width: 160px; /* Sesuaikan ukuran sesuai kebutuhan */
                height: auto;
                z-index: 10; /* Pastikan z-index lebih tinggi dari elemen lain */
                opacity: 0.7; /* Atur transparansi sesuai keinginan */
                pointer-events: none; /* (Opsional) Agar gambar tidak menghalangi interaksi teks jika PDF interaktif) */
            ">
                    <img src="{{ public_path('images/ttd.png') }}" alt="Tanda Tangan"
                        style="width: 250px; height: auto; max-height: 350px; object-fit: contain;">
                </div>

            </div>
        </div>
    </div>



    <!-- FOOTER -->
    <div class="footer">
        <p>Dokumen ini dicetak secara otomatis melalui sistem dan sah tanpa tanda tangan basah</p>
        <p>Dicetak pada: {{ \Carbon\Carbon::now()->translatedFormat('d F Y H:i:s') }} WIB | No. Pendaftaran:
            {{ $pendaftaran->no_pendaftaran }}</p>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>

</html>
