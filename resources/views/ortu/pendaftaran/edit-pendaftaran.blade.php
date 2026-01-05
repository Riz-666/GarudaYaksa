@extends('ortu.ortu-layouts.ortu-app')

@section('title', 'Edit Data Pendaftaran | ' . $siteSetting->nama_sekolah)

@section('css')
    <link rel="stylesheet" href="{{ asset('css/ortu/pendaftaran/edit-pendaftaran.css') }}">
@endsection

@section('page-title', 'Edit Data Pendaftaran')

@section('ortu-body')
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <div>
                        <h2 class="mb-1">Edit Data Pendaftaran</h2>
                        <p class="text-muted mb-0">Perbarui informasi pendaftaran calon siswa</p>
                    </div>
                    <div class="info-badge">
                        <i class="fas fa-file-alt"></i>
                        <span>No. Pendaftaran: <strong>{{ $pendaftaran->no_pendaftaran ?? 'PSB2025001' }}</strong></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Form Container -->
        <div class="row">
            <div class="col-12">
                <form action="{{ route('ortu.formulir.update', $pendaftaran->id ?? 1) }}" method="POST"
                    enctype="multipart/form-data" id="editForm">
                    @csrf
                    @method('PUT')

                    <div class="edit-form-container">
                        <!-- Form Header -->
                        <div class="form-header">
                            <h3>
                                <div class="icon-box">
                                    <i class="fas fa-edit"></i>
                                </div>
                                Formulir Edit Pendaftaran
                            </h3>
                            <div class="info-badge warning">
                                <i class="fas fa-clock"></i>
                                <span>Status: <strong>{{ $pendaftaran->status ?? 'Pending' }}</strong></span>
                            </div>
                        </div>

                        <!-- Alert Info -->
                        <div class="alert-box alert-info">
                            <i class="fas fa-info-circle"></i>
                            <p>Anda dapat mengubah data pendaftaran selama status masih <strong>Pending</strong>. Setelah
                                disetujui, data tidak dapat diubah lagi.</p>
                        </div>

                        <!-- Program & Jenis Pendaftaran -->
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label required">Program Pendidikan</label>
                                    <select name="program" class="form-select" required>
                                        <option value="">Pilih Program</option>
                                        <option value="kb_a"
                                            {{ old('program', $pendaftaran->program ?? '') == 'kb_a' ? 'selected' : '' }}>KB
                                            A (2-3 Tahun)</option>
                                        <option value="kb_b"
                                            {{ old('program', $pendaftaran->program ?? '') == 'kb_b' ? 'selected' : '' }}>KB
                                            B (3-4 Tahun)</option>
                                        <option value="tk_a"
                                            {{ old('program', $pendaftaran->program ?? '') == 'tk_a' ? 'selected' : '' }}>TK
                                            A (4-5 Tahun)</option>
                                        <option value="tk_b"
                                            {{ old('program', $pendaftaran->program ?? '') == 'tk_b' ? 'selected' : '' }}>TK
                                            B (5-6 Tahun)</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label required">Jenis Pendaftaran</label>
                                    <div class="radio-group">
                                        <label class="custom-radio">
                                            <input type="radio" name="jenis_pendaftaran" value="baru"
                                                {{ old('jenis_pendaftaran', $pendaftaran->jenis_pendaftaran ?? '') == 'baru' ? 'checked' : '' }}>
                                            <span>Siswa Baru</span>
                                        </label>
                                        <label class="custom-radio">
                                            <input type="radio" name="jenis_pendaftaran" value="pindahan"
                                                {{ old('jenis_pendaftaran', $pendaftaran->jenis_pendaftaran ?? '') == 'pindahan' ? 'checked' : '' }}>
                                            <span>Pindahan</span>
                                        </label>
                                        <label class="custom-radio">
                                            <input type="radio" name="jenis_pendaftaran" value="naik_kelas"
                                                {{ old('jenis_pendaftaran', $pendaftaran->jenis_pendaftaran ?? '') == 'naik_kelas' ? 'checked' : '' }}>
                                            <span>Naik Kelas</span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Section: Data Anak -->
                        <div class="section-divider section-anak">
                            <h5><i class="fas fa-child"></i> Data Calon Siswa</h5>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label required">Nama Lengkap Anak</label>
                                    <input type="text" name="nama_siswa" class="form-control"
                                        value="{{ old('nama_siswa', $pendaftaran->nama_siswa ?? '') }}" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label required">NIK Anak</label>
                                    <input type="text" name="nik_siswa" class="form-control"
                                        value="{{ old('nik_siswa', $pendaftaran->nik_siswa ?? '') }}" maxlength="16"
                                        required>
                                    <small class="text-muted">NIK tidak dapat diubah setelah didaftarkan</small>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label required">Tempat Lahir</label>
                                    <input type="text" name="tempat_lahir" class="form-control"
                                        value="{{ old('tempat_lahir', $tempat_lahir ?? '') }}" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label required">Tanggal Lahir</label>
                                    <input type="date" name="tanggal_lahir" class="form-control"
                                        value="{{ old('tanggal_lahir', $tanggal_lahir ?? '') }}" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label required">Jenis Kelamin</label>
                                    <div class="radio-group">
                                        <label class="custom-radio">
                                            <input type="radio" name="jenis_kelamin" value="L"
                                                {{ old('jenis_kelamin', $pendaftaran->jenis_kelamin ?? '') == 'L' ? 'checked' : '' }}
                                                required>
                                            <span>Laki-laki</span>
                                        </label>
                                        <label class="custom-radio">
                                            <input type="radio" name="jenis_kelamin" value="P"
                                                {{ old('jenis_kelamin', $pendaftaran->jenis_kelamin ?? '') == 'P' ? 'checked' : '' }}>
                                            <span>Perempuan</span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label required">Usia Anak (Tahun)</label>
                                    <input type="number" name="usia_anak" class="form-control"
                                        value="{{ old('usia_anak', $pendaftaran->usia_anak ?? '') }}" min="2"
                                        max="7" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Tinggi Badan (cm)</label>
                                    <input type="number" name="tinggi_badan" class="form-control"
                                        value="{{ old('tinggi_badan', $pendaftaran->tinggi_badan ?? '') }}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Berat Badan (kg)</label>
                                    <input type="number" name="berat_badan" class="form-control"
                                        value="{{ old('berat_badan', $pendaftaran->berat_badan ?? '') }}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Golongan Darah</label>
                                    <select name="golongan_darah" class="form-select">
                                        <option value="">Pilih</option>
                                        <option value="A"
                                            {{ old('golongan_darah', $pendaftaran->golongan_darah ?? '') == 'A' ? 'selected' : '' }}>
                                            A</option>
                                        <option value="B"
                                            {{ old('golongan_darah', $pendaftaran->golongan_darah ?? '') == 'B' ? 'selected' : '' }}>
                                            B</option>
                                        <option value="AB"
                                            {{ old('golongan_darah', $pendaftaran->golongan_darah ?? '') == 'AB' ? 'selected' : '' }}>
                                            AB</option>
                                        <option value="O"
                                            {{ old('golongan_darah', $pendaftaran->golongan_darah ?? '') == 'O' ? 'selected' : '' }}>
                                            O</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Anak Ke-</label>
                                    <input type="number" name="anak_ke" class="form-control"
                                        value="{{ old('anak_ke', $pendaftaran->anak_ke ?? '') }}" min="1">
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label required">Alamat Lengkap</label>
                            <textarea name="alamat" class="form-control" rows="3" required>{{ old('alamat', $pendaftaran->alamat ?? '') }}</textarea>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Catatan Khusus</label>
                            <textarea name="catatan_khusus" class="form-control" rows="3">{{ old('catatan_khusus', $pendaftaran->catatan_khusus ?? '') }}</textarea>
                            <small class="text-muted">Informasi tentang alergi, kondisi kesehatan khusus, atau hal penting
                                lainnya</small>
                        </div>

                        <!-- Section: Data Ayah -->
                        <div class="section-divider section-ayah">
                            <h5><i class="fas fa-user"></i> Data Ayah</h5>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label required">Nama Lengkap Ayah</label>
                                    <input type="text" name="nama_ayah" class="form-control"
                                        value="{{ old('nama_ayah', $pendaftaran->nama_ayah ?? '') }}" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label required">Tanggal Lahir Ayah</label>
                                    <input type="date" name="ttl_ayah" class="form-control"
                                        value="{{ old('ttl_ayah', $ttl_ayah_date ?? '') }}" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label required">Pendidikan Terakhir</label>
                                    <input type="text" name="pendidikan_ayah" class="form-control"
                                        value="{{ old('pendidikan_ayah', $pendaftaran->pendidikan_ayah ?? '') }}"
                                        required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label required">Pekerjaan</label>
                                    <input type="text" name="pekerjaan_ayah" class="form-control"
                                        value="{{ old('pekerjaan_ayah', $pendaftaran->pekerjaan_ayah ?? '') }}" required>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Penghasilan per Bulan (Rp)</label>
                            <input type="number" name="penghasilan_ayah" class="form-control"
                                value="{{ old('penghasilan_ayah', $pendaftaran->penghasilan_ayah ?? '') }}"
                                step="0.01">
                        </div>

                        <!-- Section: Data Ibu -->
                        <div class="section-divider section-ibu">
                            <h5><i class="fas fa-user"></i> Data Ibu</h5>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label required">Nama Lengkap Ibu</label>
                                    <input type="text" name="nama_ibu" class="form-control"
                                        value="{{ old('nama_ibu', $pendaftaran->nama_ibu ?? '') }}" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label required">Tanggal Lahir Ibu</label>
                                    <input type="date" name="ttl_ibu" class="form-control"
                                        value="{{ old('ttl_ibu', $ttl_ibu_date ?? '') }}" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label required">Pendidikan Terakhir</label>
                                    <input type="text" name="pendidikan_ibu" class="form-control"
                                        value="{{ old('pendidikan_ibu', $pendaftaran->pendidikan_ibu ?? '') }}" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label required">Pekerjaan</label>
                                    <input type="text" name="pekerjaan_ibu" class="form-control"
                                        value="{{ old('pekerjaan_ibu', $pendaftaran->pekerjaan_ibu ?? '') }}" required>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Penghasilan per Bulan (Rp)</label>
                            <input type="number" name="penghasilan_ibu" class="form-control"
                                value="{{ old('penghasilan_ibu', $pendaftaran->penghasilan_ibu ?? '') }}" step="0.01">
                        </div>

                        <!-- Section: Kontak -->
                        <div class="section-divider section-kontak">
                            <h5><i class="fas fa-phone"></i> Informasi Kontak</h5>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label required">Nomor HP Orang Tua</label>
                                    <input type="text" name="hp_ortu" class="form-control"
                                        value="{{ old('hp_ortu', $pendaftaran->hp_ortu ?? '') }}" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Nomor HP Darurat</label>
                                    <input type="text" name="no_hp_darurat" class="form-control"
                                        value="{{ old('no_hp_darurat', $pendaftaran->no_hp_darurat ?? '') }}">
                                </div>
                            </div>
                        </div>

                        <!-- Section: Dokumen -->
                        <div class="section-divider section-dokumen">
                            <h5><i class="fas fa-file-upload"></i> Dokumen Persyaratan</h5>
                        </div>

                        <div class="alert-box alert-warning">
                            <i class="fas fa-exclamation-triangle"></i>
                            <p>Jika ingin mengganti dokumen, upload file baru. Jika tidak, dokumen lama akan tetap
                                digunakan.</p>
                        </div>

                        <!-- Pas Foto -->
                        <div class="form-group">
                            <label class="form-label">Pas Foto Anak (3x4)</label>
                            <div class="file-upload-box">
                                @if (isset($dokumen->pas_foto))
                                    <div class="current-file">
                                        {{-- Ganti dari asset('storage/...') ke route view dokumen --}}
                                        <img src="{{ route('ortu.formulir.dokumen.view', ['id' => $pendaftaran->id, 'jenis' => 'pas_foto']) }}"
                                            alt="Pas Foto"
                                            style="max-width: 150px; max-height: 200px; object-fit: cover; border-radius: 8px;">
                                        <div class="file-info">
                                            <div class="file-name">{{ basename($dokumen->pas_foto) }}</div>
                                            <div class="file-size">
                                                {{ round(Storage::disk('local')->size($dokumen->pas_foto) / 1024, 2) }} KB
                                            </div>
                                        </div>
                                        <a href="{{ route('ortu.formulir.dokumen.view', ['id' => $pendaftaran->id, 'jenis' => 'pas_foto']) }}"
                                            class="btn-view-file" target="_blank">
                                            <i class="fas fa-eye"></i> Lihat
                                        </a>
                                    </div>
                                @endif
                                <div class="upload-new-file">
                                    <input type="file" name="pas_foto" id="pasFoto" accept="image/*">
                                    <label for="pasFoto" class="btn-upload-new">
                                        <i class="fas fa-upload"></i> Upload File Baru
                                    </label>
                                    <small class="text-muted d-block mt-2">Format: JPG, PNG (Max: 2MB)</small>
                                </div>
                            </div>
                        </div>

                        <!-- Foto KTP -->
                        <div class="form-group">
                            <label class="form-label">Fotokopi KTP Orang Tua</label>
                            <div class="file-upload-box">
                                @if (isset($dokumen->foto_ktp))
                                    <div class="current-file">
                                        <div class="file-icon">
                                            <i class="fas fa-id-card"></i>
                                        </div>
                                        <div class="file-info">
                                            <div class="file-name">{{ basename($dokumen->foto_ktp) }}</div>
                                            <div class="file-size">{{ $dokumen->foto_ktp_size ?? 'N/A' }}</div>
                                        </div>
                                        <a href="{{ route('ortu.formulir.dokumen.view', ['id' => $pendaftaran->id, 'jenis' => 'foto_ktp']) }}"
                                            class="btn-view-file" target="_blank">
                                            <i class="fas fa-eye"></i> Lihat
                                        </a>
                                    </div>
                                @endif
                                <div class="upload-new-file">
                                    <input type="file" name="foto_ktp" id="fotoKtp" accept="image/*,.pdf">
                                    <label for="fotoKtp" class="btn-upload-new">
                                        <i class="fas fa-upload"></i> Upload File Baru
                                    </label>
                                    <small class="text-muted d-block mt-2">Format: JPG, PNG, PDF (Max: 2MB)</small>
                                </div>
                            </div>
                        </div>

                        <!-- Kartu Keluarga -->
                        <div class="form-group">
                            <label class="form-label">Kartu Keluarga (KK)</label>
                            <div class="file-upload-box">
                                @if (isset($dokumen->kartu_keluarga))
                                    <div class="current-file">
                                        <div class="file-icon">
                                            <i class="fas fa-users"></i>
                                        </div>
                                        <div class="file-info">
                                            <div class="file-name">{{ basename($dokumen->kartu_keluarga) }}</div>
                                            <div class="file-size">{{ $dokumen->kartu_keluarga_size ?? 'N/A' }}</div>
                                        </div>
                                        <a href="{{ route('ortu.formulir.dokumen.view', ['id' => $pendaftaran->id, 'jenis' => 'kartu_keluarga']) }}"
                                            class="btn-view-file" target="_blank">
                                            <i class="fas fa-eye"></i> Lihat
                                        </a>
                                    </div>
                                @endif
                                <div class="upload-new-file">
                                    <input type="file" name="kartu_keluarga" id="kartuKeluarga"
                                        accept="image/*,.pdf">
                                    <label for="kartuKeluarga" class="btn-upload-new">
                                        <i class="fas fa-upload"></i> Upload File Baru
                                    </label>
                                    <small class="text-muted d-block mt-2">Format: JPG, PNG, PDF (Max: 2MB)</small>
                                </div>
                            </div>
                        </div>

                        <!-- Akta Kelahiran -->
                        <div class="form-group">
                            <label class="form-label">Akta Kelahiran</label>
                            <div class="file-upload-box">
                                @if (isset($dokumen->akta_kelahiran))
                                    <div class="current-file">
                                        <div class="file-icon">
                                            <i class="fas fa-file-alt"></i>
                                        </div>
                                        <div class="file-info">
                                            <div class="file-name">{{ basename($dokumen->akta_kelahiran) }}</div>
                                            <div class="file-size">{{ $dokumen->akta_kelahiran_size ?? 'N/A' }}</div>
                                        </div>
                                        <a href="{{ route('ortu.formulir.dokumen.view', ['id' => $pendaftaran->id, 'jenis' => 'akta_kelahiran']) }}"
                                            class="btn-view-file" target="_blank">
                                            <i class="fas fa-eye"></i> Lihat
                                        </a>
                                    </div>
                                @endif
                                <div class="upload-new-file">
                                    <input type="file" name="akta_kelahiran" id="aktaKelahiran"
                                        accept="image/*,.pdf">
                                    <label for="aktaKelahiran" class="btn-upload-new">
                                        <i class="fas fa-upload"></i> Upload File Baru
                                    </label>
                                    <small class="text-muted d-block mt-2">Format: JPG, PNG, PDF (Max: 2MB)</small>
                                </div>
                            </div>
                        </div>

                        <!-- KMS -->
                        <div class="form-group">
                            <label class="form-label">Kartu Menuju Sehat (KMS)</label>
                            <div class="file-upload-box">
                                @if (isset($dokumen->kms))
                                    <div class="current-file">
                                        <div class="file-icon">
                                            <i class="fas fa-heartbeat"></i>
                                        </div>
                                        <div class="file-info">
                                            <div class="file-name">{{ basename($dokumen->kms) }}</div>
                                            <div class="file-size">{{ $dokumen->kms_size ?? 'N/A' }}</div>
                                        </div>
                                        <a href="{{ route('ortu.formulir.dokumen.view', ['id' => $pendaftaran->id, 'jenis' => 'pas_foto']) }}"
                                            class="btn-view-file" target="_blank">
                                            <i class="fas fa-eye"></i> Lihat
                                        </a>
                                    </div>
                                @endif
                                <div class="upload-new-file">
                                    <input type="file" name="kms" id="kms" accept="image/*,.pdf">
                                    <label for="kms" class="btn-upload-new">
                                        <i class="fas fa-upload"></i> Upload File Baru
                                    </label>
                                    <small class="text-muted d-block mt-2">Format: JPG, PNG, PDF (Max: 2MB) -
                                        Opsional</small>
                                </div>
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div class="form-actions">
                            <a href="{{ route('ortu.dashboard') }}" class="btn-cancel">
                                <i class="fas fa-times"></i> Batal
                            </a>
                            <button type="submit" class="btn-submit">
                                <i class="fas fa-save"></i> Simpan Perubahan
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
@section('scripts')
    <script src="{{ asset('js/ortu/pendaftaran/edit-pendaftaran.js') }}"></script>

    {{-- Sweet Alert untuk Error Validasi dari Backend --}}
    @if (session('swal_error_validation'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: 'error',
                    title: '<strong>Validasi Gagal!</strong>',
                    html: `
                        <div style="text-align: left; max-height: 400px; overflow-y: auto; padding: 10px;">
                            <p style="margin-bottom: 15px; color: #666;">Mohon perbaiki kesalahan berikut:</p>
                            <div style="line-height: 1.8;">
                                {!! session('swal_error_list') !!}
                            </div>
                        </div>
                    `,
                    confirmButtonColor: '#b10d14',
                    confirmButtonText: '<i class="fas fa-check"></i> Mengerti',
                    width: '600px'
                });
            });
        </script>
    @endif

    {{-- Sweet Alert untuk Success/Error/Warning Biasa --}}
    @if (session('swal_title'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: '{{ session('swal_icon', 'info') }}',
                    title: '{{ session('swal_title') }}',
                    text: '{{ session('swal_text') }}',
                    confirmButtonColor: '#b10d14',
                    confirmButtonText: 'OK'
                });
            });
        </script>
    @endif
@endsection
