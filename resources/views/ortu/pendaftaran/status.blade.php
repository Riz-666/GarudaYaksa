@extends('ortu.ortu-layouts.ortu-app')
<title>@yield('title', 'Status Pendaftaran | ' . $siteSetting->nama_sekolah)</title>
@section('css')
    <link rel="stylesheet" href="{{ asset('css/ortu/pendaftaran/status.css') }}">
@endsection
@section('ortu-body')

    <div class="container-fluid">
        <!-- Page Header -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h2 class="mb-1">Status Pendaftaran</h2>
                        <p class="text-muted mb-0">Pantau status pendaftaran calon siswa Anda</p>
                    </div>
                    <a href="{{ route('ortu.dashboard') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>
        </div>

        <!-- Search Form -->
        <div class="row mb-4">
            <div class="col-md-6">
                <form method="GET" action="{{ route('ortu.status') }}">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control"
                            placeholder="Cari berdasarkan nama siswa..." value="{{ request('search') }}">
                        <button class="btn btn-outline-secondary" type="submit">
                            <i class="fas fa-search"></i> Cari
                        </button>
                        <!-- Tombol Clear -->
                        @if (request('search'))
                            <a href="{{ route('ortu.status') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-times"></i>
                            </a>
                        @endif
                    </div>
                </form>
            </div>
        </div>

        @if ($pendaftaran->isEmpty())
            <!-- Empty State -->
            <div class="row">
                <div class="col-12">
                    <div class="empty-state">
                        <div class="empty-icon">
                            <i class="fas fa-clipboard-list"></i>
                        </div>
                        <h3>Belum Ada Pendaftaran</h3>
                        <p>Anda belum memiliki riwayat pendaftaran. Mulai daftarkan calon siswa sekarang!</p>
                        <a href="{{ route('ortu.formulir.index') }}" class="btn-primary-custom">
                            <i class="fas fa-plus-circle"></i> Daftar Sekarang
                        </a>
                    </div>
                </div>
            </div>
        @else
            <!-- Status Cards -->
            <div class="row">
                @foreach ($pendaftaran as $item)
                    <div class="col-lg-12 mb-4">
                        <div class="status-card">
                            <!-- Badge "Telah Diperbarui" -->
                            @if ($item->updated_at->gt($item->created_at))
                                <div class="updated-badge">
                                    <i class="fas fa-sync-alt"></i>Status Diperbarui
                                    ({{ \Carbon\Carbon::parse($item->updated_at)->translatedFormat('d F Y') }})
                                </div>
                            @endif
                            <!-- Card Header -->
                            <div class="status-header">
                                <div class="status-header-left">
                                    <div class="status-icon {{ strtolower($item->status) }}">
                                        @if ($item->status == 'diajukan')
                                            <i class="fas fa-clock"></i>
                                        @elseif($item->status == 'diproses')
                                            <i class="fas fa-spinner"></i>
                                        @elseif($item->status == 'diterima')
                                            <i class="fas fa-check-circle"></i>
                                        @endif
                                    </div>
                                    <div>
                                        <h5 class="mb-1">{{ $item->nama_siswa }}</h5>
                                        <div class="status-meta">
                                            <span class="badge-no">No: {{ $item->no_pendaftaran }}</span>
                                            <span class="divider">•</span>
                                            <span>{{ $item->program_name }}</span>
                                            <span class="divider">•</span>
                                            <span>Tahun Ajaran
                                                {{ $item->tahun_ajaran }}/{{ $item->tahun_ajaran + 1 }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="status-header-right">
                                    @if ($item->status == 'diajukan')
                                        <span class="status-badge pending">
                                            <i class="fas fa-clock"></i> Menunggu Verifikasi
                                        </span>
                                    @elseif($item->status == 'diproses')
                                        <span class="status-badge processing">
                                            <i class="fas fa-spinner fa-spin"></i> Sedang Diproses
                                        </span>
                                    @elseif($item->status == 'diterima')
                                        <span class="status-badge accepted">
                                            <i class="fas fa-check-circle"></i> Diterima
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <!-- Timeline -->
                            <div class="status-timeline">
                                <div
                                    class="timeline-item {{ $item->status == 'diajukan' || $item->status == 'diproses' || $item->status == 'diterima' ? 'completed' : '' }}">
                                    <div class="timeline-icon">
                                        <i class="fas fa-file-alt"></i>
                                    </div>
                                    <div class="timeline-content">
                                        <h6>Pendaftaran Diajukan</h6>
                                        <p>{{ $item->created_at->format('d F Y, H:i') }} WIB</p>
                                    </div>
                                </div>

                                <div
                                    class="timeline-item {{ $item->status == 'diproses' || $item->status == 'diterima' ? 'completed' : ($item->status == 'diajukan' ? 'active' : '') }}">
                                    <div class="timeline-icon">
                                        <i class="fas fa-search"></i>
                                    </div>
                                    <div class="timeline-content">
                                        <h6>Verifikasi Dokumen</h6>
                                        @if ($item->status == 'diproses' || $item->status == 'diterima')
                                            <p>Dokumen sedang diverifikasi</p>
                                        @else
                                            <p>Menunggu verifikasi</p>
                                        @endif
                                    </div>
                                </div>

                                <div
                                    class="timeline-item {{ $item->status == 'diterima' ? 'completed' : ($item->status == 'diproses' ? 'active' : '') }}">
                                    <div class="timeline-icon">
                                        <i class="fas fa-user-check"></i>
                                    </div>
                                    <div class="timeline-content">
                                        <h6>Keputusan Penerimaan</h6>
                                        @if ($item->status == 'diterima')
                                            <p>Selamat! Pendaftaran Anda diterima</p>
                                        @else
                                            <p>Menunggu keputusan</p>
                                        @endif
                                    </div>
                                </div>

                                <div class="timeline-item {{ $item->status == 'diterima' ? 'active' : '' }}">
                                    <div class="timeline-icon">
                                        <i class="fas fa-graduation-cap"></i>
                                    </div>
                                    <div class="timeline-content">
                                        <h6>Registrasi Ulang</h6>
                                        @if ($item->status == 'diterima')
                                            <p>Silakan lakukan registrasi ulang</p>
                                        @else
                                            <p>Menunggu penerimaan</p>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <!-- Card Body -->
                            <div class="status-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="info-item">
                                            <i class="fas fa-user-circle"></i>
                                            <div>
                                                <small>Nama Lengkap</small>
                                                <strong>{{ $item->nama_siswa }}</strong>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="info-item">
                                            <i class="fas fa-id-card"></i>
                                            <div>
                                                <small>NIK</small>
                                                <strong>{{ $item->nik_siswa }}</strong>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="info-item">
                                            <i class="fas fa-birthday-cake"></i>
                                            <div>
                                                <small>Tempat, Tanggal Lahir</small>
                                                <strong>
                                                    @if ($item->ttl_siswa)
                                                        @php
                                                            // 1. Pisahkan string berdasarkan koma
                                                            $parts = explode(',', $item->ttl_siswa, 2);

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
                                                            $translatedDatePart = str_replace(
                                                                $bulanInggris,
                                                                $bulanIndonesia,
                                                                $datePart,
                                                            );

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
                                                </strong>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="info-item">
                                            <i class="fas fa-venus-mars"></i>
                                            <div>
                                                <small>Jenis Kelamin</small>
                                                <strong>{{ $item->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</strong>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="info-item">
                                            <i class="fas fa-users"></i>
                                            <div>
                                                <small>Nama Orang Tua</small>
                                                <strong>{{ $item->nama_ayah }} & {{ $item->nama_ibu }}</strong>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="info-item">
                                            <i class="fas fa-phone"></i>
                                            <div>
                                                <small>No. HP</small>
                                                <strong>{{ $item->hp_ortu }}</strong>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Card Footer -->
                            <div class="status-footer">
                                <div class="footer-info">
                                    <i class="fas fa-calendar-alt"></i>
                                    Diajukan pada {{ $item->created_at->format('d F Y, H:i') }} WIB
                                </div>
                                <div class="footer-actions">
                                    <!-- Tombol Lihat Detail untuk semua status -->
                                    <a href="{{ route('ortu.formulir.show', $item->id) }}" class="btn-detail">
                                        <i class="fas fa-eye"></i> Lihat Detail
                                    </a>

                                    <!-- Tombol khusus untuk status DITERIMA -->
                                    @if ($item->status == 'diterima')
                                        <!-- Preview Surat di Browser -->
                                        <a href="{{ route('ortu.formulir.view-surat', $item->id) }}" class="btn-preview"
                                            target="_blank" title="Lihat surat penerimaan">
                                            <i class="fas fa-file-pdf"></i> Lihat Surat
                                        </a>

                                        <!-- Download Surat - Trigger Function dengan onclick -->
                                        <a href="javascript:void(0);" onclick="downloadSuratPenerimaan({{ $item->id }})" class="btn-download" title="Download surat penerimaan">
                                            <i class="fas fa-download"></i> Download Surat
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <!-- Load External JS -->
    <script src="{{ asset('js/ortu/pendaftaran/status.js') }}"></script>
@endsection
