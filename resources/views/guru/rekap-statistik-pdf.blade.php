<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekap Statistik {{ $year }} - Guru</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            font-size: 11pt;
            line-height: 1.6;
            color: #000;
            padding: 30px;
        }

        .header {
            text-align: center;
            border-bottom: 3px solid #4e73df;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }

        .header h1 {
            font-size: 24pt;
            color: #4e73df;
            margin-bottom: 5px;
        }

        .header h2 {
            font-size: 18pt;
            color: #333;
            font-weight: normal;
        }

        .header p {
            color: #666;
            margin-top: 10px;
        }

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr); /* 4 kolom untuk guru */
            gap: 15px;
            margin-bottom: 30px;
        }

        .summary-card {
            background: #f8f9fc;
            border-left: 4px solid #4e73df;
            padding: 15px;
            border-radius: 5px;
        }

        .summary-card.orange { /* Fasilitas */
            border-left-color: #f6c23e;
        }

        .summary-card.green { /* Program Unggulan */
            border-left-color: #1cc88a;
        }

        .summary-card.red { /* Notifikasi */
            border-left-color: #e74a3b;
        }

        .summary-card h4 {
            font-size: 10pt;
            color: #666;
            margin-bottom: 8px;
            font-weight: normal;
        }

        .summary-card .value {
            font-size: 24pt;
            font-weight: bold;
            color: #333;
        }

        .table-container {
            margin-top: 30px;
        }

        .table-title {
            font-size: 14pt;
            font-weight: bold;
            color: #333;
            margin-bottom: 15px;
            padding-left: 5px;
            border-left: 4px solid #4e73df;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }

        table thead {
            background: #4e73df;
            color: white;
        }

        table thead th {
            padding: 12px;
            text-align: center;
            font-weight: 600;
            font-size: 10pt;
        }

        table tbody td {
            padding: 10px;
            text-align: center;
            border-bottom: 1px solid #e3e6f0;
            font-size: 10pt;
        }

        table tbody tr:nth-child(even) {
            background: #f8f9fc;
        }

        table tbody tr:hover {
            background: #eaecf4; /* Hover tidak berpengaruh di PDF */
        }

        .highlight {
            background: #fff3cd;
            padding: 3px 8px;
            border-radius: 3px;
            font-weight: bold;
        }

        .footer {
            position: fixed;
            bottom: 20px;
            left: 30px;
            right: 30px;
            text-align: center;
            font-size: 9pt;
            color: #666;
            border-top: 1px solid #e3e6f0;
            padding-top: 10px;
        }

        .page-break {
            page-break-after: always;
        }

        .chart-info {
            background: #e7f1ff;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            border-left: 4px solid #4e73df;
        }

        .chart-info p {
            margin: 5px 0;
            color: #333;
        }
    </style>
</head>
<body>
    <!-- HEADER -->
    <div class="header">
        <h1>{{ strtoupper($siteSetting->nama_sekolah) }}</h1>
        <h2>LAPORAN STATISTIK WEBSITE GURU</h2>
        <p>Tahun {{ $year }}</p>
        <p style="font-size: 9pt; margin-top: 5px;">
            Dicetak pada: {{ \Carbon\Carbon::now()->translatedFormat('d F Y H:i:s') }} WIB
        </p>
    </div>

    <!-- SUMMARY CARDS -->
    <div class="summary-grid">
        <div class="summary-card">
            <h4>Total Galeri</h4>
            <div class="value">{{ $totalGaleriBaru }}</div>
        </div>

        <div class="summary-card orange">
            <h4>Total Fasilitas</h4>
            <div class="value">{{ $totalFasilitasBaru }}</div>
        </div>

        <div class="summary-card green">
            <h4>Total Program Unggulan</h4>
            <div class="value">{{ $totalProgramUnggulanBaru }}</div>
        </div>

        <div class="summary-card red">
            <h4>Notifikasi Baru</h4>
            <div class="value">{{ $totalNotifikasiBaru ?? 0 }}</div> <!-- Sesuaikan jika nama variabel berbeda -->
        </div>
    </div>

    <!-- INFO BOX -->
    <div class="chart-info">
        <p><strong>Catatan:</strong></p>
        <p>• Data diambil dari sistem berdasarkan tanggal <strong>created_at</strong> untuk setiap kategori (Galeri, Fasilitas, Program Unggulan)</p>
        <p>• Notifikasi Baru dihitung berdasarkan perubahan status galeri (disetujui/ditolak/revisi) dalam tahun {{ $year }}</p>
        <p>• Rekap ini mencakup periode <strong>Januari - Desember {{ $year }}</strong></p>
    </div>

    <!-- TABLE DETAIL -->
    <div class="table-container">
        <div class="table-title">Rincian Data Per Bulan</div>
        <table>
            <thead>
                <tr>
                    <th style="width: 15%;">Bulan</th>
                    <th style="width: 17%;">Galeri Baru</th>
                    <th style="width: 17%;">Fasilitas Ditambah</th>
                    <th style="width: 17%;">Program Ditambah</th>
                    <th style="width: 17%;">Acara</th>
                    <th style="width: 17%;">Testimoni</th>
                </tr>
            </thead>
            <tbody>
                @foreach($chartData['months'] as $index => $month)
                <tr>
                    <td><strong>{{ $month }}</strong></td>
                    <td>{{ $chartData['galeriBaru'][$index] }}</td>
                    <td>{{ $chartData['fasilitasBaru'][$index] }}</td>
                    <td>{{ $chartData['programUnggulanBaru'][$index] }}</td>
                    <td>{{ $chartData['acara'][$index] }}</td>
                    <td>{{ $chartData['testimoni'][$index] }}</td>
                </tr>
                @endforeach

                <!-- TOTAL ROW -->
                <tr style="background: #4e73df; color: white; font-weight: bold;">
                    <td>TOTAL</td>
                    <td>{{ $totalGaleriBaru }}</td>
                    <td>{{ $totalFasilitasBaru }}</td>
                    <td>{{ $totalProgramUnggulanBaru }}</td>
                    <td>{{ $totalAcara }}</td>
                    <td>{{ $totalTestimoni }}</td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- ANALISIS SEDERHANA -->
    <div class="table-container">
        <div class="table-title">Analisis & Insight</div>
        <table>
            <thead>
                <tr>
                    <th style="width: 30%;">Kategori</th>
                    <th style="width: 70%;">Keterangan</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>Bulan Tertinggi Galeri Baru</strong></td>
                    <td>
                        @php
                            $maxGaleri = max($chartData['galeriBaru']);
                            $maxIndex = array_search($maxGaleri, $chartData['galeriBaru']);
                        @endphp
                        <span class="highlight">{{ $chartData['months'][$maxIndex] }}</span>
                        dengan {{ $maxGaleri }} galeri baru
                    </td>
                </tr>

                <tr>
                    <td><strong>Bulan Tertinggi Fasilitas Ditambah</strong></td>
                    <td>
                        @php
                            $maxFasilitas = max($chartData['fasilitasBaru']);
                            $maxIndexF = array_search($maxFasilitas, $chartData['fasilitasBaru']);
                        @endphp
                        <span class="highlight">{{ $chartData['months'][$maxIndexF] }}</span>
                        dengan {{ $maxFasilitas }} fasilitas baru
                    </td>
                </tr>

                <tr>
                    <td><strong>Bulan Tertinggi Program Ditambah</strong></td>
                    <td>
                        @php
                            $maxProgram = max($chartData['programUnggulanBaru']);
                            $maxIndexP = array_search($maxProgram, $chartData['programUnggulanBaru']);
                        @endphp
                        <span class="highlight">{{ $chartData['months'][$maxIndexP] }}</span>
                        dengan {{ $maxProgram }} program unggulan baru
                    </td>
                </tr>

                <tr>
                    <td><strong>Rata-rata per Bulan</strong></td>
                    <td>
                        Galeri Baru: <strong>{{ round($totalGaleriBaru / 12, 1) }}</strong> |
                        Fasilitas Ditambah: <strong>{{ round($totalFasilitasBaru / 12, 1) }}</strong> |
                        Program Ditambah: <strong>{{ round($totalProgramUnggulanBaru / 12, 1) }}</strong>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- FOOTER -->
    <div class="footer">
        <p>Dokumen ini digenerate otomatis oleh sistem {{ $siteSetting->nama_sekolah }}</p>
        <p>© {{ date('Y') }} {{ $siteSetting->nama_sekolah }}. All rights reserved.</p>
    </div>

</body>
</html>
