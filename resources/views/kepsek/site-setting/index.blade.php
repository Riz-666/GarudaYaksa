<!DOCTYPE html>
@extends('kepsek.kepsek-layouts.kepsek-app')

@section('title', 'Pengaturan Website | '.$siteSetting->nama_sekolah)

@section('css')
    <link rel="stylesheet" href="{{ asset('css/kepsek/site-setting/site-setting.css') }}">
@endsection

@section('kepsek-body')
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="page-header">
            <div class="page-header-left">
                <h2><i class="fas fa-cog"></i> Pengaturan Website</h2>
                <p class="text-muted mb-0">Kelola informasi dan konfigurasi website sekolah</p>
            </div>
            <div class="page-header-right">
                <button type="submit" class="btn-save" form="formSiteSetting">
                    <i class="fas fa-save"></i> Simpan Perubahan
                </button>
            </div>
        </div>

        <!-- Setting Form -->
        <form id="formSiteSetting" action="{{ route('kepsek.site-setting.update') }}" method="POST"
            enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row g-4">
                <!-- Informasi Umum -->
                <div class="col-lg-8">
                    <div class="card setting-card">
                        <div class="card-header">
                            <h5><i class="fas fa-school"></i> Informasi Sekolah</h5>
                            <p>Data umum tentang sekolah</p>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label">
                                        <i class="fas fa-building"></i> Nama Sekolah <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" class="form-control modern-input" name="nama_sekolah"
                                        value="{{ $setting->nama_sekolah ?? old('nama_sekolah') }}"
                                        placeholder="Contoh: {{ $siteSetting->nama_sekolah }}" required>
                                </div>

                                <div class="col-12">
                                    <label class="form-label">
                                        <i class="fas fa-map-marker-alt"></i> Alamat Lengkap
                                    </label>
                                    <textarea class="form-control modern-input" name="alamat" rows="3"
                                        placeholder="Masukkan alamat lengkap sekolah...">{{ $setting->alamat ?? old('alamat') }}</textarea>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">
                                        <i class="fas fa-envelope"></i> Email
                                    </label>
                                    <input type="email" class="form-control modern-input" name="email"
                                        value="{{ $setting->email ?? old('email') }}" placeholder="email@sekolah.com">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">
                                        <i class="fas fa-phone"></i> Telepon
                                    </label>
                                    <input type="text" class="form-control modern-input" name="telp"
                                        value="{{ $setting->telp ?? old('telp') }}" placeholder="021-1234567">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">
                                        <i class="fab fa-whatsapp"></i> WhatsApp
                                    </label>
                                    <input type="text" class="form-control modern-input" name="whatsapp"
                                        value="{{ $setting->whatsapp ?? old('whatsapp') }}" placeholder="628123456789">
                                    <small class="form-text text-muted">Format: 628xxx (tanpa tanda +)</small>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">
                                        <i class="fas fa-clock"></i> Jam Operasional
                                    </label>
                                    <input type="text" class="form-control modern-input" name="jam_operasional"
                                        value="{{ $setting->jam_operasional ?? old('jam_operasional') }}"
                                        placeholder="Senin - Jumat: 07:00 - 16:00">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Media Sosial -->
                    <div class="card setting-card mt-4">
                        <div class="card-header">
                            <h5><i class="fas fa-share-alt"></i> Media Sosial</h5>
                            <p>Link akun media sosial sekolah</p>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">
                                        <i class="fab fa-instagram"></i> Instagram
                                    </label>
                                    <input type="url" class="form-control modern-input" name="instagram"
                                        value="{{ $setting->instagram ?? old('instagram') }}"
                                        placeholder="https://instagram.com/username">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">
                                        <i class="fab fa-youtube"></i> YouTube
                                    </label>
                                    <input type="url" class="form-control modern-input" name="youtube"
                                        value="{{ $setting->youtube ?? old('youtube') }}"
                                        placeholder="https://youtube.com/@channel">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">
                                        <i class="fab fa-tiktok"></i> TikTok
                                    </label>
                                    <input type="url" class="form-control modern-input" name="tiktok"
                                        value="{{ $setting->tiktok ?? old('youtube') }}"
                                        placeholder="https://tiktok.com/@channel">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- SEO Settings -->
                    <div class="card setting-card mt-4">
                        <div class="card-header">
                            <h5><i class="fas fa-search"></i> Pengaturan SEO</h5>
                            <p>Optimasi mesin pencari untuk website</p>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label">
                                        <i class="fas fa-align-left"></i> Deskripsi Sekolah
                                    </label>
                                    <textarea class="form-control modern-input" name="meta_description" rows="3"
                                        placeholder="Deskripsi singkat website untuk mesin pencari (max 160 karakter)">{{ $setting->meta_description ?? old('meta_description') }}</textarea>
                                    <small class="form-text text-muted">Optimal: 150-160 karakter</small>
                                </div>

                                <div class="col-12">
                                    <label class="form-label">
                                        <i class="fas fa-tags"></i> Keyword Pencarian Google
                                    </label>
                                    <input type="text" class="form-control modern-input" name="meta_keywords"
                                        value="{{ $setting->meta_keywords ?? old('meta_keywords') }}"
                                        placeholder="TK, Playgroup, Pendidikan Anak, Jakarta">
                                    <small class="form-text text-muted">Pisahkan dengan koma (,)</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Google Maps -->
                    <div class="card setting-card mt-4">
                        <div class="card-header">
                            <h5><i class="fas fa-map"></i> Lokasi Sekolah (Google Maps)</h5>
                            <p>Tempelkan link Google Maps untuk menentukan lokasi.</p>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label">
                                        <i class="fas fa-link"></i> Link Google Maps
                                    </label>
                                    <input type="url" class="form-control modern-input" name="peta_embed"
                                        value="{{ old('peta_embed', $setting->peta_embed ?? '') }}"
                                        placeholder="https://www.google.com/maps/place/...">
                                    <small class="form-text text-muted">
                                        Contoh: https://www.google.com/maps/place/Nama+Sekolah/@-6.5887248,106.7942897,14z/...
                                    </small>
                                </div>
                                @if ($setting && $setting->latitude && $setting->longitude)
                                    <div class="col-12">
                                        <label class="form-label"><i class="fas fa-map-marker-alt"></i> Koordinat
                                            Terdeteksi</label>
                                        <div class="alert alert-info">
                                            <strong>Latitude:</strong> {{ $setting->latitude }} <br>
                                            <strong>Longitude:</strong> {{ $setting->longitude }}
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Logo & Favicon -->
                <div class="col-lg-4">
                    <div class="card setting-card sticky-card">
                        <div class="card-header">
                            <h5><i class="fas fa-image"></i> Logo & Favicon</h5>
                            <p>Identitas visual website</p>
                        </div>
                        <div class="card-body">
                            <!-- Logo -->
                            <div class="upload-section">
                                <label class="form-label">
                                    <i class="fas fa-file-image"></i> Logo Sekolah
                                </label>
                                <div class="upload-area" id="logoUploadArea">
                                    @if ($setting && $setting->logo)
                                        <img src="{{ asset('storage/' . $setting->logo) }}" alt="Logo"
                                            class="preview-image" id="logoPreview">
                                        <div class="upload-overlay">
                                            <i class="fas fa-camera"></i>
                                            <p>Ubah Logo</p>
                                        </div>
                                    @else
                                        <div class="upload-placeholder">
                                            <i class="fas fa-cloud-upload-alt"></i>
                                            <p>Upload Logo</p>
                                            <small>PNG, JPG (Max: 2MB)</small>
                                        </div>
                                    @endif
                                    <input type="file" name="logo" id="logoInput" accept="image/*"
                                        class="d-none">
                                </div>
                                <small class="form-text text-muted">Rekomendasi: 500x500px, format PNG dengan background
                                    transparan</small>
                            </div>

                            <!-- Favicon -->
                            <div class="upload-section mt-4">
                                <label class="form-label">
                                    <i class="fas fa-star"></i> Favicon
                                </label>
                                <div class="upload-area favicon-area" id="faviconUploadArea">
                                    @if ($setting && $setting->favicon)
                                        <img src="{{ asset('storage/' . $setting->favicon) }}" alt="Favicon"
                                            class="preview-image" id="faviconPreview">
                                        <div class="upload-overlay">
                                            <i class="fas fa-camera"></i>
                                            <p>Ubah Favicon</p>
                                        </div>
                                    @else
                                        <div class="upload-placeholder">
                                            <i class="fas fa-cloud-upload-alt"></i>
                                            <p>Upload Favicon</p>
                                            <small>ICO, PNG (Max: 1MB)</small>
                                        </div>
                                    @endif
                                    <input type="file" name="favicon" id="faviconInput"
                                        accept="image/x-icon,image/png" class="d-none">
                                </div>
                                <small class="form-text text-muted">Rekomendasi: 32x32px atau 16x16px, format ICO atau
                                    PNG</small>
                            </div>

                            <!-- Info Box -->
                            <div class="info-box mt-4">
                                <i class="fas fa-info-circle"></i>
                                <div>
                                    <strong>Tips:</strong>
                                    <p>Logo akan ditampilkan di header website. Gunakan gambar dengan kualitas tinggi untuk
                                        hasil terbaik.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Submit Button (Mobile) -->
            <div class="mobile-submit-btn">
                <button type="submit" class="btn-save-mobile">
                    <i class="fas fa-save"></i> Simpan Semua Perubahan
                </button>
            </div>
        </form>
        <!-- Sisipkan data PHP ke variabel JS global -->
        <script>
            // Simpan data koordinat dari PHP ke variabel global untuk digunakan oleh script eksternal
            window.mapCoordinates = {
                latitude: {{ $setting->latitude ?? 'null' }},
                longitude: {{ $setting->longitude ?? 'null' }}
            };
            console.log('Map coordinates set in window.mapCoordinates:', window.mapCoordinates); // Debug
        </script>
    </div> <!-- Penutup div container-fluid -->
@endsection
@section('scripts')
    <!-- Sertakan file JavaScript eksternal kamu -->
    <script src="{{ asset('js/kepsek/site-setting/site-setting.js') }}"></script> <!-- Sesuaikan path file -->
    <!-- Pastikan SweetAlert2 dan Bootstrap JS sudah disertakan di layout -->
@endsection
