{{-- resources/views/kepsek/pendaftaran/detail.blade.php --}}
{{-- This partial is loaded via AJAX into modal --}}

<div class="detail-pendaftaran">
    <div class="detail-header-section">
        <div class="detail-header-info">
            <div class="detail-avatar-large">
                {{ strtoupper(substr($pendaftaran->nama_siswa, 0, 2)) }}
            </div>
            <div class="detail-header-text">
                <h4 class="detail-nama">{{ $pendaftaran->nama_siswa }}</h4>
                <p class="detail-no-reg">{{ $pendaftaran->no_pendaftaran }}</p>
                @if ($pendaftaran->status == 'diajukan')
                    <span class="badge-detail pending"><i class="fas fa-clock"></i> Menunggu Verifikasi</span>
                @elseif($pendaftaran->status == 'diproses')
                    <span class="badge-detail processing"><i class="fas fa-spinner"></i> Sedang Diproses</span>
                @else
                    <span class="badge-detail accepted"><i class="fas fa-check-circle"></i> Diterima</span>
                    <br>
                    <!-- TAMBAHKAN TOMBOL DOWNLOAD INI -->
                    <a href="{{ route('kepsek.pendaftaran.download-pdf', $pendaftaran->id) }}" class="btn-download-pdf"
                        target="_blank">
                        <i class="fas fa-file-pdf"></i> Download Data Siswa (PDF)
                    </a>
                @endif
            </div>
        </div>
    </div>

    <!-- Detail Body -->
    <div class="detail-body-section">

        <!-- Data Siswa -->
        <div class="detail-section">
            <h5 class="section-title"><i class="fas fa-user-graduate"></i> Data Siswa</h5>
            <div class="detail-grid">
                <div class="detail-item">
                    <label><i class="fas fa-id-card"></i> NIK Siswa</label>
                    <span>{{ $pendaftaran->nik_siswa ?? '-' }}</span>
                </div>
                <div class="detail-item">
                    <label><i class="fas fa-birthday-cake"></i> Tempat, Tanggal Lahir</label>
                    <span>{{ $pendaftaran->ttl_siswa ?? '-' }}</span>
                </div>
                <div class="detail-item">
                    <label><i class="fas fa-venus-mars"></i> Jenis Kelamin</label>
                    <span>{{ $pendaftaran->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</span>
                </div>
                <div class="detail-item">
                    <label><i class="fas fa-child"></i> Usia Anak</label>
                    <span>{{ $pendaftaran->usia_anak }} Tahun</span>
                </div>
                <div class="detail-item">
                    <label><i class="fas fa-ruler-vertical"></i> Tinggi Badan</label>
                    <span>{{ $pendaftaran->tinggi_badan ?? '-' }} cm</span>
                </div>
                <div class="detail-item">
                    <label><i class="fas fa-weight"></i> Berat Badan</label>
                    <span>{{ $pendaftaran->berat_badan ?? '-' }} kg</span>
                </div>
                <div class="detail-item">
                    <label><i class="fas fa-tint"></i> Golongan Darah</label>
                    <span>{{ $pendaftaran->golongan_darah ?? '-' }}</span>
                </div>
                <div class="detail-item">
                    <label><i class="fas fa-sort-numeric-up"></i> Anak Ke</label>
                    <span>{{ $pendaftaran->anak_ke ?? '-' }}</span>
                </div>
            </div>
        </div>

        <!-- Informasi Pendaftaran -->
        <div class="detail-section">
            <h5 class="section-title"><i class="fas fa-clipboard-list"></i> Informasi Pendaftaran</h5>
            <div class="detail-grid">
                <div class="detail-item">
                    <label><i class="fas fa-graduation-cap"></i> Program</label>
                    <span>{{ $pendaftaran->program_name }}</span>
                </div>
                <div class="detail-item">
                    <label><i class="fas fa-calendar-alt"></i> Tahun Ajaran</label>
                    <span>{{ $pendaftaran->tahun_ajaran }}/{{ $pendaftaran->tahun_ajaran + 1 }}</span>
                </div>
                <div class="detail-item">
                    <label><i class="fas fa-file-alt"></i> Jenis Pendaftaran</label>
                    <span>{{ ucfirst($pendaftaran->jenis_pendaftaran) }}</span>
                </div>
                <div class="detail-item">
                    <label><i class="fas fa-clock"></i> Tanggal Daftar</label>
                    <span>{{ $pendaftaran->created_at->format('d F Y, H:i') }} WIB</span>
                </div>
            </div>
        </div>

        <!-- Data Orang Tua -->
        <div class="detail-section">
            <h5 class="section-title"><i class="fas fa-users"></i> Data Orang Tua</h5>

            <!-- Data Ayah -->
            <h6 class="subsection-title"><i class="fas fa-male"></i> Data Ayah</h6>
            <div class="detail-grid">
                <div class="detail-item">
                    <label><i class="fas fa-user"></i> Nama Ayah</label>
                    <span>{{ $pendaftaran->nama_ayah ?? '-' }}</span>
                </div>
                <div class="detail-item">
                    <label><i class="fas fa-birthday-cake"></i> TTL Ayah</label>
                    <span>{{ $pendaftaran->ttl_ayah->format('d F Y') ?? '-' }}</span>
                </div>
                <div class="detail-item">
                    <label><i class="fas fa-graduation-cap"></i> Pendidikan Ayah</label>
                    <span>{{ $pendaftaran->pendidikan_ayah ?? '-' }}</span>
                </div>
                <div class="detail-item">
                    <label><i class="fas fa-briefcase"></i> Pekerjaan Ayah</label>
                    <span>{{ $pendaftaran->pekerjaan_ayah ?? '-' }}</span>
                </div>
                <div class="detail-item">
                    <label><i class="fas fa-money-bill-wave"></i> Penghasilan Ayah</label>
                    <span>Rp {{ number_format($pendaftaran->penghasilan_ayah ?? 0, 0, ',', '.') }}</span>
                </div>
            </div>

            <!-- Data Ibu -->
            <h6 class="subsection-title"><i class="fas fa-female"></i> Data Ibu</h6>
            <div class="detail-grid">
                <div class="detail-item">
                    <label><i class="fas fa-user"></i> Nama Ibu</label>
                    <span>{{ $pendaftaran->nama_ibu ?? '-' }}</span>
                </div>
                <div class="detail-item">
                    <label><i class="fas fa-birthday-cake"></i> TTL Ibu</label>
                    <span>{{ $pendaftaran->ttl_ibu->format('d F Y') ?? '-' }}</span>
                </div>
                <div class="detail-item">
                    <label><i class="fas fa-graduation-cap"></i> Pendidikan Ibu</label>
                    <span>{{ $pendaftaran->pendidikan_ibu ?? '-' }}</span>
                </div>
                <div class="detail-item">
                    <label><i class="fas fa-briefcase"></i> Pekerjaan Ibu</label>
                    <span>{{ $pendaftaran->pekerjaan_ibu ?? '-' }}</span>
                </div>
                <div class="detail-item">
                    <label><i class="fas fa-money-bill-wave"></i> Penghasilan Ibu</label>
                    <span>Rp {{ number_format($pendaftaran->penghasilan_ibu ?? 0, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        <!-- Kontak & Alamat -->
        <div class="detail-section">
            <h5 class="section-title"><i class="fas fa-address-book"></i> Kontak & Alamat</h5>
            <div class="detail-grid">
                <div class="detail-item">
                    <label><i class="fas fa-phone"></i> No. HP Orang Tua</label>
                    <span>{{ $pendaftaran->hp_ortu ?? '-' }}</span>
                </div>
                <div class="detail-item">
                    <label><i class="fas fa-phone-square"></i> No. HP Darurat</label>
                    <span>{{ $pendaftaran->no_hp_darurat ?? '-' }}</span>
                </div>
                <div class="detail-item full-width">
                    <label><i class="fas fa-map-marker-alt"></i> Alamat</label>
                    <span>{{ $pendaftaran->alamat ?? '-' }}</span>
                </div>
            </div>
        </div>

        <!-- Catatan Khusus -->
        @if ($pendaftaran->catatan_khusus)
            <div class="detail-section">
                <h5 class="section-title"><i class="fas fa-sticky-note"></i> Catatan Khusus</h5>
                <div class="catatan-box">
                    {{ $pendaftaran->catatan_khusus }}
                </div>
            </div>
        @endif

        <!-- Dokumen (if exists) -->
        @if ($pendaftaran->dokumen)
            <div class="detail-section">
                <h5 class="section-title"><i class="fas fa-file-upload"></i> Dokumen Pendaftaran</h5>
                <div class="dokumen-list">
                    <!-- Akta Kelahiran -->
                    @if ($pendaftaran->dokumen->akta_kelahiran)
                        <a href="{{ route('kepsek.pendaftaran.dokumen', ['id' => $pendaftaran->id, 'jenis' => 'akta']) }}"
                            target="_blank" class="dokumen-item">
                            <i class="fas fa-file-pdf"></i> Akta Kelahiran
                        </a>
                    @endif

                    <!-- Kartu Keluarga -->
                    @if ($pendaftaran->dokumen->kartu_keluarga)
                        <a href="{{ route('kepsek.pendaftaran.dokumen', ['id' => $pendaftaran->id, 'jenis' => 'kk']) }}"
                            target="_blank" class="dokumen-item">
                            <i class="fas fa-file-pdf"></i> Kartu Keluarga
                        </a>
                    @endif

                    <!-- Pas Foto -->
                    @if ($pendaftaran->dokumen->foto_siswa)
                        <a href="{{ route('kepsek.pendaftaran.dokumen', ['id' => $pendaftaran->id, 'jenis' => 'pas_foto']) }}"
                            target="_blank" class="dokumen-item">
                            <i class="fas fa-image"></i> Pas Foto Siswa
                        </a>
                    @endif

                    <!-- KTP Orang Tua -->
                    @if ($pendaftaran->dokumen->foto_ktp)
                        <a href="{{ route('kepsek.pendaftaran.dokumen', ['id' => $pendaftaran->id, 'jenis' => 'ktp']) }}"
                            target="_blank" class="dokumen-item">
                            <i class="fas fa-id-card"></i> KTP Orang Tua
                        </a>
                    @endif

                    <!-- KMS -->
                    @if ($pendaftaran->dokumen->kms)
                        <a href="{{ route('kepsek.pendaftaran.dokumen', ['id' => $pendaftaran->id, 'jenis' => 'kms']) }}"
                            target="_blank" class="dokumen-item">
                            <i class="fas fa-file-medical"></i> KMS
                        </a>
                    @endif
                </div>
            </div>
        @endif

    </div>
</div>

<style>
    /* Detail Modal Styling */
    .detail-pendaftaran {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .detail-header-section {
        background: linear-gradient(135deg, #f8f9fa, #e9ecef);
        padding: 2rem;
        border-radius: 15px;
        margin-bottom: 2rem;
        text-align: center;
    }

    .detail-avatar-large {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        background: linear-gradient(135deg, #b10d14, #f7931b);
        color: white;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 2.5rem;
        font-weight: bold;
        margin-bottom: 1rem;
        box-shadow: 0 8px 20px rgba(177, 13, 20, 0.2);
    }

    .detail-nama {
        font-size: 1.75rem;
        font-weight: 700;
        color: #3d3d3d;
        margin-bottom: 0.5rem;
    }

    .detail-no-reg {
        font-size: 1rem;
        color: #666;
        margin-bottom: 1rem;
    }

    .badge-detail {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.6rem 1.2rem;
        border-radius: 25px;
        font-size: 0.9rem;
        font-weight: 600;
    }

    .badge-detail.pending {
        background: #fff3cd;
        color: #856404;
    }

    .badge-detail.processing {
        background: #d1ecf1;
        color: #0c5460;
    }

    .badge-detail.accepted {
        background: #d4edda;
        color: #155724;
    }

    .detail-section {
        margin-bottom: 2rem;
    }

    .section-title {
        font-size: 1.2rem;
        font-weight: 700;
        color: #b10d14;
        margin-bottom: 1.25rem;
        padding-bottom: 0.75rem;
        border-bottom: 3px solid #f0f0f0;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .subsection-title {
        font-size: 1rem;
        font-weight: 600;
        color: #666;
        margin: 1.5rem 0 1rem 0;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .detail-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1.25rem;
    }

    .detail-item {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }

    .detail-item.full-width {
        grid-column: 1 / -1;
    }

    .detail-item label {
        font-weight: 600;
        color: #666;
        font-size: 0.9rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .detail-item label i {
        color: #b10d14;
        width: 20px;
    }

    .detail-item span {
        color: #3d3d3d;
        font-size: 0.95rem;
        padding: 0.75rem;
        background: #f8f9fa;
        border-radius: 8px;
    }

    .catatan-box {
        padding: 1.25rem;
        background: #fff3cd;
        border-left: 4px solid #ffc107;
        border-radius: 8px;
        color: #856404;
        line-height: 1.6;
    }

    .dokumen-list {
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
    }

    .dokumen-item {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 1rem;
        background: #f8f9fa;
        border-radius: 10px;
        text-decoration: none;
        color: #0f74bc;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .dokumen-item:hover {
        background: #e7f1ff;
        transform: translateX(5px);
    }

    .dokumen-item i {
        font-size: 1.5rem;
    }

    @media (max-width: 768px) {
        .detail-grid {
            grid-template-columns: 1fr;
        }

        .detail-nama {
            font-size: 1.5rem;
        }
    }

    .btn-download-pdf {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.6rem 1.2rem;
        background: linear-gradient(135deg, #b10d14, #d62027);
        color: white;
        border-radius: 25px;
        text-decoration: none;
        font-size: 0.9rem;
        font-weight: 600;
        margin-top: 10px;
        transition: all 0.3s ease;
        box-shadow: 0 4px 10px rgba(177, 13, 20, 0.2);
    }

    .btn-download-pdf:hover {
        background: linear-gradient(135deg, #8b0a10, #b10d14);
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(177, 13, 20, 0.3);
        color: white;
    }

    .btn-download-pdf i {
        font-size: 1.1rem;
    }
</style>
