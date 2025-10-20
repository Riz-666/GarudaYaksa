@extends('kepsek.kepsek-layouts.kepsek-app')
<title>@yield('title', 'Kelola Guru & Staff | KB - TK Garuda Yaksa')</title>
@section('css')
    <link rel="stylesheet" href="{{ asset('css/kepsek/staff/staff.css') }}">
@endsection
@section('page-title', 'Kelola Staff')
@section('kepsek-body')
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="page-header">
            <div class="page-header-left">
                <h2><i class="fas fa-chalkboard-teacher"></i> Kelola Guru & Staff</h2>
                <p class="text-muted mb-0">Kelola data guru dan staff sekolah untuk struktur organisasi</p>
            </div>
            <div class="page-header-right">
                <button class="btn-add" data-bs-toggle="modal" data-bs-target="#modalTambahStaff">
                    <i class="fas fa-plus-circle"></i> Tambah Guru/Staff
                </button>
            </div>
        </div>

        <!-- Stats Row -->
        <div class="stats-staff-row">
            <div class="stat-staff-box blue">
                <div class="stat-staff-icon">
                    <i class="fas fa-user-tie"></i>
                </div>
                <div class="stat-staff-content">
                    <div class="stat-staff-value">{{ $totalKepalaSekolah ?? 0 }}</div>
                    <div class="stat-staff-label">Kepala Sekolah</div>
                </div>
            </div>

            <div class="stat-staff-box green">
                <div class="stat-staff-icon">
                    <i class="fas fa-chalkboard-teacher"></i>
                </div>
                <div class="stat-staff-content">
                    <div class="stat-staff-value">{{ $totalGuru ?? 0 }}</div>
                    <div class="stat-staff-label">Guru</div>
                </div>
            </div>

            <div class="stat-staff-box orange">
                <div class="stat-staff-icon">
                    <i class="fas fa-users-cog"></i>
                </div>
                <div class="stat-staff-content">
                    <div class="stat-staff-value">{{ $totalStaff ?? 0 }}</div>
                    <div class="stat-staff-label">Staff</div>
                </div>
            </div>

            <div class="stat-staff-box purple">
                <div class="stat-staff-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-staff-content">
                    <div class="stat-staff-value">{{ $totalSemua ?? 0 }}</div>
                    <div class="stat-staff-label">Total Semua</div>
                </div>
            </div>
        </div>

        <!-- Search & Filter -->
        <div class="search-filter-staff">
            <form method="GET" action="{{ route('kepsek.staff.index') }}" class="search-form-staff">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="search-box-staff">
                            <i class="fas fa-search"></i>
                            <input type="text" name="search" class="form-control" placeholder="Cari nama guru/staff..."
                                value="{{ request('search') }}">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <select name="jabatan" class="form-select">
                            <option value="">Semua Jabatan</option>
                            <option value="Kepala Sekolah" {{ request('jabatan') == 'Kepala Sekolah' ? 'selected' : '' }}>
                                Kepala Sekolah</option>
                            <option value="Guru" {{ request('jabatan') == 'Guru' ? 'selected' : '' }}>Guru</option>
                            <option value="Staf" {{ request('jabatan') == 'Staf' ? 'selected' : '' }}>Staf
                            </option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <div class="btn-group-staff">
                            <button type="submit" class="btn btn-search-staff">
                                <i class="fas fa-search"></i> Cari
                            </button>
                            @if (request('search') || request('jabatan'))
                                <a href="{{ route('kepsek.staff.index') }}" class="btn btn-reset-staff">
                                    <i class="fas fa-redo"></i>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </form>
        </div>

        @if ($staff->isEmpty())
            <!-- Empty State -->
            <div class="empty-state-staff">
                <div class="empty-icon-staff">
                    <i class="fas fa-users-slash"></i>
                </div>
                <h3>Belum Ada Data Guru/Staff</h3>
                <p>Mulai tambahkan data guru dan staff untuk struktur organisasi sekolah.</p>
                <button class="btn-add-empty" data-bs-toggle="modal" data-bs-target="#modalTambahStaff">
                    <i class="fas fa-plus-circle"></i> Tambah Sekarang
                </button>
            </div>
        @else
            <!-- Staff Grid -->
            <div class="staff-grid">
                @foreach ($staff as $item)
                    <div class="staff-card">
                        <div class="staff-card-header">
                            <div class="staff-photo">
                                @if ($item->foto)
                                    <img src="{{ asset('storage/' . $item->foto) }}" alt="{{ $item->nama }}">
                                @else
                                    <div class="staff-photo-placeholder">
                                        {{ strtoupper(substr($item->nama, 0, 2)) }}
                                    </div>
                                @endif
                            </div>
                            <div class="staff-badge-jabatan">
                                @if (str_contains(strtolower($item->jabatan), 'kepala'))
                                    <span class="badge-jabatan guru">
                                        <i class="fas fa-user-tie"></i> {{ $item->jabatan }}
                                    </span>
                                @elseif(str_contains(strtolower($item->jabatan), 'guru'))
                                    <span class="badge-jabatan guru">
                                        <i class="fas fa-chalkboard-teacher"></i> {{ $item->jabatan }}
                                    </span>
                                @else
                                    <span class="badge-jabatan staff">
                                        <i class="fas fa-users-cog"></i> {{ $item->jabatan }}
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="staff-card-body">
                            <h5 class="staff-name">{{ $item->nama }}</h5>
                            <p class="staff-nip"><u>NIP. {{ $item->nip }}</u></p>
                            @if ($item->kualifikasi)
                                <div class="staff-kualifikasi">
                                    <i class="fas fa-graduation-cap"></i>
                                    <span>{{ $item->kualifikasi }}</span>
                                </div>
                            @endif

                            @if ($item->deskripsi)
                                <p class="staff-deskripsi">{{ Str::limit($item->deskripsi, 80) }}</p>
                            @endif

                            <div class="staff-urutan">
                                <i class="fas fa-sort-numeric-up"></i>
                                <span>Urutan Tampil: <strong>{{ $item->urutan_tampil }}</strong></span>
                            </div>
                        </div>

                        <div class="staff-card-footer">
                            <button class="btn-action-staff view" onclick="viewStaff({{ $item->id }})"
                                title="Lihat Detail">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="btn-action-staff edit" onclick="editStaff({{ $item->id }})"
                                title="Edit">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn-action-staff delete" onclick="deleteStaff({{ $item->id }})"
                                data-nama="{{ $item->nama }}" title="Hapus">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="pagination-wrapper-staff">
                {{ $staff->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>

    <!-- Modal Tambah Staff -->
    <div class="modal fade" id="modalTambahStaff" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-user-plus"></i> Tambah Guru/Staff Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="formTambahStaff" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="alert-info-staff">
                            <i class="fas fa-info-circle"></i>
                            <p>Foto staff akan ditampilkan di struktur organisasi dan halaman profil sekolah.</p>
                        </div>

                        <!-- Modal Tambah Staff - Bagian Form -->
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">
                                    <i class="fas fa-user"></i> Nama Lengkap <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control" name="nama"
                                    placeholder="Masukkan nama lengkap" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">
                                    <i class="fas fa-id-card"></i> NIP <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control" name="nip" id="nipInput"
                                    placeholder="16 digit NIP" maxlength="16" required inputmode="numeric"
                                    pattern="[0-9]*">
                                <small class="text-muted">Maksimal 16 digit angka</small>
                                <div class="invalid-feedback d-block" id="nipError"></div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">
                                    <i class="fas fa-id-badge"></i> Jabatan <span class="text-danger">*</span>
                                </label>
                                <select class="form-select" name="jabatan" required>
                                    <option value="">Pilih Jabatan</option>
                                    <option value="Kepala Sekolah">Kepala Sekolah</option>
                                    <option value="Guru Kelas KB A">Guru Kelas KB A</option>
                                    <option value="Guru Kelas KB B">Guru Kelas KB B</option>
                                    <option value="Guru Kelas TK A">Guru Kelas TK A</option>
                                    <option value="Guru Kelas TK B">Guru Kelas TK B</option>
                                    <option value="Guru Pendamping">Guru Pendamping</option>
                                    <option value="Staff Administrasi">Staff Administrasi</option>
                                    <option value="Staff Kebersihan">Staff Kebersihan</option>
                                    <option value="Staff Keamanan">Staff Keamanan</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">
                                    <i class="fas fa-graduation-cap"></i> Kualifikasi Pendidikan
                                </label>
                                <input type="text" class="form-control" name="kualifikasi"
                                    placeholder="Contoh: S1 Pendidikan Anak Usia Dini">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">
                                    <i class="fas fa-sort-numeric-up"></i> Urutan Tampil <span
                                        class="text-danger">*</span>
                                </label>
                                <input type="number" class="form-control" name="urutan_tampil" id="urutanTampilInput"
                                    value="0" min="0" required>
                                <small class="text-muted">Urutan tampil di struktur organisasi</small>
                                <div class="invalid-feedback d-block" id="urutanTampilError"></div>
                            </div>

                            <div class="col-12">
                                <label class="form-label">
                                    <i class="fas fa-image"></i> Foto Staff
                                </label>
                                <input type="file" class="form-control" name="foto" accept="image/*"
                                    onchange="previewImage(event, 'preview-tambah')">
                                <small class="text-muted">Format: JPG, PNG, JPEG. Maksimal 2MB. Rekomendasi:
                                    400x400px</small>
                                <div class="preview-foto" id="preview-tambah"></div>
                            </div>

                            <div class="col-12">
                                <label class="form-label">
                                    <i class="fas fa-align-left"></i> Motto
                                </label>
                                <textarea class="form-control" name="deskripsi" rows="3" placeholder="Motto Atau Pengalaman Mengajar...."></textarea>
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

    <!-- Modal Detail Staff -->
    <div class="modal fade" id="modalDetailStaff" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-user"></i> Detail Guru/Staff</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="detailStaffContent">
                    <div class="text-center py-5">
                        <div class="spinner-border text-primary" role="status"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Edit Staff -->
    <div class="modal fade" id="modalEditStaff" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-edit"></i> Edit Guru/Staff</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="editStaffContent">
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
    <script src="{{ asset('js/kepsek/staff/staff.js') }}"></script> <!-- Sesuaikan path file -->
    <!-- Pastikan SweetAlert2 dan Bootstrap JS sudah disertakan di layout -->
@endsection
