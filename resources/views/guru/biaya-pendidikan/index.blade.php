@extends('guru.guru-layouts.guru-app')
<title>@yield('title', 'Kelola Biaya Pendidikan | '. $siteSetting->nama_sekolah)</title>

@section('page-title', 'Kelola Biaya Pendidikan')

@section('css')
    <link rel="stylesheet" href="{{ asset('css/guru/biaya-pendidikan/biaya-pendidikan.css') }}">
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css">
@endsection

@section('guru-body')
<!-- Page Header -->
<div class="page-header">
    <div class="page-header-left">
        <h2><i class="fas fa-money-bill-wave"></i> Kelola Biaya Pendidikan</h2>
        <p class="text-muted mb-0">Atur rincian biaya pendidikan per program dan jenis</p>
    </div>
    <div class="page-header-right">
        <button class="btn-add" data-bs-toggle="modal" data-bs-target="#modalTambahBiaya">
            <i class="fas fa-plus-circle"></i> Tambah Biaya
        </button>
    </div>
</div>

<!-- Stats Cards -->
<div class="stats-row">
    <div class="stat-mini-card blue">
        <div class="stat-mini-icon">
            <i class="fas fa-baby"></i>
        </div>
        <div class="stat-mini-content">
            <div class="stat-mini-value">{{ $totalKb ?? 0 }}</div>
            <div class="stat-mini-label">KB</div>
        </div>
    </div>
    <div class="stat-mini-card green">
        <div class="stat-mini-icon">
            <i class="fas fa-child"></i>
        </div>
        <div class="stat-mini-content">
            <div class="stat-mini-value">{{ $totalTkA ?? 0 }}</div>
            <div class="stat-mini-label">TK A</div>
        </div>
    </div>
    <div class="stat-mini-card orange">
        <div class="stat-mini-icon">
            <i class="fas fa-child"></i>
        </div>
        <div class="stat-mini-content">
            <div class="stat-mini-value">{{ $totalTkB ?? 0 }}</div>
            <div class="stat-mini-label">TK B</div>
        </div>
    </div>
    <div class="stat-mini-card purple">
        <div class="stat-mini-icon">
            <i class="fas fa-receipt"></i>
        </div>
        <div class="stat-mini-content">
            <div class="stat-mini-value">{{ $totalBiaya ?? 0 }}</div>
            <div class="stat-mini-label">Total Biaya</div>
        </div>
    </div>
</div>

<!-- Table Card -->
<div class="table-card">
    <div class="table-card-body">
        <table id="tabelBiaya" class="table table-hover" style="width:100%">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Program</th>
                    <th>Jenis Biaya</th>
                    <th>Nominal</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($biayas as $index => $biaya)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>
                        <span class="badge-program {{ $biaya->program }}">
                            <i class="fas fa-{{ $biaya->program == 'kb' ? 'baby' : 'child' }}"></i>
                            {{ $biaya->program_label }}
                        </span>
                    </td>
                    <td>
                        <span class="badge-jenis {{ $biaya->jenis_biaya }}">
                            {{ $biaya->jenis_biaya_label }}
                        </span>
                    </td>
                    <td>Rp {{ number_format($biaya->nominal, 0, ',', '.') }}</td>
                    <td>{{ $biaya->created_at->format('d M Y') }}</td>
                    <td>
                        <div class="action-buttons">
                            <button class="btn-action edit" title="Edit"
                                onclick="editBiaya({{ $biaya->id }})">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn-action delete" title="Hapus"
                                onclick="deleteBiaya({{ $biaya->id }}, '{{ $biaya->program_label }} - {{ $biaya->jenis_biaya_label }}')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah Biaya -->
<div class="modal fade" id="modalTambahBiaya" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-plus-circle"></i> Tambah Biaya Pendidikan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formTambahBiaya">
                @csrf
                <div class="modal-body">
                    <div class="alert-info-custom">
                        <i class="fas fa-info-circle"></i>
                        <p>Isi rincian biaya pendidikan sesuai program dan jenis.</p>
                    </div>
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">
                                <i class="fas fa-layer-group"></i> Program <span class="text-danger">*</span>
                            </label>
                            <select class="form-select" name="program" required>
                                <option value="">Pilih Program</option>
                                <option value="kb">KB</option>
                                <option value="tk_a">TK A</option>
                                <option value="tk_b">TK B</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">
                                <i class="fas fa-tags"></i> Jenis Biaya <span class="text-danger">*</span>
                            </label>
                            <select class="form-select" name="jenis_biaya" required>
                                <option value="">Pilih Jenis Biaya</option>
                                <option value="uang_pangkal">Uang Pangkal</option>
                                <option value="SPP">SPP</option>
                                <option value="seragam">Seragam</option>
                                <option value="buku">Buku</option>
                                <option value="kegiatan">Kegiatan</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">
                                <i class="fas fa-money-bill"></i> Nominal (Rp) <span class="text-danger">*</span>
                            </label>
                            <input type="number" class="form-control" name="nominal" placeholder="Contoh: 1500000" min="0" required>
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

<!-- Modal Edit Biaya -->
<div class="modal fade" id="modalEditBiaya" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-edit"></i> Edit Biaya Pendidikan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formEditBiaya">
                @csrf
                @method('PUT')
                <input type="hidden" id="edit_id" name="id">
                <div class="modal-body">
                    <div class="alert-info-custom">
                        <i class="fas fa-info-circle"></i>
                        <p>Perbarui rincian biaya pendidikan.</p>
                    </div>
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">
                                <i class="fas fa-layer-group"></i> Program <span class="text-danger">*</span>
                            </label>
                            <select class="form-select" id="edit_program" name="program" required>
                                <option value="kb">KB</option>
                                <option value="tk_a">TK A</option>
                                <option value="tk_b">TK B</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">
                                <i class="fas fa-tags"></i> Jenis Biaya <span class="text-danger">*</span>
                            </label>
                            <select class="form-select" id="edit_jenis_biaya" name="jenis_biaya" required>
                                <option value="uang_pangkal">Uang Pangkal</option>
                                <option value="SPP">SPP</option>
                                <option value="seragam">Seragam</option>
                                <option value="buku">Buku</option>
                                <option value="kegiatan">Kegiatan</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">
                                <i class="fas fa-money-bill"></i> Nominal (Rp) <span class="text-danger">*</span>
                            </label>
                            <input type="number" class="form-control" id="edit_nominal" name="nominal" min="0" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times"></i> Batal
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@section('scripts')
    {{-- Meta CSRF --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- Global config buat JS eksternal --}}
    <script>
        window.BiayaConfig = {
            routes: {
                store: "{{ route('guru.biaya-pendidikan.store') }}",
                base: "/guru/biaya-pendidikan"
            }
        };
    </script>

    {{-- DataTables dan SweetAlert --}}
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>

    {{-- File JS eksternal --}}
    <script src="{{ asset('js/guru/biaya-pendidikan/biaya-pendidikan.js') }}"></script>
@endsection
