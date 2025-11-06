@extends('kepsek.kepsek-layouts.kepsek-app')
<title>@yield('title', 'Kelola Pengguna | ' . $siteSetting->nama_sekolah)</title>
@section('page-title', 'Kelola Pengguna')
@section('css')
    <link rel="stylesheet" href="{{ asset('css/kepsek/pengguna/pengguna.css') }}">
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css">
@endsection

@section('kepsek-body')
    <!-- Page Header -->
    <div class="page-header">
        <div class="page-header-left">
            <h2><i class="fas fa-users"></i> Kelola Pengguna</h2>
            <p class="text-muted mb-0">Manajemen akun pengguna sistem {{ $siteSetting->nama_sekolah }}</p>
        </div>
        <div class="page-header-right">
            <button class="btn-add" data-bs-toggle="modal" data-bs-target="#modalTambahUser">
                <i class="fas fa-user-plus"></i> Tambah Pengguna
            </button>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="stats-row">
        <div class="stat-mini-card blue">
            <div class="stat-mini-icon">
                <i class="fas fa-user-tie"></i>
            </div>
            <div class="stat-mini-content">
                <div class="stat-mini-value">{{ $totalKepsek ?? 0 }}</div>
                <div class="stat-mini-label">Kepala Sekolah</div>
            </div>
        </div>

        <div class="stat-mini-card green">
            <div class="stat-mini-icon">
                <i class="fas fa-chalkboard-teacher"></i>
            </div>
            <div class="stat-mini-content">
                <div class="stat-mini-value">{{ $totalGuru ?? 0 }}</div>
                <div class="stat-mini-label">Guru</div>
            </div>
        </div>

        <div class="stat-mini-card orange">
            <div class="stat-mini-icon">
                <i class="fas fa-user-friends"></i>
            </div>
            <div class="stat-mini-content">
                <div class="stat-mini-value">{{ $totalOrtu ?? 0 }}</div>
                <div class="stat-mini-label">Orang Tua</div>
            </div>
        </div>

        <div class="stat-mini-card purple">
            <div class="stat-mini-icon">
                <i class="fas fa-users"></i>
            </div>
            <div class="stat-mini-content">
                <div class="stat-mini-value">{{ $totalUsers ?? 0 }}</div>
                <div class="stat-mini-label">Total Pengguna</div>
            </div>
        </div>
    </div>

    <!-- Table Card -->
    <div class="table-card">

        <div class="table-card-body">
            <table id="tabelPengguna" class="table table-hover" style="width:100%">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>NIK</th>
                        <th>No. HP</th>
                        <th>Status</th>
                        <th>Terdaftar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $index => $user)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                <div class="user-info">
                                    <div class="user-avatar">
                                        {{ strtoupper(substr($user->nama, 0, 2)) }}
                                    </div>
                                    <div class="user-details">
                                        <div class="user-name">{{ $user->nama }}</div>
                                        @if ($user->email_verified_at)
                                            <small class="text-success"><i class="fas fa-check-circle"></i>
                                                Terverifikasi</small>
                                        @else
                                            <small class="text-warning"><i class="fas fa-exclamation-circle"></i> Belum
                                                Verifikasi</small>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td>{{ $user->email }}</td>
                            <td>
                                @if ($user->role == 'kepsek')
                                    <span class="badge-role kepsek"><i class="fas fa-user-tie"></i> Kepala Sekolah</span>
                                @elseif($user->role == 'guru')
                                    <span class="badge-role guru"><i class="fas fa-chalkboard-teacher"></i> Guru</span>
                                @else
                                    <span class="badge-role ortu"><i class="fas fa-user-friends"></i> Orang Tua</span>
                                @endif
                            </td>
                            <td>{{ $user->nik ?? '-' }}</td>
                            <td>{{ $user->no_hp ?? '-' }}</td>
                            <td>
                                @if ($user->isProfileComplete())
                                    <span class="badge-status complete">
                                        <i class="fas fa-check-circle"></i> Lengkap
                                    </span>
                                @else
                                    <span class="badge-status incomplete">
                                        <i class="fas fa-exclamation-circle"></i> Belum Lengkap
                                    </span>
                                @endif
                            </td>
                            <td>{{ $user->created_at->format('d M Y') }}</td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn-action view" title="Lihat Detail"
                                        onclick="viewUser({{ $user->id }})">
                                        <i class="fas fa-eye"></i>
                                    </button>

                                    @php
                                        $isCurrentUserKepsek = Auth::user()->role === 'kepsek';
                                        $isTargetUserKepsek = $user->role === 'kepsek';
                                        $canEdit = !(
                                            $isCurrentUserKepsek &&
                                            $isTargetUserKepsek &&
                                            Auth::id() != $user->id
                                        );
                                    @endphp

                                    @if ($canEdit)
                                        <button class="btn-action edit" title="Edit"
                                            onclick="editUser({{ $user->id }})">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                    @endif

                                    @if (Auth::id() != $user->id && $canEdit)
                                        <button class="btn-action delete" title="Hapus"
                                            onclick="deleteUser({{ $user->id }})" data-nama="{{ $user->nama }}">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <!-- Modal Tambah User -->
    <div class="modal fade" id="modalTambahUser" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-user-plus"></i> Tambah Pengguna Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="formTambahUser" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="alert-info-custom">
                            <i class="fas fa-info-circle"></i>
                            <p>Pastikan semua data diisi dengan benar. Password harus minimal 8 karakter.</p>
                        </div>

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
                                    <i class="fas fa-envelope"></i> Email <span class="text-danger">*</span>
                                </label>
                                <input type="email" class="form-control" name="email" placeholder="contoh@email.com"
                                    required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">
                                    <i class="fas fa-user-tag"></i> Role <span class="text-danger">*</span>
                                </label>
                                <select class="form-select" name="role" required>
                                    <option value="">Pilih Role</option>
                                    <option value="kepsek">Kepala Sekolah</option>
                                    <option value="guru">Guru</option>
                                    <option value="ortu">Orang Tua</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">
                                    <i class="fas fa-id-card"></i> NIK
                                </label>
                                <input type="text" class="form-control" name="nik"
                                    placeholder="Nomor Induk Kependudukan" maxlength="16">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">
                                    <i class="fas fa-lock"></i> Password <span class="text-danger">*</span>
                                </label>
                                <div class="password-input-group">
                                    <input type="password" class="form-control" id="password" name="password"
                                        placeholder="Minimal 8 karakter" required>
                                    <button type="button" class="password-toggle" onclick="togglePassword('password')">
                                        <i class="fas fa-eye" id="password-icon"></i>
                                    </button>
                                </div>
                                <div class="password-strength-bar">
                                    <div class="password-strength-fill" id="strengthBar"></div>
                                </div>
                                <div class="password-strength-text" id="strengthText"></div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">
                                    <i class="fas fa-lock"></i> Konfirmasi Password <span class="text-danger">*</span>
                                </label>
                                <div class="password-input-group">
                                    <input type="password" class="form-control" id="password_confirmation"
                                        name="password_confirmation" placeholder="Ulangi password" required>
                                    <button type="button" class="password-toggle"
                                        onclick="togglePassword('password_confirmation')">
                                        <i class="fas fa-eye" id="password_confirmation-icon"></i>
                                    </button>
                                </div>
                                <small id="passwordMatch" class="text-danger" style="display:none;">Password tidak
                                    cocok</small>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">
                                    <i class="fas fa-phone"></i> No. HP
                                </label>
                                <input type="text" class="form-control" name="no_hp" placeholder="08xxxxxxxxxx"
                                    maxlength="15">
                            </div>

                            <div class="col-12">
                                <label class="form-label">
                                    <i class="fas fa-map-marker-alt"></i> Alamat
                                </label>
                                <textarea class="form-control" name="alamat" rows="3" placeholder="Alamat lengkap"></textarea>
                            </div>

                            <div class="col-12">
                                <div class="password-requirements">
                                    <h6><i class="fas fa-shield-alt"></i> Persyaratan Password:</h6>
                                    <ul id="passwordReqs">
                                        <li id="req-length"><i class="far fa-circle"></i> Minimal 8 karakter</li>
                                        <li id="req-uppercase"><i class="far fa-circle"></i> Minimal 1 huruf besar</li>
                                        <li id="req-lowercase"><i class="far fa-circle"></i> Minimal 1 huruf kecil</li>
                                        <li id="req-number"><i class="far fa-circle"></i> Minimal 1 angka</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="fas fa-times"></i> Batal
                        </button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Simpan Pengguna
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Detail User -->
    <div class="modal fade" id="modalDetailUser" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-user"></i> Detail Pengguna</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="detailUserContent">
                    <!-- Content will be loaded via AJAX -->
                    <div class="text-center py-5">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Edit User -->
    <div class="modal fade" id="modalEditUser" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-edit"></i> Edit Pengguna</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="editUserContent">
                    <!-- Content will be loaded via AJAX -->
                    <div class="text-center py-5">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


@endsection
<!-- Hapus semua script sebelumnya dari bagian @section('scripts') -->
@section('scripts')
    <!-- Sertakan file JavaScript eksternal kamu -->
    <script src="{{ asset('js/kepsek/pengguna/pengguna.js') }}"></script> <!-- Sesuaikan path file -->
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script> --> <!-- Jika belum di layout -->
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script> --> <!-- Jika belum di layout -->
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script> --> <!-- Jika belum di layout -->
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script> --> <!-- Jika belum di layout -->
@endsection
