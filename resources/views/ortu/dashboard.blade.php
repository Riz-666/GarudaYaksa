@extends('ortu.ortu-layouts.ortu-app')
<title>@yield('title', 'Dashboard | '.$siteSetting->nama_sekolah)</title>
@section('css')
    <link rel="stylesheet" href="{{ asset('css/ortu/dashboard.css') }}">
@endsection
@section('ortu-body')
    <!-- Stats Grid -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-card-header">
                <div class="stat-icon blue">
                    <i class="fas fa-user-graduate"></i>
                </div>
                <span class="stat-badge info">Aktif</span>
            </div>
            <div class="stat-value">{{ $formulirMenunggu ?? 0 }}</div>
            <div class="stat-label">Calon Siswa Terdaftar</div> <!-- Label ini mungkin perlu disesuaikan, apakah jumlah total atau yang aktif? -->
        </div>

        <div class="stat-card">
            <div class="stat-card-header">
                <div class="stat-icon orange">
                    <i class="fas fa-file-alt"></i>
                </div>
                <span class="stat-badge warning">Pending</span>
            </div>
            <div class="stat-value">{{ $formulirMenunggu ?? 0 }}</div> <!-- Gunakan jumlah yang sama untuk formulir menunggu -->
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
    <!-- Welcome Card - Update dengan info kuota -->
<div class="content-card">
    <div class="content-card-header">
        <h5><i class="fas fa-info-circle text-primary"></i> Selamat Datang di Portal Orang Tua</h5>
    </div>
    <p>Halo, <strong>{{ Auth::user()->nama }}</strong>! Selamat datang di portal pendaftaran {{ $siteSetting->nama_sekolah }}.</p>

    <!-- ✅ TAMBAHKAN INFO KUOTA -->
    @php
        $pendingCount = \App\Models\Pendaftaran::where('user_id', Auth::id())
            ->whereIn('status', ['diajukan', 'diproses'])
            ->count();
        $hasReachedMax = $pendingCount >= 3;
        $sisaSlot = 3 - $pendingCount;
    @endphp

    @if($hasReachedMax)
        <div class="alert alert-warning d-flex align-items-center mb-3" role="alert">
            <i class="fas fa-exclamation-triangle me-3" style="font-size: 1.5rem;"></i>
            <div>
                <strong>Kuota Pendaftaran Penuh!</strong><br>
                <small>Anda sudah mendaftarkan 3 anak dan sedang menunggu verifikasi. Anda tidak dapat membuat pendaftaran baru hingga salah satu pendaftaran disetujui atau ditolak.</small>
            </div>
        </div>
    @elseif($pendingCount > 0)
        <div class="alert alert-info d-flex align-items-center mb-3" role="alert">
            <i class="fas fa-info-circle me-3" style="font-size: 1.5rem;"></i>
            <div>
                <strong>Sisa Kuota Pendaftaran: {{ $sisaSlot }} dari 3</strong><br>
                <small>Anda masih dapat mendaftarkan {{ $sisaSlot }} anak lagi.</small>
            </div>
        </div>
    @endif

    <p>Di sini Anda dapat:</p>
    <ul>
        <li>Mengisi formulir pendaftaran untuk calon siswa baru</li>
        <li>Memantau status pendaftaran secara real-time</li>
        <li>Melihat informasi penting terkait proses penerimaan</li>
        <li>Memberikan Testimoni</li>
    </ul>
    <div class="mt-4">
        @if($hasReachedMax)
            <button class="btn btn-secondary" disabled style="opacity: 0.6;">
                <i class="fas fa-ban"></i> Kuota Pendaftaran Penuh
            </button>
            <a href="{{ Route('ortu.status') }}" class="btn btn-info">
                <i class="fas fa-clipboard-check"></i> Cek Status Pendaftaran
            </a>
        @else
            <a href="{{ Route('ortu.formulir.index') }}" class="btn btn-primary"
                style="background: linear-gradient(135deg, var(--primary-red), var(--orange)); border: none;">
                <i class="fas fa-plus-circle"></i> Mulai Pendaftaran
                @if($pendingCount > 0)
                    <span class="badge bg-light text-dark ms-2">{{ $sisaSlot }} slot tersisa</span>
                @endif
            </a>
        @endif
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
