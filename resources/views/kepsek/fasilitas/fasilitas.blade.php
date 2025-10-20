<!-- File: resources/views/kepsek/fasilitas/fasilitas.blade.php -->
@extends('kepsek.kepsek-layouts.kepsek-app')
<title>@yield('title', 'Kelola Fasilitas | ' . $siteSetting->nama_sekolah)</title>
@section('css')
    <link rel="stylesheet" href="{{ asset('css/kepsek/fasilitas/fasilitas.css') }}"> <!-- Ganti CSS jika ingin berbeda -->
@endsection
@section('page-title', 'Kelola Fasilitas')
@section('kepsek-body')
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="page-header">
            <div class="page-header-left">
                <h2><i class="fas fa-school"></i> Kelola Fasilitas</h2>
                <p class="text-muted mb-0">Kelola informasi dan dokumentasi fasilitas sekolah</p>
            </div>
            <div class="page-header-right">
                <button class="btn-add" data-bs-toggle="modal" data-bs-target="#modalTambahFasilitas">
                    <i class="fas fa-plus-circle"></i> Tambah Fasilitas
                </button>
            </div>
        </div>
        <!-- Stats Row -->
        <div class="stats-fasilitas-row">
            <div class="stat-fasilitas-box blue">
                <div class="stat-fasilitas-icon">
                    <i class="fas fa-school"></i>
                </div>
                <div class="stat-fasilitas-content">
                    <div class="stat-fasilitas-value">{{ $totalFasilitas ?? 0 }}</div>
                    <div class="stat-fasilitas-label">Total Fasilitas</div>
                </div>
            </div>
        </div>
        <!-- Search -->
        <div class="search-filter-fasilitas">
            <form method="GET" action="{{ route('kepsek.fasilitas.index') }}" class="search-form-fasilitas">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="search-box-fasilitas">
                            <i class="fas fa-search"></i>
                            <input type="text" name="search" class="form-control" placeholder="Cari nama fasilitas..."
                                value="{{ request('search') }}">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="btn-group-fasilitas">
                            <button type="submit" class="btn btn-search-fasilitas">
                                <i class="fas fa-search"></i> Cari
                            </button>
                            @if (request('search'))
                                <a href="{{ route('kepsek.fasilitas.index') }}" class="btn btn-reset-fasilitas">
                                    <i class="fas fa-redo"></i>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </form>
        </div>
        @if ($fasilitasList->isEmpty())
            <!-- Empty State -->
            <div class="empty-state-fasilitas">
                <div class="empty-icon-fasilitas">
                    <i class="fas fa-school"></i>
                </div>
                <h3>Belum Ada Data Fasilitas</h3>
                <p>Mulai tambahkan informasi dan foto dokumentasi fasilitas sekolah.</p>
                <button class="btn-add-empty" data-bs-toggle="modal" data-bs-target="#modalTambahFasilitas">
                    <i class="fas fa-plus-circle"></i> Tambah Sekarang
                </button>
            </div>
        @else
            <!-- Fasilitas Grid -->
            <div class="fasilitas-grid">
                @foreach ($fasilitasList as $item)
                    <div class="fasilitas-card"
                        onclick="previewFasilitas({{ $item->id }}, '{{ $item->foto_url }}', '{{ $item->nama_fasilitas }}')">
                        <div class="fasilitas-card-media">
                            @if ($item->foto)
                                <img src="{{ $item->foto_url }}" alt="{{ $item->nama_fasilitas }}">
                                <div class="media-overlay">
                                    <i class="fas fa-search-plus"></i>
                                </div>
                            @else
                                <div class="no-image-placeholder">
                                    <i class="fas fa-image"></i>
                                    <span>No Image</span>
                                </div>
                                <div class="media-overlay">
                                    <i class="fas fa-search-plus"></i>
                                </div>
                            @endif
                        </div>
                        <div class="fasilitas-card-body">
                            <h5 class="fasilitas-title">{{ $item->nama_fasilitas }}</h5>
                            @if ($item->deskripsi)
                                <p class="fasilitas-deskripsi">{{ Str::limit($item->deskripsi, 100) }}</p>
                            @endif
                            <div class="fasilitas-meta">
                                <span class="meta-item">
                                    <i class="fas fa-calendar"></i>
                                    {{ $item->created_at?->format('d M Y') }}
                                </span>
                            </div>
                        </div>
                        <div class="fasilitas-card-footer" onclick="event.stopPropagation()">
                            <button class="btn-action-fasilitas view" onclick="viewFasilitas({{ $item->id }})"
                                title="Lihat Detail">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="btn-action-fasilitas edit" onclick="editFasilitas({{ $item->id }})"
                                title="Edit">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn-action-fasilitas delete" data-id="{{ $item->id }}"
                                data-nama="{{ $item->nama_fasilitas }}"
                                onclick="deleteFasilitas(this.dataset.id, this.dataset.nama)" title="Hapus">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
            <!-- Pagination -->
            <div class="pagination-wrapper-fasilitas">
                {{ $fasilitasList->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
    <!-- Modal Tambah Fasilitas -->
    <div class="modal fade" id="modalTambahFasilitas" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-plus-circle"></i> Tambah Fasilitas Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="formTambahFasilitas" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="alert-info-fasilitas">
                            <i class="fas fa-info-circle"></i>
                            <p>Upload foto dokumentasi fasilitas sekolah.</p>
                        </div>
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label">
                                    <i class="fas fa-heading"></i> Nama Fasilitas <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control" name="nama_fasilitas"
                                    placeholder="Masukkan nama fasilitas" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label">
                                    <i class="fas fa-align-left"></i> Deskripsi <span class="text-danger">*</span>
                                </label>
                                <textarea class="form-control" name="deskripsi" rows="3" placeholder="Masukan Deskripsi Fasilitas..."
                                    required></textarea>
                            </div>
                            <div class="col-12">
                                <label class="form-label">
                                    <i class="fas fa-file-upload"></i> Upload Foto <span class="text-danger">*</span>
                                </label>
                                <input type="file" class="form-control" name="foto" id="fotoInput"
                                    accept="image/*" required onchange="previewFile(event, 'preview-tambah-fasilitas')">
                                <small class="text-muted" id="fotoHint">Format: JPG, PNG, JPEG. Maksimal 5MB.</small>
                                <div class="preview-media" id="preview-tambah-fasilitas"></div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="fas fa-times"></i> Batal
                        </button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Simpan Data
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- Modal Detail Fasilitas -->
    <div class="modal fade" id="modalDetailFasilitas" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-info-circle"></i> Detail Fasilitas</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="detailFasilitasContent">
                    <div class="text-center py-5">
                        <div class="spinner-border text-primary" role="status"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal Edit Fasilitas -->
    <div class="modal fade" id="modalEditFasilitas" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-edit"></i> Edit Fasilitas</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="editFasilitasContent">
                    <div class="text-center py-5">
                        <div class="spinner-border text-primary" role="status"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal Preview Fasilitas -->
    <div class="modal fade" id="modalPreviewFasilitas" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content modal-preview">
                <div class="modal-header">
                    <h5 class="modal-title" id="previewFasilitasTitle">Preview Fasilitas</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-0" id="previewFasilitasContent">
                    <!-- Content will be loaded dynamically -->
                </div>
            </div>
        </div>
    </div>
@endsection
@section('scripts')
    <!-- Sertakan file JavaScript eksternal kamu -->
    <script src="{{ asset('js/kepsek/fasilitas/fasilitas.js') }}"></script> <!-- Sesuaikan path file -->
    <!-- Pastikan SweetAlert2 dan Bootstrap JS sudah disertakan di layout -->
@endsection
