@extends('kepsek.kepsek-layouts.kepsek-app')
<title>@yield('title', 'Kelola Pendaftaran | ' . $siteSetting->nama_sekolah)</title>
@section('css')
    <link rel="stylesheet" href="{{ asset('css/kepsek/pendaftaran/pendaftaran.css') }}">
@endsection
@section('page-title', 'Kelola Pendaftaran')
@section('kepsek-body')
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="page-header">
            <div class="page-header-left">
                <h2><i class="fas fa-clipboard-list"></i> Kelola Pendaftaran</h2>
                <p class="text-muted mb-0">Kelola dan verifikasi pendaftaran calon siswa baru</p>
            </div>
        </div>

        <!-- Stats Row -->
        <div class="stats-mini-row">
            <div class="stat-mini-box yellow">
                <div class="stat-mini-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="stat-mini-content">
                    <div class="stat-mini-value">{{ $totalDiajukan ?? 0 }}</div>
                    <div class="stat-mini-label">Menunggu Verifikasi</div>
                </div>
            </div>

            <div class="stat-mini-box blue">
                <div class="stat-mini-icon">
                    <i class="fas fa-spinner"></i>
                </div>
                <div class="stat-mini-content">
                    <div class="stat-mini-value">{{ $totalDiproses ?? 0 }}</div>
                    <div class="stat-mini-label">Sedang Diproses</div>
                </div>
            </div>

            <div class="stat-mini-box green">
                <div class="stat-mini-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stat-mini-content">
                    <div class="stat-mini-value">{{ $totalDiterima ?? 0 }}</div>
                    <div class="stat-mini-label">Diterima</div>
                </div>
            </div>

            <div class="stat-mini-box purple">
                <div class="stat-mini-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-mini-content">
                    <div class="stat-mini-value">{{ $totalPendaftaran ?? 0 }}</div>
                    <div class="stat-mini-label">Total Pendaftaran</div>
                </div>
            </div>
        </div>

        <!-- Search & Filter -->
        <div class="search-filter-section">
            <form method="GET" action="{{ route('kepsek.pendaftaran.index') }}" class="search-form">
                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="search-box">
                            <i class="fas fa-search"></i>
                            <input type="text" name="search" class="form-control"
                                placeholder="Cari nama siswa atau nomor pendaftaran..." value="{{ request('search') }}">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <select name="status" class="form-select">
                            <option value="">Semua Status</option>
                            <option value="diajukan" {{ request('status') == 'diajukan' ? 'selected' : '' }}>Diajukan
                            </option>
                            <option value="diproses" {{ request('status') == 'diproses' ? 'selected' : '' }}>Diproses
                            </option>
                            <option value="diterima" {{ request('status') == 'diterima' ? 'selected' : '' }}>Diterima
                            </option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="program" class="form-select">
                            <option value="">Semua Program</option>
                            <option value="kb_a" {{ request('program') == 'kb_a' ? 'selected' : '' }}>KB A</option>
                            <option value="kb_b" {{ request('program') == 'kb_b' ? 'selected' : '' }}>KB B</option>
                            <option value="tk_a" {{ request('program') == 'tk_a' ? 'selected' : '' }}>TK A</option>
                            <option value="tk_b" {{ request('program') == 'tk_b' ? 'selected' : '' }}>TK B</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <div class="btn-group-search">
                            <button type="submit" class="btn btn-search">
                                <i class="fas fa-search"></i> Cari
                            </button>
                            @if (request('search') || request('status') || request('program'))
                                <a href="{{ route('kepsek.pendaftaran.index') }}" class="btn btn-reset">
                                    <i class="fas fa-redo"></i> Reset
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </form>
        </div>

        @if ($pendaftaran->isEmpty())
            <!-- Empty State -->
            <div class="empty-state">
                <div class="empty-icon">
                    <i class="fas fa-inbox"></i>
                </div>
                <h3>Belum Ada Pendaftaran</h3>
                <p>Tidak ada pendaftaran yang sesuai dengan filter atau pencarian Anda.</p>
            </div>
        @else
            <!-- Pendaftaran Cards Grid -->
            <div class="pendaftaran-grid">
                @foreach ($pendaftaran as $item)
                    <div class="pendaftaran-card">
                        <!-- Card Header -->
                        <div class="card-header-custom">
                            <div class="card-header-left">
                                <div class="status-icon-mini {{ strtolower($item->status) }}">
                                    @if ($item->status == 'diajukan')
                                        <i class="fas fa-clock"></i>
                                    @elseif($item->status == 'diproses')
                                        <i class="fas fa-spinner fa-spin"></i>
                                    @else
                                        <i class="fas fa-check-circle"></i>
                                    @endif
                                </div>
                                <div>
                                    <h5 class="card-title">{{ $item->nama_siswa }}</h5>
                                    <p class="card-subtitle">{{ $item->no_pendaftaran }}</p>
                                </div>
                            </div>
                            <div class="card-header-right">
                                @if ($item->status == 'diajukan')
                                    <span class="badge-status-mini pending">Menunggu</span>
                                @elseif($item->status == 'diproses')
                                    <span class="badge-status-mini processing">Diproses</span>
                                @else
                                    <span class="badge-status-mini accepted">Diterima</span>
                                @endif
                            </div>
                        </div>

                        <!-- Card Body -->
                        <div class="card-body-custom">
                            <!-- Timeline Mini -->
                            <div class="timeline-mini">
                                <div
                                    class="timeline-step {{ $item->status == 'diajukan' || $item->status == 'diproses' || $item->status == 'diterima' ? 'completed' : '' }}">
                                    <div class="timeline-dot"></div>
                                    <span>Diajukan</span>
                                </div>
                                <div
                                    class="timeline-step {{ $item->status == 'diproses' || $item->status == 'diterima' ? 'completed' : '' }}">
                                    <div class="timeline-dot"></div>
                                    <span>Diproses</span>
                                </div>
                                <div class="timeline-step {{ $item->status == 'diterima' ? 'completed' : '' }}">
                                    <div class="timeline-dot"></div>
                                    <span>Diterima</span>
                                </div>
                            </div>

                            <!-- Info Grid -->
                            <div class="info-grid">
                                <div class="info-item-mini">
                                    <i class="fas fa-graduation-cap"></i>
                                    <div>
                                        <small>Program</small>
                                        <strong>{{ $item->program_name }}</strong>
                                    </div>
                                </div>
                                <div class="info-item-mini">
                                    <i class="fas fa-calendar"></i>
                                    <div>
                                        <small>Tahun Ajaran</small>
                                        <strong>{{ $item->tahun_ajaran }}/{{ $item->tahun_ajaran + 1 }}</strong>
                                    </div>
                                </div>
                                <div class="info-item-mini">
                                    <i class="fas fa-venus-mars"></i>
                                    <div>
                                        <small>Jenis Kelamin</small>
                                        <strong>{{ $item->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</strong>
                                    </div>
                                </div>
                                <div class="info-item-mini">
                                    <i class="fas fa-phone"></i>
                                    <div>
                                        <small>No. HP Ortu</small>
                                        <strong>{{ $item->hp_ortu }}</strong>
                                    </div>
                                </div>
                            </div>

                            <!-- Tanggal -->
                            <div class="card-date">
                                <i class="fas fa-clock"></i>
                                <span>Diajukan {{ $item->created_at->diffForHumans() }}</span>
                            </div>
                        </div>

                        <div class="card-footer-custom">
                            <button class="btn-action-mini detail" data-bs-toggle="popover" data-bs-trigger="hover"
                                data-bs-content="Lihat detail pendaftaran" onclick="viewDetail({{ $item->id }})">
                                <i class="fas fa-eye"></i>
                            </button>

                            @if ($item->status == 'diajukan')
                                <button class="btn-action-mini process" data-bs-toggle="popover" data-bs-trigger="hover"
                                    data-bs-content="Proses pendaftaran"
                                    onclick="updateStatus({{ $item->id }}, 'diproses')">
                                    <i class="fas fa-spinner"></i>
                                </button>
                            @endif

                            @if ($item->status == 'diproses')
                                <button class="btn-action-mini accept" data-bs-toggle="popover" data-bs-trigger="hover"
                                    data-bs-content="Terima pendaftaran"
                                    onclick="updateStatus({{ $item->id }}, 'diterima')">
                                    <i class="fas fa-check"></i>
                                </button>
                            @endif

                            @if ($item->status == 'diterima')
                                <a href="{{ route('kepsek.pendaftaran.view-dokumen', $item->id) }}" target="_blank"
                                    class="btn-action-mini dokumen" data-bs-toggle="popover" data-bs-trigger="hover"
                                    data-bs-content="Lihat Dokumen Data Siswa">
                                    <i class="fas fa-file-pdf"></i>
                                </a>
                            @endif

                            <button class="btn-action-mini edit" data-bs-toggle="popover" data-bs-trigger="hover"
                                data-bs-content="Edit status" onclick="editStatus({{ $item->id }})">
                                <i class="fas fa-edit"></i>
                            </button>

                            <!-- PERBAIKAN: Hapus parameter nama, tambahkan data-nama -->
                            <button class="btn-action-mini delete" data-bs-toggle="popover" data-bs-trigger="hover"
                                data-bs-content="Hapus pendaftaran" onclick="deletePendaftaran({{ $item->id }})"
                                data-nama="{{ $item->nama_siswa }}">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>


                    </div>
                @endforeach
            </div>

            <div class="d-flex justify-content-center mt-4">
                {{ $pendaftaran->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>

    <!-- Modal Detail (akan di-load via AJAX) -->
    <div class="modal fade" id="modalDetail" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-file-alt"></i> Detail Pendaftaran</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="detailContent">
                    <div class="text-center py-5">
                        <div class="spinner-border text-primary" role="status"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Edit Status -->
    <div class="modal fade" id="modalEditStatus" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-edit"></i> Edit Status Pendaftaran</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="formEditStatus">
                    <div class="modal-body">
                        <input type="hidden" id="edit_pendaftaran_id">
                        <div class="mb-3">
                            <label class="form-label">Status Pendaftaran</label>
                            <select class="form-select" id="edit_status" required>
                                <option value="diajukan">Diajukan</option>
                                <option value="diproses">Diproses</option>
                                <option value="diterima">Diterima</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
@section('scripts')
    <!-- Sertakan file JavaScript eksternal kamu -->
    <script src="{{ asset('js/kepsek/pendaftaran/pendaftaran.js') }}"></script> <!-- Sesuaikan path file -->
    <!-- Pastikan SweetAlert2 dan Bootstrap JS sudah disertakan di layout -->
@endsection
