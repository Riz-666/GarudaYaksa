@extends('kepsek.kepsek-layouts.kepsek-app')
<title>@yield('title', 'Dashboard | '. $siteSetting->nama_sekolah)</title>
@section('css')
<link rel="stylesheet" href="{{ asset('css/kepsek/dashboard.css') }}">
@endsection
@section('kepsek-body')

<!-- Stats Grid -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-card-header">
            <div class="stat-icon blue">
                <i class="fas fa-users"></i>
            </div>
            <span class="stat-badge info">Aktif</span>
        </div>
        <div class="stat-value">{{ $totalPengguna ?? 0 }}</div>
        <div class="stat-label">Pengguna Terdaftar</div>
    </div>

    <div class="stat-card">
        <div class="stat-card-header">
            <div class="stat-icon orange">
                <i class="fas fa-file-alt"></i>
            </div>
            <span class="stat-badge warning">Pending</span>
        </div>
        <div class="stat-value">{{ $formulirMenunggu ?? 0 }}</div>
        <div class="stat-label">Formulir Menunggu</div>
    </div>

    <div class="stat-card">
        <div class="stat-card-header">
            <div class="stat-icon green">
                <i class="fas fa-check-circle"></i>
            </div>
            <span class="stat-badge success">Selesai</span>
        </div>
        <div class="stat-value">{{ $pendaftaranDisetujui ?? 0 }}</div>
        <div class="stat-label">Pendaftaran Disetujui</div>
    </div>

    <div class="stat-card">
        <div class="stat-card-header">
            <div class="stat-icon red">
                <i class="fas fa-bell"></i>
            </div>
            <span class="stat-badge danger">Baru</span>
        </div>
        <div class="stat-value">{{ $notifikasiBaru ?? 0 }}</div>
        <div class="stat-label">Notifikasi Baru</div>
    </div>
</div>

<!-- Welcome Card -->
<div class="content-card">
    <div class="content-card-header">
        <h5><i class="fas fa-info-circle text-primary"></i> Selamat Datang di Portal Kepala Sekolah</h5>
    </div>
    <p>Halo, <strong>{{ Auth::user()->nama }}</strong>! Selamat datang di portal Pengelola Website {{ $siteSetting->nama_sekolah }}.</p>
    <p>Di sini Anda dapat:</p>
    <ul>
        <li>Kontrol Penuh Fitur-Fitur Website {{ $siteSetting->nama_sekolah }}</li>
        <li>Memperbarui Konten Website</li>
        <li>Mengelola Formulir Pendaftaran</li>
        <li>Melihat Statistik Website</li>
    </ul>
</div>
<!-- Chart Section -->
<div class="content-card">
    <div class="content-card-header d-flex justify-content-between align-items-center">
        <h5><i class="fas fa-chart-line text-primary"></i> Statistik Bulanan</h5>
        <div class="d-flex gap-2">
            <!-- Filter Tahun -->
            <form method="GET" action="{{ route('kepsek.dashboard') }}" class="d-flex gap-2">
                <select name="year" class="form-select form-select-sm" style="width: 120px;" onchange="this.form.submit()">
                    @foreach($availableYears as $year)
                        <option value="{{ $year }}" {{ $selectedYear == $year ? 'selected' : '' }}>
                            {{ $year }}
                        </option>
                    @endforeach
                </select>
            </form>

            <!-- Tombol Download PDF -->
            <form method="GET" action="{{ route('kepsek.download-rekap') }}">
                <input type="hidden" name="year" value="{{ $selectedYear }}">
                <button type="submit" class="btn btn-sm btn-success">
                    <i class="fas fa-download"></i> Download PDF
                </button>
            </form>
        </div>
    </div>

    <div class="chart-container">
        <canvas id="statistikChart"></canvas>
    </div>

    <!-- Legend Custom -->
    <div class="chart-legend">
        <div class="legend-item">
            <span class="legend-color" style="background: #4e73df;"></span>
            <span>Pendaftaran Baru</span>
        </div>
        <div class="legend-item">
            <span class="legend-color" style="background: #1cc88a;"></span>
            <span>Disetujui</span>
        </div>
        <div class="legend-item">
            <span class="legend-color" style="background: #36b9cc;"></span>
            <span>Akun Baru</span>
        </div>
        <div class="legend-item">
            <span class="legend-color" style="background: #f6c23e;"></span>
            <span>Acara</span>
        </div>
        <div class="legend-item">
            <span class="legend-color" style="background: #e74a3b;"></span>
            <span>Testimoni</span>
        </div>
    </div>
</div>


<!-- Recent Activity -->
<div class="content-card">
    <div class="content-card-header">
        <h5><i class="fas fa-clock text-warning"></i> Aktivitas Terakhir</h5>
    </div>
    <div class="list-group list-group-flush">
        @forelse($formattedActivities as $activity)
        <div class="list-group-item d-flex justify-content-between align-items-start">
            <div class="ms-2 me-auto">
                <div class="fw-bold">{{ $activity['title'] }}</div>
                <small class="text-muted">{{ $activity['description'] }}</small>
            </div>
            <small class="text-muted">{{ $activity['timestamp'] }}</small>
        </div>
        @empty
        <div class="list-group-item text-center text-muted">
            Tidak ada aktivitas terbaru.
        </div>
        @endforelse
    </div>
</div>

@endsection
<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
@section('scripts')
<script>
// Data dari Controller
const chartData = @json($chartData);

// Setup Chart
const ctx = document.getElementById('statistikChart').getContext('2d');
const statistikChart = new Chart(ctx, {
    type: 'line',
    data: {
        labels: chartData.months,
        datasets: [
            {
                label: 'Pendaftaran Baru',
                data: chartData.pendaftaran,
                borderColor: '#4e73df',
                backgroundColor: 'rgba(78, 115, 223, 0.1)',
                borderWidth: 3,
                tension: 0.4,
                pointRadius: 4,
                pointHoverRadius: 6,
                pointBackgroundColor: '#4e73df',
            },
            {
                label: 'Disetujui',
                data: chartData.disetujui,
                borderColor: '#1cc88a',
                backgroundColor: 'rgba(28, 200, 138, 0.1)',
                borderWidth: 3,
                tension: 0.4,
                pointRadius: 4,
                pointHoverRadius: 6,
                pointBackgroundColor: '#1cc88a',
            },
            {
                label: 'Akun Baru',
                data: chartData.akunBaru,
                borderColor: '#36b9cc',
                backgroundColor: 'rgba(54, 185, 204, 0.1)',
                borderWidth: 3,
                tension: 0.4,
                pointRadius: 4,
                pointHoverRadius: 6,
                pointBackgroundColor: '#36b9cc',
            },
            {
                label: 'Acara',
                data: chartData.acara,
                borderColor: '#f6c23e',
                backgroundColor: 'rgba(246, 194, 62, 0.1)',
                borderWidth: 3,
                tension: 0.4,
                pointRadius: 4,
                pointHoverRadius: 6,
                pointBackgroundColor: '#f6c23e',
            },
            {
                label: 'Testimoni',
                data: chartData.testimoni,
                borderColor: '#e74a3b',
                backgroundColor: 'rgba(231, 74, 59, 0.1)',
                borderWidth: 3,
                tension: 0.4,
                pointRadius: 4,
                pointHoverRadius: 6,
                pointBackgroundColor: '#e74a3b',
            }
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: false // Kita pakai custom legend
            },
            tooltip: {
                mode: 'index',
                intersect: false,
                backgroundColor: 'rgba(0, 0, 0, 0.8)',
                padding: 12,
                titleFont: {
                    size: 14,
                    weight: 'bold'
                },
                bodyFont: {
                    size: 13
                },
                callbacks: {
                    label: function(context) {
                        return context.dataset.label + ': ' + context.parsed.y + ' item';
                    }
                }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    stepSize: 1,
                    font: {
                        size: 12
                    }
                },
                grid: {
                    color: 'rgba(0, 0, 0, 0.05)'
                }
            },
            x: {
                ticks: {
                    font: {
                        size: 12
                    }
                },
                grid: {
                    display: false
                }
            }
        },
        interaction: {
            mode: 'nearest',
            axis: 'x',
            intersect: false
        }
    }
});
</script>
@endsection
