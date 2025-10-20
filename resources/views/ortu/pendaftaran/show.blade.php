@extends('ortu.ortu-layouts.ortu-app')
<title>@yield('title', 'Detail Pendaftaran | ' . $siteSetting->nama_sekolah)</title>
@section('css')
    <link rel="stylesheet" href="{{ asset('css/ortu/pendaftaran/show.css') }}">
@endsection
@section('ortu-body')

    <div class="container-fluid">
        <!-- Page Header -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <div>
                        <h2 class="mb-1">Detail Pendaftaran</h2>
                        <p class="text-muted mb-0">Informasi lengkap pendaftaran calon siswa</p>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('ortu.status') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Status Banner -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="status-banner {{ strtolower($pendaftaran->status) }}">
                    <div class="status-banner-icon">
                        @if ($pendaftaran->status == 'diajukan')
                            <i class="fas fa-clock"></i>
                        @elseif($pendaftaran->status == 'diproses')
                            <i class="fas fa-spinner fa-spin"></i>
                        @elseif($pendaftaran->status == 'diterima')
                            <i class="fas fa-check-circle"></i>
                        @endif
                    </div>
                    <div class="status-banner-content">
                        <h4>
                            @if ($pendaftaran->status == 'diajukan')
                                Pendaftaran Menunggu Verifikasi
                            @elseif($pendaftaran->status == 'diproses')
                                Pendaftaran Sedang Diproses
                            @elseif($pendaftaran->status == 'diterima')
                                Selamat! Pendaftaran Diterima
                            @endif
                        </h4>
                        <p class="mb-0">
                            <strong>No. Pendaftaran:</strong> {{ $pendaftaran->no_pendaftaran }}
                            <span class="mx-2">•</span>
                            <strong>Tanggal:</strong> {{ $pendaftaran->created_at->format('d F Y, H:i') }} WIB
                        </p>
                    </div>
                    <div class="status-banner-actions">
                        @if ($pendaftaran->status == 'diajukan')
                            <button type="button" class="btn-action btn-edit"
                                onclick="window.location='{{ route('ortu.formulir.edit', $pendaftaran->id) }}'">
                                <i class="fas fa-edit"></i> Edit
                            </button>
                            <button type="button" class="btn-action btn-delete"
                                onclick="confirmDelete({{ $pendaftaran->id }})">
                                <i class="fas fa-trash-alt"></i> Hapus
                            </button>
                        @elseif($pendaftaran->status == 'diterima')
                            <!-- Preview Surat di Browser -->
                            <a href="{{ route('ortu.formulir.view-surat', $pendaftaran->id) }}" class="btn-preview"
                                target="_blank" title="Lihat surat penerimaan">
                                <i class="fas fa-file-pdf"></i> Lihat Surat
                            </a>

                            <!-- Download Surat -->
                            <a href="{{ route('ortu.formulir.download-surat', $pendaftaran->id) }}" class="btn-download"
                                title="Download surat penerimaan">
                                <i class="fas fa-download"></i> Download Surat
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Left Column -->
            <div class="col-lg-8">
                <!-- Data Program -->
                <div class="detail-card mb-4">
                    <div class="detail-card-header">
                        <i class="fas fa-graduation-cap"></i>
                        <h5>Informasi Program</h5>
                    </div>
                    <div class="detail-card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="detail-item">
                                    <label>Program</label>
                                    <div class="value">
                                        <span class="badge-program">{{ $pendaftaran->program_name }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="detail-item">
                                    <label>Jenis Pendaftaran</label>
                                    <div class="value">
                                        @if ($pendaftaran->jenis_pendaftaran == 'baru')
                                            <span class="badge-type new">Siswa Baru</span>
                                        @elseif($pendaftaran->jenis_pendaftaran == 'pindahan')
                                            <span class="badge-type transfer">Pindahan</span>
                                        @else
                                            <span class="badge-type upgrade">Naik Kelas</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="detail-item">
                                    <label>Tahun Ajaran</label>
                                    <div class="value">
                                        {{ $pendaftaran->tahun_ajaran }}/{{ $pendaftaran->tahun_ajaran + 1 }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Data Calon Siswa -->
                <div class="detail-card mb-4">
                    <div class="detail-card-header">
                        <i class="fas fa-child"></i>
                        <h5>Data Calon Siswa</h5>
                    </div>
                    <div class="detail-card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="detail-item">
                                    <label>Nama Lengkap</label>
                                    <div class="value">{{ $pendaftaran->nama_siswa }}</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="detail-item">
                                    <label>NIK</label>
                                    <div class="value">{{ $pendaftaran->nik_siswa }}</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="detail-item">
                                    <label>Tempat, Tanggal Lahir</label>
                                    <div class="value">{{ $pendaftaran->ttl_siswa }}</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="detail-item">
                                    <label>Usia</label>
                                    <div class="value">{{ $pendaftaran->usia_anak }} Tahun</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="detail-item">
                                    <label>Jenis Kelamin</label>
                                    <div class="value">
                                        @if ($pendaftaran->jenis_kelamin == 'L')
                                            <span class="badge-gender male"><i class="fas fa-mars"></i> Laki-laki</span>
                                        @else
                                            <span class="badge-gender female"><i class="fas fa-venus"></i> Perempuan</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="detail-item">
                                    <label>Anak Ke-</label>
                                    <div class="value">{{ $pendaftaran->anak_ke ?? '-' }}</div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="detail-item">
                                    <label>Tinggi Badan</label>
                                    <div class="value">
                                        {{ $pendaftaran->tinggi_badan ? $pendaftaran->tinggi_badan . ' cm' : '-' }}</div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="detail-item">
                                    <label>Berat Badan</label>
                                    <div class="value">
                                        {{ $pendaftaran->berat_badan ? $pendaftaran->berat_badan . ' kg' : '-' }}</div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="detail-item">
                                    <label>Golongan Darah</label>
                                    <div class="value">{{ $pendaftaran->golongan_darah ?? '-' }}</div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="detail-item">
                                    <label>Alamat Lengkap</label>
                                    <div class="value">{{ $pendaftaran->alamat }}</div>
                                </div>
                            </div>
                            @if ($pendaftaran->catatan_khusus)
                                <div class="col-12">
                                    <div class="detail-item">
                                        <label>Catatan Khusus</label>
                                        <div class="value alert-info">
                                            <i class="fas fa-info-circle"></i>
                                            {{ $pendaftaran->catatan_khusus }}
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Data Orang Tua -->
                <div class="detail-card mb-4">
                    <div class="detail-card-header">
                        <i class="fas fa-users"></i>
                        <h5>Data Orang Tua / Wali</h5>
                    </div>
                    <div class="detail-card-body">
                        <!-- Data Ayah -->
                        <div class="parent-section">
                            <h6 class="parent-title"><i class="fas fa-user text-primary"></i> Data Ayah</h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="detail-item">
                                        <label>Nama Lengkap</label>
                                        <div class="value">{{ $pendaftaran->nama_ayah }}</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="detail-item">
                                        <label>Tanggal Lahir</label>
                                        <div class="value">
                                            {{ $pendaftaran->ttl_ayah ? $pendaftaran->ttl_ayah->format('d F Y') : '-' }}
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="detail-item">
                                        <label>Pendidikan Terakhir</label>
                                        <div class="value">{{ $pendaftaran->pendidikan_ayah }}</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="detail-item">
                                        <label>Pekerjaan</label>
                                        <div class="value">{{ $pendaftaran->pekerjaan_ayah }}</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="detail-item">
                                        <label>Penghasilan per Bulan</label>
                                        <div class="value">
                                            {{ $pendaftaran->penghasilan_ayah ? 'Rp ' . number_format($pendaftaran->penghasilan_ayah, 0, ',', '.') : '-' }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <hr class="my-4">

                        <!-- Data Ibu -->
                        <div class="parent-section">
                            <h6 class="parent-title"><i class="fas fa-user text-danger"></i> Data Ibu</h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="detail-item">
                                        <label>Nama Lengkap</label>
                                        <div class="value">{{ $pendaftaran->nama_ibu }}</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="detail-item">
                                        <label>Tanggal Lahir</label>
                                        <div class="value">
                                            {{ $pendaftaran->ttl_ibu ? $pendaftaran->ttl_ibu->format('d F Y') : '-' }}
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="detail-item">
                                        <label>Pendidikan Terakhir</label>
                                        <div class="value">{{ $pendaftaran->pendidikan_ibu }}</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="detail-item">
                                        <label>Pekerjaan</label>
                                        <div class="value">{{ $pendaftaran->pekerjaan_ibu }}</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="detail-item">
                                        <label>Penghasilan per Bulan</label>
                                        <div class="value">
                                            {{ $pendaftaran->penghasilan_ibu ? 'Rp ' . number_format($pendaftaran->penghasilan_ibu, 0, ',', '.') : '-' }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <hr class="my-4">

                        <!-- Kontak -->
                        <div class="parent-section">
                            <h6 class="parent-title"><i class="fas fa-phone text-success"></i> Kontak</h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="detail-item">
                                        <label>No. HP Orang Tua</label>
                                        <div class="value">{{ $pendaftaran->hp_ortu }}</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="detail-item">
                                        <label>No. HP Darurat</label>
                                        <div class="value">{{ $pendaftaran->no_hp_darurat ?? '-' }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column -->
            <div class="col-lg-4">
                <!-- Dokumen Pendaftaran -->
                <div class="detail-card mb-4">
                    <div class="detail-card-header">
                        <i class="fas fa-file-upload"></i>
                        <h5>Dokumen Pendaftaran</h5>
                    </div>
                    <div class="detail-card-body">
                        @if ($pendaftaran->dokumen)
                            <!-- Pas Foto -->
                            @if ($pendaftaran->dokumen->pas_foto)
                                <div class="document-item">
                                    <div class="document-icon photo">
                                        <i class="fas fa-camera"></i>
                                    </div>
                                    <div class="document-info">
                                        <h6>Pas Foto 3x4</h6>
                                        profile
                                        <p>{{ Str::limit(basename($pendaftaran->dokumen->pas_foto), 20, '...') }}</p>
                                    </div>
                                    <div class="document-actions">
                                        <a href="{{ route('ortu.formulir.dokumen.view', ['id' => $pendaftaran->id, 'jenis' => 'pas_foto']) }}"
                                            target="_blank" class="btn-icon" title="Lihat">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('ortu.formulir.dokumen.download', ['id' => $pendaftaran->id, 'jenis' => 'pas_foto']) }}"
                                            class="btn-icon" title="Download">
                                            <i class="fas fa-download"></i>
                                        </a>
                                    </div>
                                </div>
                            @endif

                            <!-- Foto KTP -->
                            @if ($pendaftaran->dokumen->foto_ktp)
                                <div class="document-item">
                                    <div class="document-icon ktp">
                                        <i class="fas fa-id-card"></i>
                                    </div>
                                    <div class="document-info">
                                        <h6>Fotokopi KTP</h6>
                                        profile
                                        <p>{{ Str::limit(basename($pendaftaran->dokumen->foto_ktp), 20, '...') }}</p>
                                    </div>
                                    <div class="document-actions">
                                        <a href="{{ route('ortu.formulir.dokumen.view', ['id' => $pendaftaran->id, 'jenis' => 'foto_ktp']) }}"
                                            target="_blank" class="btn-icon" title="Lihat">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('ortu.formulir.dokumen.download', ['id' => $pendaftaran->id, 'jenis' => 'foto_ktp']) }}"
                                            class="btn-icon" title="Download">
                                            <i class="fas fa-download"></i>
                                        </a>
                                    </div>
                                </div>
                            @endif

                            <!-- Kartu Keluarga -->
                            @if ($pendaftaran->dokumen->kartu_keluarga)
                                <div class="document-item">
                                    <div class="document-icon kk">
                                        <i class="fas fa-users"></i>
                                    </div>
                                    <div class="document-info">
                                        <h6>Kartu Keluarga</h6>
                                        profile
                                        <p>{{ Str::limit(basename($pendaftaran->dokumen->kartu_keluarga), 20, '...') }}</p>
                                    </div>
                                    <div class="document-actions">
                                        <a href="{{ route('ortu.formulir.dokumen.view', ['id' => $pendaftaran->id, 'jenis' => 'kartu_keluarga']) }}"
                                            target="_blank" class="btn-icon" title="Lihat">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('ortu.formulir.dokumen.download', ['id' => $pendaftaran->id, 'jenis' => 'kartu_keluarga']) }}"
                                            class="btn-icon" title="Download">
                                            <i class="fas fa-download"></i>
                                        </a>
                                    </div>
                                </div>
                            @endif

                            <!-- Akta Kelahiran -->
                            @if ($pendaftaran->dokumen->akta_kelahiran)
                                <div class="document-item">
                                    <div class="document-icon akta">
                                        <i class="fas fa-file-alt"></i>
                                    </div>
                                    <div class="document-info">
                                        <h6>Akta Kelahiran</h6>
                                        profile
                                        <p>{{ Str::limit(basename($pendaftaran->dokumen->akta_kelahiran), 20, '...') }}</p>
                                    </div>
                                    <div class="document-actions">
                                        <a href="{{ route('ortu.formulir.dokumen.view', ['id' => $pendaftaran->id, 'jenis' => 'akta_kelahiran']) }}"
                                            target="_blank" class="btn-icon" title="Lihat">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('ortu.formulir.dokumen.download', ['id' => $pendaftaran->id, 'jenis' => 'akta_kelahiran']) }}"
                                            class="btn-icon" title="Download">
                                            <i class="fas fa-download"></i>
                                        </a>
                                    </div>
                                </div>
                            @endif

                            <!-- KMS -->
                            @if ($pendaftaran->dokumen->kms)
                                <div class="document-item">
                                    <div class="document-icon kms">
                                        <i class="fas fa-heartbeat"></i>
                                    </div>
                                    <div class="document-info">
                                        <h6>Kartu Menuju Sehat</h6>
                                        profile
                                        <p>{{ Str::limit(basename($pendaftaran->dokumen->kms), 20, '...') }}</p>
                                    </div>
                                    <div class="document-actions">
                                        <a href="{{ route('ortu.formulir.dokumen.view', ['id' => $pendaftaran->id, 'jenis' => 'kms']) }}"
                                            target="_blank" class="btn-icon" title="Lihat">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('ortu.formulir.dokumen.download', ['id' => $pendaftaran->id, 'jenis' => 'kms']) }}"
                                            class="btn-icon" title="Download">
                                            <i class="fas fa-download"></i>
                                        </a>
                                    </div>
                                </div>
                            @endif
                        @else
                            <div class="text-center text-muted py-3">
                                <i class="fas fa-folder-open fa-3x mb-3"></i>
                                <p>Tidak ada dokumen</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Timeline -->
                <div class="detail-card">
                    <div class="detail-card-header">
                        <i class="fas fa-history"></i>
                        <h5>Riwayat Status</h5>
                    </div>
                    <div class="detail-card-body">
                        <div class="timeline-small">
                            <div class="timeline-item-small completed">
                                <div class="timeline-dot"></div>
                                <div class="timeline-content-small">
                                    <strong>Pendaftaran Dibuat</strong>
                                    <small>{{ $pendaftaran->created_at->format('d M Y, H:i') }}</small>
                                </div>
                            </div>
                            <div
                                class="timeline-item-small {{ in_array($pendaftaran->status, ['diproses', 'diterima']) ? 'completed' : 'pending' }}">
                                <div class="timeline-dot"></div>
                                <div class="timeline-content-small">
                                    <strong>Verifikasi Dokumen</strong>
                                    <small>{{ in_array($pendaftaran->status, ['diproses', 'diterima']) ? 'Sedang diverifikasi' : 'Menunggu' }}</small>
                                </div>
                            </div>
                            <div
                                class="timeline-item-small {{ $pendaftaran->status == 'diterima' ? 'completed' : 'pending' }}">
                                <div class="timeline-dot"></div>
                                <div class="timeline-content-small">
                                    <strong>Keputusan</strong>
                                    <small>{{ $pendaftaran->status == 'diterima' ? 'Diterima' : 'Menunggu' }}</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Form Delete (Hidden) -->
    <form id="deleteForm" method="POST" style="display: none;">
        @csrf
        @method('DELETE')
    </form>

    <script>
        function confirmDelete(id) {
            Swal.fire({
                title: 'Hapus Pendaftaran?',
                text: "Data pendaftaran akan dihapus permanen dan tidak dapat dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#b10d14',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    const form = document.getElementById('deleteForm');
                    form.action = `/ortu/formulir/${id}`;
                    form.submit();
                }
            });
        }

        function downloadSurat(id) {
            Swal.fire({
                title: 'Download Surat Penerimaan',
                text: 'Surat penerimaan akan diunduh dalam format PDF',
                icon: 'info',
                showCancelButton: true,
                confirmButtonText: 'Download',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#b10d14',
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = `/ortu/formulir/${id}/download-surat`;
                }
            });
        }
    </script>

@endsection
