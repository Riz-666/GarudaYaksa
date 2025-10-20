<!DOCTYPE html>
@extends('kepsek.kepsek-layouts.kepsek-app')

@section('title', 'Kelola Testimoni | KB - TK Garuda Yaksa')

@section('css')
    <link rel="stylesheet" href="{{ asset('css/kepsek/testimoni/testimoni.css') }}">
@endsection

@section('kepsek-body')
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="page-header">
            <div class="page-header-left">
                <h2><i class="fas fa-comments"></i> Kelola Testimoni</h2>
                <p class="text-muted mb-0">Review testimoni dari orang tua siswa</p>
            </div>
            <div class="page-header-right">
                <button class="btn-refresh" onclick="location.reload()">
                    <i class="fas fa-sync-alt"></i> Refresh
                </button>
            </div>
        </div>

        <!-- Stats Row -->
        <div class="stats-testimoni-row">
            <div class="stat-testimoni-box total">
                <div class="stat-testimoni-icon">
                    <i class="fas fa-comments"></i>
                </div>
                <div class="stat-testimoni-content">
                    <div class="stat-testimoni-value">{{ $totalTestimoni ?? 0 }}</div>
                    <div class="stat-testimoni-label">Total Testimoni</div>
                </div>
            </div>

            <div class="stat-testimoni-box pending">
                <div class="stat-testimoni-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="stat-testimoni-content">
                    <div class="stat-testimoni-value">{{ $totalMenunggu ?? 0 }}</div>
                    <div class="stat-testimoni-label">Menunggu Review</div>
                </div>
            </div>

            <div class="stat-testimoni-box approved">
                <div class="stat-testimoni-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stat-testimoni-content">
                    <div class="stat-testimoni-value">{{ $totalDisetujui ?? 0 }}</div>
                    <div class="stat-testimoni-label">Disetujui</div>
                </div>
            </div>

            <div class="stat-testimoni-box featured">
                <div class="stat-testimoni-icon">
                    <i class="fas fa-star"></i>
                </div>
                <div class="stat-testimoni-content">
                    <div class="stat-testimoni-value">{{ $totalFeatured ?? 0 }}</div>
                    <div class="stat-testimoni-label">Unggulan</div>
                </div>
            </div>
        </div>

        <!-- Filter Tabs -->
        <div class="filter-tabs">
            <button class="tab-btn {{ request('filter') == '' || !request('filter') ? 'active' : '' }}"
                onclick="window.location.href='{{ route('kepsek.testimoni.index') }}'">
                <i class="fas fa-list"></i> Semua ({{ $totalTestimoni }})
            </button>
            <button class="tab-btn {{ request('filter') == 'menunggu' ? 'active' : '' }}"
                onclick="window.location.href='{{ route('kepsek.testimoni.index', ['filter' => 'menunggu']) }}'">
                <i class="fas fa-clock"></i> Menunggu ({{ $totalMenunggu }})
            </button>
            <button class="tab-btn {{ request('filter') == 'disetujui' ? 'active' : '' }}"
                onclick="window.location.href='{{ route('kepsek.testimoni.index', ['filter' => 'disetujui']) }}'">
                <i class="fas fa-check-circle"></i> Disetujui ({{ $totalDisetujui }})
            </button>
            <button class="tab-btn {{ request('filter') == 'featured' ? 'active' : '' }}"
                onclick="window.location.href='{{ route('kepsek.testimoni.index', ['filter' => 'featured']) }}'">
                <i class="fas fa-star"></i> Unggulan ({{ $totalFeatured }})
            </button>
        </div>

        <!-- Search Bar -->
        <div class="search-filter-testimoni">
            <form method="GET" action="{{ route('kepsek.testimoni.index') }}" class="search-form-testimoni">
                <div class="row g-3 align-items-end">
                    <div class="col-md-10">
                        <div class="search-box-testimoni">
                            <i class="fas fa-search"></i>
                            <input type="text" name="search" class="form-control"
                                placeholder="Cari nama orang tua atau isi testimoni..." value="{{ request('search') }}">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="btn-group-testimoni">
                            <button type="submit" class="btn btn-search-testimoni">
                                <i class="fas fa-search"></i> Cari
                            </button>
                            @if (request('search'))
                                <a href="{{ route('kepsek.testimoni.index', ['filter' => request('filter')]) }}"
                                    class="btn btn-reset-testimoni">
                                    <i class="fas fa-redo"></i>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </form>
        </div>

        @if ($testimoni->isEmpty())
            <!-- Empty State -->
            <div class="empty-state-testimoni">
                <div class="empty-icon-testimoni">
                    <i class="fas fa-comments"></i>
                </div>
                <h3>Belum Ada Testimoni</h3>
                <p>Belum ada testimoni yang masuk dari orang tua siswa.</p>
            </div>
        @else
            <!-- Testimoni Grid -->
            <div class="testimoni-grid">
                @foreach ($testimoni as $item)
                    <div
                        class="testimoni-card {{ $item->approved_at ? 'approved' : 'pending' }} {{ $item->is_featured ? 'featured' : '' }}">
                        <!-- Header Card -->
                        <div class="testimoni-card-header">
                            <div class="testimoni-avatar">
                                <i class="fas fa-user-circle"></i>
                            </div>
                            <div class="testimoni-user-info">
                                <h5 class="testimoni-user-name">
                                    {{ $item->user->nama ?? 'Tidak Diketahui' }}</h5>
                                <p class="testimoni-user-role">Orang Tua dari
                                    <strong>{{ $item->pendaftaran->nama_siswa ?? '-' }}</strong></p>
                                <span class="testimoni-date">
                                    <i class="fas fa-calendar"></i> {{ $item->created_at->format('d M Y, H:i') }}
                                </span>
                            </div>

                            <!-- Badge Status -->
                            <div class="badge-wrapper">
                                @if ($item->approved_at)
                                    <span class="badge-status approved">
                                        <i class="fas fa-check-circle"></i> Disetujui
                                    </span>
                                @else
                                    <span class="badge-status pending">
                                        <i class="fas fa-clock"></i> Menunggu
                                    </span>
                                @endif

                                @if ($item->is_featured)
                                    <span class="badge-featured">
                                        <i class="fas fa-star"></i> Unggulan
                                    </span>
                                @endif
                            </div>
                        </div>

                        <!-- Body Card -->
                        <div class="testimoni-card-body">
                            <div class="testimoni-content">
                                <i class="fas fa-quote-left quote-icon"></i>
                                <p class="testimoni-text">{{ $item->isi }}</p>
                                <i class="fas fa-quote-right quote-icon"></i>
                            </div>
                        </div>

                        <!-- Footer Card -->
                        <div class="testimoni-card-footer">
                            @if ($item->approved_at)
                                <div class="approval-info">
                                    <i class="fas fa-user-check"></i>
                                    <span>Disetujui oleh <strong>{{ $item->approvedBy->name ?? 'Admin' }}</strong>
                                        pada {{ $item->approved_at->format('d M Y, H:i') }}</span>
                                </div>
                            @endif

                            <div class="action-buttons">
                                @if (!$item->approved_at)
                                    <button class="btn-action approve" onclick="approveTestimoni({{ $item->id }})"
                                        title="Setujui">
                                        <i class="fas fa-check"></i> Setujui
                                    </button>
                                @endif

                                <button class="btn-action {{ $item->is_featured ? 'unfeature' : 'feature' }}"
                                    onclick="toggleFeatured({{ $item->id }}, {{ $item->is_featured ? 'false' : 'true' }})"
                                    title="{{ $item->is_featured ? 'Hapus dari Unggulan' : 'Jadikan Unggulan' }}">
                                    <i class="fas fa-star"></i> {{ $item->is_featured ? 'Hapus Unggulan' : 'Unggulan' }}
                                </button>

                                <button class="btn-action detail" onclick="viewDetail({{ $item->id }})"
                                    title="Lihat Detail">
                                    <i class="fas fa-eye"></i> Detail
                                </button>

                                <button class="btn-action delete"
                                    onclick="deleteTestimoni({{ $item->id }}, '{{ $item->pendaftaran->nama_ayah ?? $item->pendaftaran->nama_ibu ?? 'Testimoni' }}')"
                                    title="Hapus">
                                    <i class="fas fa-trash"></i> Hapus
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="pagination-wrapper-testimoni">
                {{ $testimoni->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>

    <!-- Modal Detail Testimoni -->
    <div class="modal fade" id="modalDetailTestimoni" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-info-circle"></i> Detail Testimoni</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="detailTestimoniContent">
                    <div class="text-center py-5">
                        <div class="spinner-border text-primary" role="status"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('scripts')
    <script>
        // Approve Testimoni
        function approveTestimoni(id) {
            Swal.fire({
                title: 'Setujui Testimoni?',
                text: 'Testimoni ini akan ditampilkan di halaman publik.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#28a745',
                cancelButtonColor: '#6c757d',
                confirmButtonText: '<i class="fas fa-check"></i> Ya, Setujui!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch(`/kepsek/testimoni/${id}/approve`, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Accept': 'application/json'
                            }
                        })
                        .then(response => response.json())
                        .then(data => {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil!',
                                text: data.message,
                                confirmButtonColor: '#b10d14'
                            }).then(() => location.reload());
                        })
                        .catch(error => {
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal!',
                                text: 'Terjadi kesalahan saat menyetujui testimoni.',
                                confirmButtonColor: '#b10d14'
                            });
                        });
                }
            });
        }

        // Toggle Featured
        function toggleFeatured(id, isFeatured) {
            const action = isFeatured ? 'jadikan unggulan' : 'hapus dari unggulan';
            const title = isFeatured ? 'Jadikan Unggulan?' : 'Hapus dari Unggulan?';

            Swal.fire({
                title: title,
                text: `Testimoni ini akan ${action}.`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#f7931b',
                cancelButtonColor: '#6c757d',
                confirmButtonText: '<i class="fas fa-star"></i> Ya!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch(`/kepsek/testimoni/${id}/toggle-featured`, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Accept': 'application/json'
                            }
                        })
                        .then(response => response.json())
                        .then(data => {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil!',
                                text: data.message,
                                confirmButtonColor: '#b10d14'
                            }).then(() => location.reload());
                        })
                        .catch(error => {
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal!',
                                text: 'Terjadi kesalahan saat mengubah status unggulan.',
                                confirmButtonColor: '#b10d14'
                            });
                        });
                }
            });
        }

        // View Detail
        function viewDetail(id) {
            fetch(`/kepsek/testimoni/${id}`)
                .then(response => response.text())
                .then(html => {
                    document.getElementById('detailTestimoniContent').innerHTML = html;
                    new bootstrap.Modal(document.getElementById('modalDetailTestimoni')).show();
                })
                .catch(error => {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal!',
                        text: 'Tidak dapat memuat detail testimoni.',
                        confirmButtonColor: '#b10d14'
                    });
                });
        }

        // Delete Testimoni
        function deleteTestimoni(id, nama) {
            Swal.fire({
                title: 'Hapus Testimoni?',
                html: `Apakah Anda yakin ingin menghapus testimoni dari <strong>"${nama}"</strong>?<br><small class="text-muted">Data akan dipindahkan ke tempat sampah.</small>`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: '<i class="fas fa-trash"></i> Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch(`/kepsek/testimoni/${id}`, {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Accept': 'application/json'
                            }
                        })
                        .then(response => response.json())
                        .then(data => {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil!',
                                text: data.message,
                                confirmButtonColor: '#b10d14'
                            }).then(() => location.reload());
                        })
                        .catch(error => {
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal!',
                                text: 'Terjadi kesalahan saat menghapus testimoni.',
                                confirmButtonColor: '#b10d14'
                            });
                        });
                }
            });
        }
    </script>
@endsection
