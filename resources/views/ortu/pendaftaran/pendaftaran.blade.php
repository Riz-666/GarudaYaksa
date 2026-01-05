@extends('ortu.ortu-layouts.ortu-app')
<title>@yield('title', 'Formulir Pendaftaran | KB - TK Garuda Yaksa')</title>
@section('css')
    <link rel="stylesheet" href="{{ asset('css/ortu/pendaftaran/pendaftaran.css') }}">
@endsection
@section('page-title', 'Formulir Pendaftaran')
@section('ortu-body')
    <div class="container-fluid">
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-0">Lengkapi formulir di bawah ini untuk mendaftarkan calon siswa</p>
                    </div>
                    <a href="{{ route('ortu.dashboard') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>
        </div>
        @if($hasReachedMax)
            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                <div class="d-flex align-items-start">
                    <i class="fas fa-exclamation-triangle me-3 mt-1" style="font-size: 1.5rem;"></i>
                    <div>
                        <h5 class="alert-heading mb-2">Batas Maksimal Pendaftaran Tercapai</h5>
                        <p class="mb-0">
                            Anda sudah memiliki <strong>{{ $pendingCount }} pendaftaran</strong> yang sedang diproses.
                            Anda tidak dapat membuat pendaftaran baru hingga salah satu pendaftaran diterima atau ditolak.
                        </p>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif

            @if(!$hasReachedMax)
            <div class="alert alert-info alert-dismissible fade show" role="alert">
                <div class="d-flex align-items-center">
                    <i class="fas fa-info-circle me-3" style="font-size: 1.5rem;"></i>
                    <div>
                        <strong>Sisa Kuota:</strong> Anda dapat mendaftarkan <strong>{{ 3 - $pendingCount }}</strong> anak lagi.
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        <div class="row">
            <div class="col-12">
                <form id="registrationForm" action="{{ route('ortu.formulir.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="form-wizard">
                        <div class="wizard-header">
                            <h3><i class="fas fa-clipboard-list"></i> Pendaftaran Siswa Baru</h3>
                            <p id="tahun-ajaran"></p>
                        </div>

                        <div class="wizard-steps">
                            <div class="step-item active" data-step="1">
                                <div class="step-number">1</div>
                                <div class="step-label">Pilih Program</div>
                            </div>
                            <div class="step-item" data-step="2">
                                <div class="step-number">2</div>
                                <div class="step-label">Data Anak</div>
                            </div>
                            <div class="step-item" data-step="3">
                                <div class="step-number">3</div>
                                <div class="step-label">Data Orang Tua</div>
                            </div>
                            <div class="step-item" data-step="4">
                                <div class="step-number">4</div>
                                <div class="step-label">Upload Dokumen</div>
                            </div>
                            <div class="step-item" data-step="5">
                                <div class="step-number">5</div>
                                <div class="step-label">Konfirmasi</div>
                            </div>
                        </div>

                        <div class="wizard-content">
                            <div class="form-step active" data-step="1">
                                <h4 class="step-title">Pilih Program Pendidikan</h4>
                                <div class="info-box">
                                    <i class="fas fa-info-circle"></i>
                                    <p>Pilih program yang sesuai dengan usia anak Anda</p>
                                </div>
                                <div class="program-cards">
                                    <label class="program-card">
                                        <input type="radio" name="program" value="kb_a" required>
                                        <div class="program-icon"><i class="fas fa-baby"></i></div>
                                        <h5>KB A</h5>
                                        <p>Usia 2-3 Tahun</p>
                                        <p class="mt-2"><small>Kelompok Bermain tingkat dasar</small></p>
                                    </label>
                                    <label class="program-card">
                                        <input type="radio" name="program" value="kb_b" required>
                                        <div class="program-icon"><i class="fas fa-child"></i></div>
                                        <h5>KB B</h5>
                                        <p>Usia 3-4 Tahun</p>
                                        <p class="mt-2"><small>Kelompok Bermain tingkat lanjut</small></p>
                                    </label>
                                    <label class="program-card">
                                        <input type="radio" name="program" value="tk_a" required>
                                        <div class="program-icon"><i class="fas fa-graduation-cap"></i></div>
                                        <h5>TK A</h5>
                                        <p>Usia 4-5 Tahun</p>
                                        <p class="mt-2"><small>Taman Kanak-kanak tingkat A</small></p>
                                    </label>
                                    <label class="program-card">
                                        <input type="radio" name="program" value="tk_b" required>
                                        <div class="program-icon"><i class="fas fa-user-graduate"></i></div>
                                        <h5>TK B</h5>
                                        <p>Usia 5-6 Tahun</p>
                                        <p class="mt-2"><small>Taman Kanak-kanak tingkat B</small></p>
                                    </label>
                                </div>
                                <div class="form-group mt-4">
                                    <label class="form-label required">Jenis Pendaftaran</label>
                                    <div class="radio-group">
                                        <label class="custom-radio">
                                            <input type="radio" name="jenis_pendaftaran" value="baru" required>
                                            <span>Siswa Baru</span>
                                        </label>
                                        <label class="custom-radio">
                                            <input type="radio" name="jenis_pendaftaran" value="pindahan">
                                            <span>Pindahan</span>
                                        </label>
                                        <label class="custom-radio">
                                            <input type="radio" name="jenis_pendaftaran" value="naik_kelas">
                                            <span>Naik Kelas</span>
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div class="form-step" data-step="2">
                                <h4 class="step-title">Data Calon Siswa</h4>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label required">Nama Lengkap Anak</label>
                                            <input type="text" name="nama_siswa" class="form-control" placeholder="Masukkan nama lengkap" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label required">NIK Anak</label>
                                            <input type="text" name="nik_siswa" class="form-control" placeholder="16 digit NIK" maxlength="16" required>
                                            <small>Note : Nik Anak Yang Di Daftarkan Tidak Boleh Sama</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label required">Tempat Lahir</label>
                                            <input type="text" name="tempat_lahir" class="form-control @error('tempat_lahir') is-invalid @enderror" value="{{ old('tempat_lahir') }}" placeholder="Contoh: Jakarta" required>
                                            @error('tempat_lahir')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label required">Tanggal Lahir</label>
                                            <input type="date" name="tanggal_lahir" class="form-control @error('tanggal_lahir') is-invalid @enderror" value="{{ old('tanggal_lahir') }}" required>
                                            @error('tanggal_lahir')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label required">Usia Anak (Tahun)</label>
                                            <input type="number" name="usia_anak" class="form-control" placeholder="Masukkan usia" min="2" max="7" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label">Anak Ke-</label>
                                            <input type="number" name="anak_ke" class="form-control" placeholder="Masukkan urutan anak" min="1">
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label required">Jenis Kelamin</label>
                                            <div class="radio-group">
                                                <label class="custom-radio">
                                                    <input type="radio" name="jenis_kelamin" value="L" required>
                                                    <span>Laki-laki</span>
                                                </label>
                                                <label class="custom-radio">
                                                    <input type="radio" name="jenis_kelamin" value="P">
                                                    <span>Perempuan</span>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="form-label">Tinggi Badan (cm)</label>
                                            <input type="number" name="tinggi_badan" class="form-control" placeholder="Contoh: 100">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="form-label">Berat Badan (kg)</label>
                                            <input type="number" name="berat_badan" class="form-control" placeholder="Contoh: 15">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="form-label">Golongan Darah</label>
                                            <select name="golongan_darah" class="form-select">
                                                <option value="">Pilih</option>
                                                <option value="A">A</option>
                                                <option value="B">B</option>
                                                <option value="AB">AB</option>
                                                <option value="O">O</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="form-label required">Alamat Lengkap</label>
                                    <textarea name="alamat" class="form-control" rows="3" placeholder="Masukkan alamat lengkap tempat tinggal" required>{{ Auth::user()->alamat }}</textarea>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Catatan Khusus</label>
                                    <textarea name="catatan_khusus" class="form-control" rows="3" placeholder="Contoh: Alergi makanan, riwayat penyakit, dll (Opsional)"></textarea>
                                    <small class="text-muted">Informasi tentang alergi, kondisi kesehatan khusus, atau hal penting lainnya</small>
                                </div>
                            </div>

                            <div class="form-step" data-step="3">
                                <h4 class="step-title">Data Orang Tua / Wali</h4>
                                <h5 class="mb-3 text-primary"><i class="fas fa-user"></i> Data Ayah</h5>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label required">Nama Lengkap Ayah</label>
                                            <input type="text" name="nama_ayah" class="form-control" placeholder="Masukkan nama lengkap" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label required">Tanggal Lahir Ayah</label>
                                            <input type="date" name="ttl_ayah" class="form-control" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label required">Pendidikan Terakhir Ayah</label>
                                            <input type="text" name="pendidikan_ayah" class="form-control @error('pendidikan_ayah') is-invalid @enderror" value="{{ old('pendidikan_ayah') }}" placeholder="Contoh: S1" required>
                                            @error('pendidikan_ayah')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label required">Pekerjaan Ayah</label>
                                            <input type="text" name="pekerjaan_ayah" class="form-control" placeholder="Contoh: Pegawai Swasta" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Penghasilan Ayah (per bulan)</label>
                                    <input type="number" name="penghasilan_ayah" class="form-control" placeholder="Masukkan penghasilan (Rp)" step="0.01">
                                </div>
                                <hr class="my-4">
                                <h5 class="mb-3 text-danger"><i class="fas fa-user"></i> Data Ibu</h5>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label required">Nama Lengkap Ibu</label>
                                            <input type="text" name="nama_ibu" class="form-control" placeholder="Masukkan nama lengkap" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label required">Tanggal Lahir Ibu</label>
                                            <input type="date" name="ttl_ibu" class="form-control" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label required">Pendidikan Terakhir Ibu</label>
                                            <input type="text" name="pendidikan_ibu" class="form-control @error('pendidikan_ibu') is-invalid @enderror" value="{{ old('pendidikan_ibu') }}" placeholder="Contoh: SMA" required>
                                            @error('pendidikan_ibu')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label required">Pekerjaan Ibu</label>
                                            <input type="text" name="pekerjaan_ibu" class="form-control" placeholder="Contoh: Ibu Rumah Tangga" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Penghasilan Ibu (per bulan)</label>
                                    <input type="number" name="penghasilan_ibu" class="form-control" placeholder="Masukkan penghasilan (Rp)" step="0.01">
                                </div>
                                <hr class="my-4">
                                <h5 class="mb-3 text-success"><i class="fas fa-phone"></i> Kontak</h5>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label required">Nomor HP Orang Tua</label>
                                            <input type="text" name="hp_ortu" class="form-control" placeholder="Contoh: 081234567890" value="{{ Auth::user()->no_hp }}" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label">Nomor HP Darurat</label>
                                            <input type="text" name="no_hp_darurat" class="form-control" placeholder="Nomor yang dapat dihubungi">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="form-step" data-step="4">
                                <h4 class="step-title">Upload Dokumen Persyaratan</h4>
                                <div class="info-box">
                                    <i class="fas fa-info-circle"></i>
                                    <p>Upload dokumen dalam format JPG, PNG, atau PDF dengan ukuran maksimal 2MB per file</p>
                                </div>
                                <div class="form-group">
                                    <label class="form-label required">Pas Foto Anak (3x4)</label>
                                    <div class="upload-box" id="uploadPasFoto">
                                        <input type="file" name="pas_foto" accept="image/*" required>
                                        <div class="upload-icon"><i class="fas fa-camera"></i></div>
                                        <div class="upload-text"><strong>Klik untuk upload</strong> atau drag & drop<br><small>Format: JPG, PNG (Max: 2MB)</small></div>
                                    </div>
                                    <div class="file-preview" id="previewPasFoto">
                                        <img src="" alt="Preview">
                                        <div class="file-info"><div class="file-name"></div><div class="file-size"></div></div>
                                        <button type="button" class="btn-remove-file"><i class="fas fa-times-circle"></i></button>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="form-label required">Fotokopi KTP Orang Tua</label>
                                    <div class="upload-box" id="uploadKtp">
                                        <input type="file" name="foto_ktp" accept="image/*,.pdf" required>
                                        <div class="upload-icon"><i class="fas fa-id-card"></i></div>
                                        <div class="upload-text"><strong>Klik untuk upload</strong> atau drag & drop<br><small>Format: JPG, PNG, PDF (Max: 2MB)</small></div>
                                    </div>
                                    <div class="file-preview" id="previewKtp">
                                        <img src="" alt="Preview">
                                        <div class="file-info"><div class="file-name"></div><div class="file-size"></div></div>
                                        <button type="button" class="btn-remove-file"><i class="fas fa-times-circle"></i></button>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="form-label required">Kartu Keluarga (KK)</label>
                                    <div class="upload-box" id="uploadKk">
                                        <input type="file" name="kartu_keluarga" accept="image/*,.pdf" required>
                                        <div class="upload-icon"><i class="fas fa-users"></i></div>
                                        <div class="upload-text"><strong>Klik untuk upload</strong> atau drag & drop<br><small>Format: JPG, PNG, PDF (Max: 2MB)</small></div>
                                    </div>
                                    <div class="file-preview" id="previewKk">
                                        <img src="" alt="Preview">
                                        <div class="file-info"><div class="file-name"></div><div class="file-size"></div></div>
                                        <button type="button" class="btn-remove-file"><i class="fas fa-times-circle"></i></button>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="form-label required">Akta Kelahiran</label>
                                    <div class="upload-box" id="uploadAkta">
                                        <input type="file" name="akta_kelahiran" accept="image/*,.pdf" required>
                                        <div class="upload-icon"><i class="fas fa-file-alt"></i></div>
                                        <div class="upload-text"><strong>Klik untuk upload</strong> atau drag & drop<br><small>Format: JPG, PNG, PDF (Max: 2MB)</small></div>
                                    </div>
                                    <div class="file-preview" id="previewAkta">
                                        <img src="" alt="Preview">
                                        <div class="file-info"><div class="file-name"></div><div class="file-size"></div></div>
                                        <button type="button" class="btn-remove-file"><i class="fas fa-times-circle"></i></button>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Kartu Menuju Sehat (KMS)</label>
                                    <div class="upload-box" id="uploadKms">
                                        <input type="file" name="kms" accept="image/*,.pdf">
                                        <div class="upload-icon"><i class="fas fa-heartbeat"></i></div>
                                        <div class="upload-text"><strong>Klik untuk upload</strong> atau drag & drop<br><small>Format: JPG, PNG, PDF (Max: 2MB) - Opsional</small></div>
                                    </div>
                                    <div class="file-preview" id="previewKms">
                                        <img src="" alt="Preview">
                                        <div class="file-info"><div class="file-name"></div><div class="file-size"></div></div>
                                        <button type="button" class="btn-remove-file"><i class="fas fa-times-circle"></i></button>
                                    </div>
                                </div>
                            </div>

                            <div class="form-step" data-step="5">
                                <h4 class="step-title">Konfirmasi Data</h4>
                                <div class="info-box">
                                    <i class="fas fa-check-circle"></i>
                                    <p>Pastikan semua data yang Anda masukkan sudah benar sebelum mengirim formulir</p>
                                </div>
                                <div class="card mb-3">
                                    <div class="card-header bg-primary text-white">
                                        <h6 class="mb-0"><i class="fas fa-graduation-cap"></i> Program Pendidikan</h6>
                                    </div>
                                    <div class="card-body">
                                        <table class="table table-borderless mb-0">
                                            <tr><td width="200"><strong>Program</strong></td><td><span id="summaryProgram">-</span></td></tr>
                                            <tr><td><strong>Jenis Pendaftaran</strong></td><td><span id="summaryJenisPendaftaran">-</span></td></tr>
                                        </table>
                                    </div>
                                </div>
                                <div class="card mb-3">
                                    <div class="card-header bg-success text-white">
                                        <h6 class="mb-0"><i class="fas fa-child"></i> Data Calon Siswa</h6>
                                    </div>
                                    <div class="card-body">
                                        <table class="table table-borderless mb-0">
                                            <tr><td width="200"><strong>Nama Lengkap</strong></td><td><span id="summaryNamaSiswa">-</span></td></tr>
                                            <tr><td><strong>NIK</strong></td><td><span id="summaryNikSiswa">-</span></td></tr>
                                            <tr><td><strong>TTL</strong></td><td><span id="summaryTtlSiswa">-</span></td></tr>
                                            <tr><td><strong>Usia</strong></td><td><span id="summaryUsiaSiswa">-</span> Tahun</td></tr>
                                            <tr><td><strong>Jenis Kelamin</strong></td><td><span id="summaryJenisKelamin">-</span></td></tr>
                                            <tr><td><strong>Alamat</strong></td><td><span id="summaryAlamat">-</span></td></tr>
                                        </table>
                                    </div>
                                </div>
                                <div class="card mb-3">
                                    <div class="card-header bg-info text-white">
                                        <h6 class="mb-0"><i class="fas fa-users"></i> Data Orang Tua</h6>
                                    </div>
                                    <div class="card-body">
                                        <table class="table table-borderless mb-0">
                                            <tr><td width="200"><strong>Nama Ayah</strong></td><td><span id="summaryNamaAyah">-</span></td></tr>
                                            <tr><td><strong>Pekerjaan Ayah</strong></td><td><span id="summaryPekerjaanAyah">-</span></td></tr>
                                            <tr><td><strong>Nama Ibu</strong></td><td><span id="summaryNamaIbu">-</span></td></tr>
                                            <tr><td><strong>Pekerjaan Ibu</strong></td><td><span id="summaryPekerjaanIbu">-</span></td></tr>
                                            <tr><td><strong>No. HP</strong></td><td><span id="summaryHpOrtu">-</span></td></tr>
                                        </table>
                                    </div>
                                </div>
                                <div class="card mb-3">
                                    <div class="card-header bg-warning text-white">
                                        <h6 class="mb-0"><i class="fas fa-file-upload"></i> Dokumen Terupload</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="row" id="summaryDokumen"></div>
                                    </div>
                                </div>
                                <div class="form-check mt-4">
                                    <input class="form-check-input" type="checkbox" id="agreementCheck" required>
                                    <label class="form-check-label" for="agreementCheck">
                                        Saya menyatakan bahwa data yang saya isi adalah benar dan dapat dipertanggungjawabkan. Saya bersedia mengikuti semua peraturan yang berlaku di KB - TK Garuda Yaksa.
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="wizard-actions">
                            <button type="button" class="btn-wizard btn-prev" id="btnPrev" style="display: none;">
                                <i class="fas fa-arrow-left"></i> Sebelumnya
                            </button>
                            <button type="button" class="btn-wizard btn-next" id="btnNext">
                                Selanjutnya <i class="fas fa-arrow-right"></i>
                            </button>
                            <button type="submit" class="btn-wizard btn-submit" id="btnSubmit" style="display: none;">
                                <i class="fas fa-paper-plane"></i> Kirim Pendaftaran
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="{{ asset('js/ortu/pendaftaran/pendaftaran.js') }}"></script>

    @if(session('swal_error_validation'))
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
@endsection
