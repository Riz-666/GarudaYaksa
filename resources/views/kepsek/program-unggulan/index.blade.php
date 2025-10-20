@extends('kepsek.kepsek-layouts.kepsek-app')
<title>@yield('title', 'Kelola Program Unggulan | ' . $siteSetting->nama_sekolah)</title>

@section('css')
    <link rel="stylesheet" href="{{ asset('css/kepsek/program-unggulan/program-unggulan.css') }}">
@endsection

@section('page-title', 'Kelola Program Unggulan')

@section('kepsek-body')
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="page-header">
            <div class="page-header-left">
                <h2><i class="fas fa-certificate"></i> Kelola Program Unggulan</h2>
                <p class="text-muted mb-0">Kelola program unggulan sekolah berdasarkan jenjang dan jenis</p>
            </div>
            <div class="page-header-right">
                <button class="btn-add" data-bs-toggle="modal" data-bs-target="#modalTambahProgram">
                    <i class="fas fa-plus-circle"></i> Tambah Program
                </button>
            </div>
        </div>

        <!-- Stats Row -->
        <div class="stats-row">
            <div class="stat-box kb">
                <div class="stat-icon"><i class="fas fa-baby"></i></div>
                <div class="stat-content">
                    <div class="stat-value">{{ $totalKb ?? 0 }}</div>
                    <div class="stat-label">KB</div>
                </div>
            </div>
            <div class="stat-box tk">
                <div class="stat-icon"><i class="fas fa-child"></i></div>
                <div class="stat-content">
                    <div class="stat-value">{{ $totalTk ?? 0 }}</div>
                    <div class="stat-label">TK</div>
                </div>
            </div>
            <div class="stat-box ekskul">
                <div class="stat-icon"><i class="fas fa-running"></i></div>
                <div class="stat-content">
                    <div class="stat-value">{{ $totalEkskul ?? 0 }}</div>
                    <div class="stat-label">Ekskul</div>
                </div>
            </div>
            <div class="stat-box kurikulum">
                <div class="stat-icon"><i class="fas fa-book-open"></i></div>
                <div class="stat-content">
                    <div class="stat-value">{{ $totalKurikulum ?? 0 }}</div>
                    <div class="stat-label">Kurikulum</div>
                </div>
            </div>
        </div>

        <!-- Search & Filter -->
        <div class="search-filter">
            <form method="GET" action="{{ route('kepsek.program-unggulan.index') }}" class="search-form">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="search-box">
                            <i class="fas fa-search"></i>
                            <input type="text" name="search" class="form-control" placeholder="Cari judul program..."
                                value="{{ request('search') }}">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <select name="nama_program" class="form-select">
                            <option value="">Semua Jenis Program</option>
                            <option value="kb" {{ request('nama_program') == 'kb' ? 'selected' : '' }}>KB</option>
                            <option value="tk" {{ request('nama_program') == 'tk' ? 'selected' : '' }}>TK</option>
                            <option value="ekskul" {{ request('nama_program') == 'ekskul' ? 'selected' : '' }}>Ekskul
                            </option>
                            <option value="Kurikulum" {{ request('nama_program') == 'Kurikulum' ? 'selected' : '' }}>
                                Kurikulum</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <div class="btn-group">
                            <button type="submit" class="btn-search">
                                <i class="fas fa-search"></i> Cari
                            </button>
                            @if (request('search') || request('nama_program'))
                                <a href="{{ route('kepsek.program-unggulan.index') }}" class="btn-reset">
                                    <i class="fas fa-redo"></i>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </form>
        </div>

        @if ($programs->isEmpty())
            <!-- Empty State -->
            <div class="empty-state">
                <div class="empty-icon">
                    <i class="fas fa-certificate"></i>
                </div>
                <h3>Belum Ada Program Unggulan</h3>
                <p>Tambahkan program unggulan sekolah untuk ditampilkan di website.</p>
                <button class="btn-add-empty" data-bs-toggle="modal" data-bs-target="#modalTambahProgram">
                    <i class="fas fa-plus-circle"></i> Tambah Sekarang
                </button>
            </div>
        @else
            <!-- Program Grid -->
            <div class="program-grid">
                @foreach ($programs as $item)
                    <div class="program-card"
                        onclick="previewMedia({{ $item->id }}, 'foto', '{{ asset('storage/' . $item->foto) }}', '{{ $item->judul }}')">
                        <div class="program-card-media">
                            @if ($item->foto)
                                <img src="{{ asset('storage/' . $item->foto) }}" alt="{{ $item->judul }}">
                                <div class="media-overlay">
                                    <i class="fas fa-search-plus"></i>
                                </div>
                            @else
                                <div class="no-image-placeholder">
                                    <i class="fas fa-image fa-3x"></i>
                                </div>
                            @endif
                            <div class="badge-program {{ $item->nama_program }}">
                                <i
                                    class="fas fa-{{ $item->nama_program == 'kb' ? 'baby' : ($item->nama_program == 'tk' ? 'child' : ($item->nama_program == 'ekskul' ? 'running' : 'book-open')) }}"></i>
                                {{ ucfirst($item->nama_program) }}
                            </div>
                        </div>
                        <div class="program-card-body">
                            <h5 class="program-title">{{ $item->judul }}</h5>
                            @if ($item->deskripsi)
                                <p class="program-desc">{{ Str::limit($item->deskripsi, 60) }}</p>
                            @endif
                            <div class="program-meta">
                                <span class="meta-item">
                                    <i class="fas fa-calendar"></i>
                                    {{ $item->created_at->format('d M Y') }}
                                </span>
                            </div>
                        </div>
                        <div class="program-card-footer" onclick="event.stopPropagation()">
                            <button class="btn-action view" onclick="viewProgram({{ $item->id }})"
                                title="Lihat Detail">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="btn-action edit" onclick="editProgram({{ $item->id }})" title="Edit">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn-action delete"
                                onclick="deleteProgram({{ $item->id }}, '{{ addslashes($item->judul) }}')"
                                title="Hapus">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="pagination-wrapper">
                {{ $programs->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
    <!-- Modal Preview Media -->
    <div class="modal fade" id="modalPreviewMedia" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content modal-preview">
                <div class="modal-header">
                    <h5 class="modal-title" id="previewTitle">Preview Gambar</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-0" id="previewMediaContent">
                    <div class="text-center py-5">
                        <div class="spinner-border text-primary" role="status"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal Tambah Program -->
    <div class="modal fade" id="modalTambahProgram" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-plus-circle"></i> Tambah Program Unggulan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="formTambahProgram" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="alert-info">
                            <i class="fas fa-info-circle"></i>
                            <p>Isi data program unggulan yang akan ditampilkan di halaman publik.</p>
                        </div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label"><i class="fas fa-layer-group"></i> Jenis Program <span
                                        class="text-danger">*</span></label>
                                <select class="form-select" name="nama_program" required>
                                    <option value="">Pilih Jenis</option>
                                    <option value="kb">KB</option>
                                    <option value="tk">TK</option>
                                    <option value="ekskul">Ekskul</option>
                                    <option value="Kurikulum">Kurikulum</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label"><i class="fas fa-heading"></i> Judul <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="judul" placeholder="Judul program..."
                                    required>
                            </div>
                            <div class="col-12">
                                <label class="form-label"><i class="fas fa-file-upload"></i> Foto (Opsional)</label>
                                <input type="file" class="form-control" name="foto" accept="image/*"
                                    onchange="previewFile(event, 'preview-tambah-program')">
                                <small class="text-muted">Format: JPG/PNG, maks 2MB</small>
                                <div class="preview-media" id="preview-tambah-program"></div>
                            </div>
                            <div class="col-12">
                                <label class="form-label"><i class="fas fa-align-left"></i> Deskripsi</label>
                                <textarea class="form-control" name="deskripsi" rows="3" placeholder="Deskripsi program..."></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="fas fa-times"></i> Batal
                        </button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Detail -->
    <div class="modal fade" id="modalDetailProgram" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-info-circle"></i> Detail Program</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="detailProgramContent">
                    <div class="text-center py-5">
                        <div class="spinner-border text-primary" role="status"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Edit -->
    <div class="modal fade" id="modalEditProgram" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-edit"></i> Edit Program</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="editProgramContent">
                    <div class="text-center py-5">
                        <div class="spinner-border text-primary" role="status"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
@section('scripts')
    <!-- Sertakan file JavaScript eksternal kamu -->
    <script src="{{ asset('js/kepsek/program/program.js') }}"></script> <!-- Sesuaikan path file -->
    <!-- Pastikan SweetAlert2 dan Bootstrap JS sudah disertakan di layout -->
@endsection
