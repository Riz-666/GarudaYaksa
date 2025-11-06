@extends('kepsek.kepsek-layouts.kepsek-app')
<title>@yield('title', 'Kelola Galeri & Video | ' . $siteSetting->nama_sekolah)</title>
@section('css')
    <link rel="stylesheet" href="{{ asset('css/kepsek/gallery/gallery.css') }}">
@endsection
@section('page-title', 'Kelola Galeri')
@section('kepsek-body')
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="page-header">
            <div class="page-header-left">
                <h2><i class="fas fa-images"></i> Kelola Galeri & Video</h2>
                <p class="text-muted mb-0">Kelola dokumentasi foto dan video kegiatan sekolah</p>
            </div>
            <div class="page-header-right">
                <button class="btn-add" data-bs-toggle="modal" data-bs-target="#modalTambahGallery">
                    <i class="fas fa-plus-circle"></i> Tambah Galeri
                </button>
            </div>
        </div>

        <!-- Stats Row -->
        <div class="stats-gallery-row">
            <div class="stat-gallery-box blue">
                <div class="stat-gallery-icon">
                    <i class="fas fa-camera"></i>
                </div>
                <div class="stat-gallery-content">
                    <div class="stat-gallery-value">{{ $totalFoto ?? 0 }}</div>
                    <div class="stat-gallery-label">Total Foto</div>
                </div>
            </div>

            <div class="stat-gallery-box purple">
                <div class="stat-gallery-icon">
                    <i class="fas fa-video"></i>
                </div>
                <div class="stat-gallery-content">
                    <div class="stat-gallery-value">{{ $totalVideo ?? 0 }}</div>
                    <div class="stat-gallery-label">Total Video</div>
                </div>
            </div>

            <div class="stat-gallery-box green">
                <div class="stat-gallery-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stat-gallery-content">
                    <div class="stat-gallery-value">{{ $totalDisetujui ?? 0 }}</div>
                    <div class="stat-gallery-label">Disetujui</div>
                </div>
            </div>

            <div class="stat-gallery-box orange">
                <div class="stat-gallery-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="stat-gallery-content">
                    <div class="stat-gallery-value">{{ $totalMenunggu ?? 0 }}</div>
                    <div class="stat-gallery-label">Menunggu</div>
                </div>
            </div>
        </div>

        <!-- Search & Filter -->
        <div class="search-filter-gallery">
            <form method="GET" action="{{ route('kepsek.gallery.index') }}" class="search-form-gallery">
                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="search-box-gallery">
                            <i class="fas fa-search"></i>
                            <input type="text" name="search" class="form-control" placeholder="Cari judul galeri..."
                                value="{{ request('search') }}">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <select name="tipe" class="form-select">
                            <option value="">Semua Tipe</option>
                            <option value="foto" {{ request('tipe') == 'foto' ? 'selected' : '' }}>Foto</option>
                            <option value="video" {{ request('tipe') == 'video' ? 'selected' : '' }}>Video</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="kategori" class="form-select">
                            <option value="">Semua Kategori</option>
                            <option value="kegiatan" {{ request('kategori') == 'kegiatan' ? 'selected' : '' }}>Kegiatan
                            </option>
                            <option value="fasilitas" {{ request('kategori') == 'fasilitas' ? 'selected' : '' }}>Fasilitas
                            </option>
                            <option value="acara" {{ request('kategori') == 'acara' ? 'selected' : '' }}>Acara</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="status" class="form-select">
                            <option value="">Semua Status</option>
                            <option value="menunggu" {{ request('status') == 'menunggu' ? 'selected' : '' }}>Menunggu
                            </option>
                            <option value="disetujui" {{ request('status') == 'disetujui' ? 'selected' : '' }}>Disetujui
                            </option>
                            <option value="revisi" {{ request('status') == 'revisi' ? 'selected' : '' }}>Revisi</option>
                            <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <div class="btn-group-gallery">
                            <button type="submit" class="btn btn-search-gallery">
                                <i class="fas fa-search"></i> Cari
                            </button>
                            @if (request('search') || request('tipe') || request('kategori') || request('status'))
                                <a href="{{ route('kepsek.gallery.index') }}" class="btn btn-reset-gallery">
                                    <i class="fas fa-redo"></i>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </form>
        </div>

        @if ($galleries->isEmpty())
            <!-- Empty State -->
            <div class="empty-state-gallery">
                <div class="empty-icon-gallery">
                    <i class="fas fa-images"></i>
                </div>
                <h3>Belum Ada Data Galeri</h3>
                <p>Mulai tambahkan foto dan video dokumentasi kegiatan sekolah.</p>
                <button class="btn-add-empty" data-bs-toggle="modal" data-bs-target="#modalTambahGallery">
                    <i class="fas fa-plus-circle"></i> Tambah Sekarang
                </button>
            </div>
        @else
            <!-- Gallery Grid - BAGIAN YANG DIPERBAIKI -->
            <div class="gallery-grid">
                @foreach ($galleries as $item)
                    <div class="gallery-card preview-trigger" data-id="{{ $item->id }}"
                        data-tipe="{{ $item->tipe }}" data-filepath="{{ asset('storage/' . $item->file_path) }}"
                        data-judul="{{ $item->judul }}">
                        <div class="gallery-card-media">
                            @if ($item->tipe == 'foto')
                                <img src="{{ asset('storage/' . $item->file_path) }}" alt="{{ $item->judul }}">
                                <div class="media-overlay">
                                    <i class="fas fa-search-plus"></i>
                                </div>
                            @else
                                <video>
                                    <source src="{{ asset('storage/' . $item->file_path) }}" type="video/mp4">
                                </video>
                                <div class="media-overlay video-overlay">
                                    <i class="fas fa-play-circle"></i>
                                </div>
                            @endif
                            <!-- Badge Tipe -->
                            <div class="badge-tipe {{ $item->tipe }}">
                                <i class="fas fa-{{ $item->tipe == 'foto' ? 'camera' : 'video' }}"></i>
                                {{ ucfirst($item->tipe) }}
                            </div>
                        </div>
                        <div class="gallery-card-body">
                            <h5 class="gallery-title">{{ $item->judul }}</h5>
                            <div class="gallery-kategori">
                                <span class="badge-kategori {{ $item->kategori }}">
                                    <i class="fas fa-tag"></i> {{ ucfirst($item->kategori) }}
                                </span>
                            </div>
                            @if ($item->status == 'revisi' || $item->status == 'ditolak')
                                <p class="gallery-deskripsi"><strong>Catatan:</strong>
                                    {{ Str::limit($item->deskripsi, 60) }}</p>
                            @endif
                            <div class="gallery-meta">
                                <span class="meta-item">
                                    <i class="fas fa-calendar"></i>
                                    {{ $item->created_at->format('d M Y') }}
                                </span>
                                <span class="badge-status {{ $item->status }}">
                                    @if ($item->status == 'menunggu')
                                        <i class="fas fa-clock"></i>
                                    @elseif($item->status == 'disetujui')
                                        <i class="fas fa-check-circle"></i>
                                    @elseif($item->status == 'revisi')
                                        <i class="fas fa-exclamation-circle"></i>
                                    @else
                                        <i class="fas fa-times-circle"></i>
                                    @endif
                                    {{ ucfirst($item->status) }}
                                </span>
                            </div>
                        </div>
                        <div class="gallery-card-footer" onclick="event.stopPropagation()">
                            <button class="btn-action-gallery view" onclick="viewGallery({{ $item->id }})"
                                title="Lihat Detail">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="btn-action-gallery edit" onclick="editGallery({{ $item->id }})"
                                title="Edit">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn-action-gallery delete" onclick="deleteGallery({{ $item->id }})"
                                data-judul="{{ $item->judul }}" title="Hapus">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="pagination-wrapper-gallery">
                {{ $galleries->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>

    <!-- Modal Tambah Gallery -->
    <div class="modal fade" id="modalTambahGallery" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-plus-circle"></i> Tambah Galeri Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="formTambahGallery" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="alert-info-gallery">
                            <i class="fas fa-info-circle"></i>
                            <p>Upload foto atau video dokumentasi kegiatan sekolah. File akan ditampilkan di halaman galeri
                                publik setelah disetujui.</p>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">
                                    <i class="fas fa-heading"></i> Judul <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control" name="judul"
                                    placeholder="Masukkan judul galeri" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">
                                    <i class="fas fa-layer-group"></i> Tipe <span class="text-danger">*</span>
                                </label>
                                <select class="form-select" name="tipe" id="tipeMedia" required
                                    onchange="updateFileInput()">
                                    <option value="">Pilih Tipe</option>
                                    <option value="foto">Foto</option>
                                    <option value="video">Video</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">
                                    <i class="fas fa-tag"></i> Kategori <span class="text-danger">*</span>
                                </label>
                                <select class="form-select" name="kategori" required onchange="toggleDeskripsiTambah()">
                                    <option value="">Pilih Kategori</option>
                                    <option value="kegiatan">Kegiatan</option>
                                    <option value="acara">Acara</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <div class="alert alert-success p-2 mb-0">
                                    <i class="fas fa-check-circle"></i>
                                    <small><strong>Status Otomatis:</strong> Disetujui</small>
                                </div>
                            </div>

                            <div class="col-12">
                                <label class="form-label">
                                    <i class="fas fa-file-upload"></i> Upload File <span class="text-danger">*</span>
                                </label>
                                <input type="file" class="form-control" name="file" id="fileInput"
                                    accept="image/*,video/*" required onchange="previewFile(event, 'preview-tambah')">
                                <small class="text-muted" id="fileHint">Pilih tipe terlebih dahulu</small>
                                <div class="preview-media" id="preview-tambah"></div>
                            </div>
                            <!-- Tambahkan ini -->
                            <div class="col-12" id="deskripsiContainerTambah" style="display: none;">
                                <label class="form-label">
                                    <i class="fas fa-align-left"></i> Alasan Revisi/Ditolak
                                </label>
                                <textarea class="form-control" name="deskripsi" rows="3" placeholder="Masukan Deskripsi Fasilitas..."></textarea>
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

    <!-- Modal Detail Gallery -->
    <div class="modal fade" id="modalDetailGallery" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-info-circle"></i> Detail Galeri</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="detailGalleryContent">
                    <div class="text-center py-5">
                        <div class="spinner-border text-primary" role="status"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Edit Gallery -->
    <div class="modal fade" id="modalEditGallery" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-edit"></i> Edit Galeri</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="editGalleryContent">
                    <div class="text-center py-5">
                        <div class="spinner-border text-primary" role="status"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Preview Media -->
    <div class="modal fade" id="modalPreviewMedia" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content modal-preview">
                <div class="modal-header">
                    <h5 class="modal-title" id="previewTitle">Preview Media</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-0" id="previewMediaContent">
                    <!-- Content will be loaded dynamically -->
                </div>
            </div>
        </div>
    </div>

@endsection
@section('scripts')
    <!-- Sertakan file JavaScript eksternal kamu -->
    <script src="{{ asset('js/kepsek/gallery/gallery.js') }}"></script> <!-- Sesuaikan path file -->
    <!-- Pastikan SweetAlert2 dan Bootstrap JS sudah disertakan di layout -->
@endsection
