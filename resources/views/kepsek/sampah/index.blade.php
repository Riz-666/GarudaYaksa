@extends('kepsek.kepsek-layouts.kepsek-app')
<title>@yield('title', 'Kelola Sampah | KB - TK Garuda Yaksa')</title>

@section('css')
    <link rel="stylesheet" href="{{ asset('css/kepsek/sampah/sampah.css') }}">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css  ">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css  ">
@endsection

@section('page-title', 'Kelola Sampah')

@section('kepsek-body')
    <div class="container-fluid px-4">
        <!-- Page Header -->
        <div class="page-header">
            <div class="page-header-left">
                <h2><i class="fas fa-trash-restore"></i> Kelola Sampah</h2>
                <p class="text-muted mb-0">Kelola dan pulihkan data yang telah dihapus</p>
            </div>
            <div class="page-header-right">
                <button type="button" class="btn-empty-all" onclick="emptyAllTrash()">
                    <i class="fas fa-trash-alt"></i> Kosongkan Semua Sampah
                </button>
            </div>
        </div>


        <!-- Filter Tabs -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-0">
                <ul class="nav nav-tabs nav-tabs-custom border-0" id="sampahTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="pendaftaran-tab" data-bs-toggle="tab"
                            data-bs-target="#pendaftaran" type="button" role="tab">
                            <i class="fas fa-user-graduate me-2"></i>
                            <span>Pendaftaran</span>
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="users-tab" data-bs-toggle="tab" data-bs-target="#users" type="button"
                            role="tab">
                            <i class="fas fa-users me-2"></i>
                            <span>Pengguna</span>
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="staff-tab" data-bs-toggle="tab" data-bs-target="#staff" type="button"
                            role="tab">
                            <i class="fas fa-chalkboard-teacher me-2"></i>
                            <span>Guru & Staff</span>
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="kalender-tab" data-bs-toggle="tab" data-bs-target="#kalender"
                            type="button" role="tab">
                            <i class="fas fa-calendar-alt me-2"></i>
                            <span>Kalender Acara</span>
                        </button>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Tab Content -->
        <div class="tab-content" id="sampahTabsContent">
            <!-- Pendaftaran Tab -->
            <div class="tab-pane fade show active" id="pendaftaran" role="tabpanel">
                <div class="table-card">
                    <div class="table-card-header">
                        <div class="col-md-6">
                            <h5><i class="fas fa-user-graduate me-2"></i> Data Pendaftaran Terhapus</h5>
                        </div>
                        <div class="col-md-6 button-hapus">
                            <button class="btn btn-sm btn-outline-danger" onclick="emptyTrash('pendaftaran')">
                                <i class="fas fa-trash me-1"></i> Kosongkan
                            </button>
                        </div>
                    </div>
                    <div class="table-card-body">
                        <table class="table table-hover" id="table-pendaftaran" style="width:100%">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>No. Pendaftaran</th>
                                    <th>Nama Siswa</th>
                                    <th>Program</th>
                                    <th>Tahun Ajaran</th>
                                    <th>Status</th>
                                    <th>Dihapus Pada</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Users Tab -->
            <div class="tab-pane fade" id="users" role="tabpanel">
                <div class="table-card">
                    <div class="table-card-header">
                        <div class="col-md-6">
                            <h5><i class="fas fa-user me-2"></i> Data Pengguna Terhapus</h5>
                        </div>
                        <div class="col-md-6 button-hapus">
                            <button class="btn btn-sm btn-outline-danger" onclick="emptyTrash('users')">
                                <i class="fas fa-trash me-1"></i> Kosongkan
                            </button>
                        </div>
                    </div>
                    <div class="table-card-body">
                        <table class="table table-hover" id="table-users" style="width:100%">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>No. HP</th>
                                    <th>Dihapus Pada</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Staff Tab -->
            <div class="tab-pane fade" id="staff" role="tabpanel">
                <div class="table-card">
                    <div class="table-card-header">
                        <div class="col-md-6">
                            <h5><i class="fas fa-user-tie me-2"></i> Data Guru & Staff Terhapus</h5>
                        </div>
                        <div class="col-md-6 button-hapus">
                            <button class="btn btn-sm btn-outline-danger" onclick="emptyTrash('staff')">
                                <i class="fas fa-trash me-1"></i> Kosongkan
                            </button>
                        </div>
                    </div>
                    <div class="table-card-body">
                        <table class="table table-hover" id="table-staff" style="width:100%">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Foto</th>
                                    <th>Nama</th>
                                    <th>Jabatan</th>
                                    <th>Kualifikasi</th>
                                    <th>Dihapus Pada</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Kalender Tab -->
            <div class="tab-pane fade" id="kalender" role="tabpanel">
                <div class="table-card">
                    <div class="table-card-header">
                        <div class="col-md-6">
                            <h5><i class="fas fa-calendar me-2"></i> Data Acara Terhapus</h5>
                        </div>
                        <div class="col-md-6 button-hapus">
                            <button class="btn btn-sm btn-outline-danger" onclick="emptyTrash('kalender')">
                                <i class="fas fa-trash me-1"></i> Kosongkan
                            </button>
                        </div>
                    </div>
                    <div class="table-card-body">
                        <table class="table table-hover" id="table-kalender" style="width:100%">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Judul Acara</th>
                                    <th>Lokasi</th>
                                    <th>Tanggal Mulai</th>
                                    <th>Tanggal Selesai</th>
                                    <th>Dihapus Pada</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
@section('scripts')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        // Setup global AJAX header buat semua request jQuery
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        });
    </script>

    {{-- File eksternal utama --}}
    <script src="{{ asset('js/kepsek/sampah/sampah.js') }}"></script>
@endsection
