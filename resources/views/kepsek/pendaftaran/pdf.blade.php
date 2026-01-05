<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Data Siswa - {{ $pendaftaran->nama_siswa }}</title>
    <style>
        @page {
            margin: 15mm 15mm 20mm 15mm;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 12pt;
            /* Perhatikan ukuran font di sini */
            line-height: 1.6;
            color: #000;
            padding: 40px 50px;
            /* Ini bukan margin halaman, tapi padding di dalam body */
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

        /* NOMOR SURAT */
        .nomor-surat {
            text-align: center;
            margin: 0px 0;
            padding-bottom: 0px;
        }

        .nomor-surat p {
            font-size: 11pt;
            margin: 3px 0;
        }

        .nomor-surat .no {
            font-weight: bold;
            text-decoration: underline;
        }

        /* JUDUL DOKUMEN */
        .doc-title {
            text-align: center;
            font-weight: bold;
            font-size: 13pt;
            text-decoration: underline;
        }

        /* BADGE STATUS */
        .badge-status {
            text-align: center;
            margin: 40px 10px;
        }

        .status-box {
            display: inline-block;
            background-color: #28a745;
            color: white;
            padding: 10px 25px;
            border-radius: 5px;
            font-weight: bold;
            font-size: 12pt;
        }

        /* SECTION STYLING */
        .section {
            margin-bottom: 20px;
            page-break-inside: avoid;
        }

        .section-title {
            background-color: #b10d14;
            color: white;
            padding: 10px 15px;
            font-size: 11pt;
            font-weight: bold;
            border-top-left-radius: 8px;
            border-top-right-radius: 8px;
            text-transform: uppercase;
        }

        .section-content {
            border: 1px solid #ccc;
            border-top: none;
            padding: 15px;
        }

        /* TABLE STYLING */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 0;
        }

        .data-table td {
            padding: 8px 10px;
            vertical-align: top;
            border-bottom: 1px solid #e9ecef;
        }

        .data-table tr:last-child td {
            border-bottom: none;
        }

        .data-table td:first-child {
            width: 35%;
            font-weight: 600;
            background-color: #f5f5f5;
        }

        .data-table td:nth-child(2) {
            width: 5%;
            text-align: center;
        }

        .data-table td:last-child {
            width: 60%;
        }

        /* SUBSECTION */
        .subsection-title {
            background-color: #f7931b;
            color: white;
            padding: 8px 12px;
            font-size: 10pt;
            font-weight: bold;
            border-radius: 3px;
            margin: 15px 0 10px 0;
        }

        /* CATATAN BOX */
        .catatan-box {
            background-color: #fff3cd;
            border: 2px solid #ffc107;
            border-left: 5px solid #ffc107;
            padding: 12px;
            border-radius: 3px;
            margin-top: 10px;
        }

        .catatan-box strong {
            color: #856404;
        }

        .catatan-box p {
            color: #856404;
            margin-top: 5px;
        }

        /* DOKUMEN CHECKLIST */
        .dokumen-checklist {
            background-color: #e7f3ff;
            border: 1px solid #b3d9ff;
            padding: 12px;
            border-radius: 3px;
        }

        .dokumen-checklist ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .dokumen-checklist li {
            padding: 6px 0;
            border-bottom: 1px dashed #ccc;
            color: #0c5460;
            font-weight: 600;
        }

        .dokumen-checklist li:last-child {
            border-bottom: none;
        }

        .dokumen-checklist li:before {
            content: "\2611";
            color: #28a745;
            font-weight: bold;
            margin-right: 8px;
            font-family: "DejaVu Sans", sans-serif;
        }

        /* DOKUMEN IMAGES */
.dokumen-images {
    margin-top: 25px;
    page-break-before: always;
}

.dokumen-image-item {
    margin-bottom: 25px;
    page-break-inside: avoid;
}

.dokumen-image-label {
    background-color: #495057;
    color: white;
    padding: 8px 12px;
    font-weight: bold;
    font-size: 10pt;
}

.dokumen-image-container {
    border: 2px solid #dee2e6;
    border-top: none;
    padding: 10px;
    text-align: center;
    background-color: #f8f9fa;
    min-height: 400px; /* TAMBAH INI - minimal height */
    max-height: 600px; /* TAMBAH INI - maksimal height */
    display: flex; /* TAMBAH INI */
    align-items: center; /* TAMBAH INI - center vertical */
    justify-content: center; /* TAMBAH INI - center horizontal */
    overflow: hidden; /* TAMBAH INI - potong kalo kegedean */
}

.dokumen-image-container img {
    max-width: 90%; /* UBAH DARI 100% JADI 90% */
    max-height: 550px; /* TAMBAH INI - fix height maksimal */
    width: auto; /* TAMBAH INI - maintain aspect ratio */
    height: auto; /* KEEP INI */
    border: 1px solid #ccc;
    object-fit: contain; /* TAMBAH INI - gambar ga gepeng */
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

        /* FOOTER */
        .document-footer {
            margin-top: 30px;
            padding-top: 15px;
            border-top: 2px solid #ccc;
            text-align: center;
            font-size: 8pt;
            color: #666;
        }

        .document-footer p {
            margin: 3px 0;
        }

        /* INFO BOX */
        .info-box {
            margin-top: 10px;
            padding: 10px;
            background-color: #e7f3ff;
            border-left: 4px solid #0c5460;
            border-radius: 3px;
            font-size: 9pt;
            color: #0c5460;
        }

        .info-box p {
            margin: 5px 0;
        }

        .info-box p:first-child {
            margin-top: 0;
        }

        .info-box strong {
            color: #0c5460;
        }

        .highlight {
            background-color: #fff3cd;
            padding: 2px 5px;
            font-weight: bold;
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
    <!-- JUDUL -->
    <div class="doc-title">
        DATA PENDAFTARAN SISWA BARU
    </div>
    <!-- NOMOR SURAT -->
    <div class="nomor-surat">
        <p class="no">Nomor: {{ $pendaftaran->no_pendaftaran }}/DATA/{{ date('Y') }}</p>
    </div>

    <!-- STATUS BADGE -->
    <div class="badge-status">
        <div class="status-box">
            STATUS : {{ strtoupper($pendaftaran->status) }}
        </div>
    </div>

    <!-- DATA SISWA -->
    <div class="section">
        <div class="section-title">DATA SISWA</div>
        <div class="section-content">
            <table class="data-table">
                <tr>
                    <td>Nama Lengkap</td>
                    <td>:</td>
                    <td><strong>{{ strtoupper($pendaftaran->nama_siswa) }}</strong></td>
                </tr>
                <tr>
                    <td>NIK Siswa</td>
                    <td>:</td>
                    <td>{{ $pendaftaran->nik_siswa ?? '-' }}</td>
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
                    <td>Usia Anak</td>
                    <td>:</td>
                    <td>{{ $pendaftaran->usia_anak }} Tahun</td>
                </tr>
                <tr>
                    <td>Tinggi Badan</td>
                    <td>:</td>
                    <td>{{ $pendaftaran->tinggi_badan ?? '-' }} cm</td>
                </tr>
                <tr>
                    <td>Berat Badan</td>
                    <td>:</td>
                    <td>{{ $pendaftaran->berat_badan ?? '-' }} kg</td>
                </tr>
                <tr>
                    <td>Golongan Darah</td>
                    <td>:</td>
                    <td>{{ $pendaftaran->golongan_darah ?? '-' }}</td>
                </tr>
                <tr>
                    <td>Anak Ke</td>
                    <td>:</td>
                    <td>{{ $pendaftaran->anak_ke ?? '-' }}</td>
                </tr>
            </table>
        </div>
    </div>

    <!-- INFORMASI PENDAFTARAN -->
    <div class="section">
        <div class="section-title">INFORMASI PENDAFTARAN</div>
        <div class="section-content">
            <table class="data-table">
                <tr>
                    <td>Program</td>
                    <td>:</td>
                    <td><strong class="highlight">{{ $pendaftaran->program_name }}</strong></td>
                </tr>
                <tr>
                    <td>Tahun Ajaran</td>
                    <td>:</td>
                    <td>{{ $pendaftaran->tahun_ajaran }}/{{ $pendaftaran->tahun_ajaran + 1 }}</td>
                </tr>
                <tr>
                    <td>Jenis Pendaftaran</td>
                    <td>:</td>
                    <td>{{ ucfirst($pendaftaran->jenis_pendaftaran) }}</td>
                </tr>
                <tr>
                    <td>Tanggal Pendaftaran</td>
                    <td>:</td>
                    <td>
                        {{ setlocale(LC_TIME, 'id_ID.UTF-8', 'id_ID', 'Indonesian') ? strftime('%d %B %Y, %H:%M', strtotime($pendaftaran->created_at)) : $pendaftaran->created_at->format('d F Y, H:i') }}
                        WIB
                    </td>
                </tr>
            </table>
        </div>
    </div>

    <!-- DATA ORANG TUA -->
    <div class="section" style="page-break-before: always;">
        <div class="section-title">DATA ORANG TUA</div>
        <div class="section-content">

            <!-- Data Ayah -->
            <div class="subsection-title">Data Ayah</div>
            <table class="data-table">
                <tr>
                    <td>Nama Ayah</td>
                    <td>:</td>
                    <td>{{ $pendaftaran->nama_ayah ?? '-' }}</td>
                </tr>
                <tr>
                    <td>Tanggal Lahir</td>
                    <td>:</td>
                    <td>
                        @if ($pendaftaran->ttl_ayah)
                            @php
                                // Array untuk menerjemahkan nama bulan Inggris ke Indonesia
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

                                // Format tanggal menggunakan nama bulan Inggris
                                $formattedDateEnglish = $pendaftaran->ttl_ayah->format('F'); // Dapatkan nama bulan dalam bahasa Inggris

                                // Terjemahkan nama bulan
                                $translatedMonth = str_replace($bulanInggris, $bulanIndonesia, $formattedDateEnglish);

                                // Gabungkan kembali dengan format lengkap
                                echo $pendaftaran->ttl_ayah->format('d ') .
                                    $translatedMonth .
                                    $pendaftaran->ttl_ayah->format(' Y');
                            @endphp
                        @else
                            -
                        @endif
                    </td>
                </tr>
                <tr>
                    <td>Pendidikan Terakhir</td>
                    <td>:</td>
                    <td>{{ $pendaftaran->pendidikan_ayah ?? '-' }}</td>
                </tr>
                <tr>
                    <td>Pekerjaan</td>
                    <td>:</td>
                    <td>{{ $pendaftaran->pekerjaan_ayah ?? '-' }}</td>
                </tr>
                <tr>
                    <td>Penghasilan Per Bulan</td>
                    <td>:</td>
                    <td>Rp {{ number_format($pendaftaran->penghasilan_ayah ?? 0, 0, ',', '.') }}</td>
                </tr>
            </table>

            <!-- Data Ibu -->
            <div class="subsection-title">Data Ibu</div>
            <table class="data-table">
                <tr>
                    <td>Nama Ibu</td>
                    <td>:</td>
                    <td>{{ $pendaftaran->nama_ibu ?? '-' }}</td>
                </tr>
                <tr>
                    <td>Tanggal Lahir</td>
                    <td>:</td>
                    <td>
                        @if ($pendaftaran->ttl_ibu)
                            @php
                                // Array untuk menerjemahkan nama bulan Inggris ke Indonesia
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

                                // Format tanggal menggunakan nama bulan Inggris
                                $formattedDateEnglish = $pendaftaran->ttl_ibu->format('F'); // Dapatkan nama bulan dalam bahasa Inggris

                                // Terjemahkan nama bulan
                                $translatedMonth = str_replace($bulanInggris, $bulanIndonesia, $formattedDateEnglish);

                                // Gabungkan kembali dengan format lengkap
                                echo $pendaftaran->ttl_ibu->format('d ') .
                                    $translatedMonth .
                                    $pendaftaran->ttl_ibu->format(' Y');
                            @endphp
                        @else
                            -
                        @endif
                    </td>
                </tr>
                <tr>
                    <td>Pendidikan Terakhir</td>
                    <td>:</td>
                    <td>{{ $pendaftaran->pendidikan_ibu ?? '-' }}</td>
                </tr>
                <tr>
                    <td>Pekerjaan</td>
                    <td>:</td>
                    <td>{{ $pendaftaran->pekerjaan_ibu ?? '-' }}</td>
                </tr>
                <tr>
                    <td>Penghasilan Per Bulan</td>
                    <td>:</td>
                    <td>Rp {{ number_format($pendaftaran->penghasilan_ibu ?? 0, 0, ',', '.') }}</td>
                </tr>
            </table>

        </div>
    </div>

    <!-- KONTAK & ALAMAT -->
    <div class="section">
        <div class="section-title">KONTAK & ALAMAT</div>
        <div class="section-content">
            <table class="data-table">
                <tr>
                    <td>No. HP Orang Tua</td>
                    <td>:</td>
                    <td>{{ $pendaftaran->hp_ortu ?? '-' }}</td>
                </tr>
                <tr>
                    <td>No. HP Darurat</td>
                    <td>:</td>
                    <td>{{ $pendaftaran->no_hp_darurat ?? '-' }}</td>
                </tr>
                <tr>
                    <td>Alamat Lengkap</td>
                    <td>:</td>
                    <td>{{ $pendaftaran->alamat ?? '-' }}</td>
                </tr>
            </table>
        </div>
    </div>

    <!-- CATATAN KHUSUS -->
    @if ($pendaftaran->catatan_khusus)
        <div class="section">
            <div class="section-title">CATATAN KHUSUS</div>
            <div class="section-content">
                <div class="catatan-box">
                    <strong>Catatan:</strong>
                    <p>{{ $pendaftaran->catatan_khusus }}</p>
                </div>
            </div>
        </div>
    @endif

    <!-- DOKUMEN TERLAMPIR -->
    @if ($pendaftaran->dokumen)
        <div class="section">
            <div class="section-title">DOKUMEN TERLAMPIR</div>
            <div class="section-content">
                <div class="dokumen-checklist">
                    <ul>
                        @if ($pendaftaran->dokumen->akta_kelahiran)
                            <li>Akta Kelahiran</li>
                        @endif
                        @if ($pendaftaran->dokumen->kartu_keluarga)
                            <li>Kartu Keluarga (KK)</li>
                        @endif
                        @if ($pendaftaran->dokumen->foto_siswa)
                            <li>Pas Foto Siswa</li>
                        @endif
                        @if ($pendaftaran->dokumen->foto_ktp)
                            <li>KTP Orang Tua</li>
                        @endif
                        @if ($pendaftaran->dokumen->kms)
                            <li>Kartu Menuju Sehat (KMS)</li>
                        @endif
                    </ul>
                </div>
                <div class="info-box">
                    <p><strong>Catatan:</strong> Dokumen asli tersimpan dalam sistem dan dapat diakses melalui portal
                        administrator.</p>
                </div>
            </div>
        </div>
    @endif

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

    <!-- DOKUMEN IMAGES (jika ada) -->
    @if (isset($dokumenImages) && count($dokumenImages) > 0)
        <div class="dokumen-images">
            <div class="section-title" style="margin: 0 0 15px 0;">LAMPIRAN DOKUMEN (PREVIEW GAMBAR)</div>

            @foreach ($dokumenImages as $dokumen)
                <div class="dokumen-image-item">
                    <div class="dokumen-image-label">
                        {{ $dokumen['label'] }}
                    </div>
                    <div class="dokumen-image-container">
                        <img src="{{ $dokumen['image'] }}" alt="{{ $dokumen['label'] }}">
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    <!-- FOOTER -->
    <div class="footer">
        <p>Dokumen ini dicetak secara otomatis melalui sistem dan sah tanpa tanda tangan basah</p>
        <p>Dicetak pada: {{ \Carbon\Carbon::parse($pendaftaran->created_at)->locale('id')->translatedFormat('d F Y, H:i') }} WIB | No. Pendaftaran:
            {{ $pendaftaran->no_pendaftaran }}</p>
    </div>

</body>

</html>
