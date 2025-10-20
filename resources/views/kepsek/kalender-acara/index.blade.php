<!DOCTYPE html>
@extends('kepsek.kepsek-layouts.kepsek-app')

@section('title', 'Kalender Acara | ' . $siteSetting->nama_sekolah)
@section('page-title', 'Kelola Kalender Acara')
@section('css')
    <!-- CSS Kustom -->
    <link rel="stylesheet" href="{{ asset('css/kepsek/kalender-acara/kalender-acara.css') }}">
@endsection

@section('kepsek-body')
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="page-header">
            <div class="page-header-left">
                <h2><i class="fas fa-calendar-alt"></i> Kalender Acara</h2>
                <p class="text-muted mb-0">Kelola dan pantau acara-acara sekolah</p>
            </div>
            <div class="page-header-right">
                <button class="btn-add" data-bs-toggle="modal" data-bs-target="#modalTambahAcara">
                    <i class="fas fa-plus-circle"></i> Tambah Acara
                </button>
            </div>
        </div>

        <!-- Kalender FullCalendar -->
        <div class="calendar-wrapper">
            <div class="card calendar-card">
                <div class="card-body">
                    <div class="calendar-legend mb-3">
                        <span class="legend-item"><span class="legend-dot today"></span> Hari Ini</span>
                        <span class="legend-item"><span class="legend-dot holiday"></span> Libur Nasional</span>
                        <span class="legend-item"><span class="legend-dot weekend"></span> Weekend</span>
                        <span class="legend-item"><span class="legend-dot event"></span> Ada Acara</span>
                    </div>
                    <div id='calendar'></div>
                </div>
            </div>
        </div>
        <!-- Search & Filter Section -->
        <div class="card mb-4">
            <div class="card-body">
                <!-- Ganti form id="formSearchAcara" jadi ini: -->
                <form id="formSearchAcara" method="GET" action="{{ route('kepsek.kalender-acara.index') }}"
                    class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label"><i class="fas fa-search"></i> Cari Acara</label>
                        <input type="text" class="form-control" name="search" id="searchInput"
                            value="{{ request('search') }}" placeholder="Cari judul, deskripsi, atau lokasi...">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label"><i class="fas fa-calendar"></i> Dari Tanggal</label>
                        <input type="date" class="form-control" name="start_date" id="startDate"
                            value="{{ request('start_date') }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label"><i class="fas fa-calendar"></i> Sampai Tanggal</label>
                        <input type="date" class="form-control" name="end_date" id="endDate"
                            value="{{ request('end_date') }}">
                    </div>
                    <div class="col-md-2 d-flex align-items-end gap-2">
                        <button type="submit" class="btn btn-primary flex-fill">
                            <i class="fas fa-search"></i> Cari
                        </button>
                        <a href="{{ route('kepsek.kalender-acara.index') }}" class="btn btn-secondary">
                            <i class="fas fa-redo"></i>
                        </a>
                    </div>
                </form>
            </div>
        </div>
        <!-- Filter Acara -->
        <div class="mt-4">
            <div class="section-header">
                <h4><i class="fas fa-list"></i> Daftar Acara</h4>
                <div class="filter-info">
                    <i class="fas fa-info-circle"></i> Filter berdasarkan waktu
                </div>
            </div>
            <ul class="nav nav-tabs custom-tabs mb-3" id="acaraTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="akan-datang-tab" data-bs-toggle="tab" data-bs-target="#akan-datang"
                        type="button" role="tab">
                        <i class="fas fa-calendar-plus"></i> Akan Datang
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="terbaru-tab" data-bs-toggle="tab" data-bs-target="#terbaru" type="button"
                        role="tab">
                        <i class="fas fa-clock"></i> Terbaru
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="terdahulu-tab" data-bs-toggle="tab" data-bs-target="#terdahulu"
                        type="button" role="tab">
                        <i class="fas fa-history"></i> Terlampau
                    </button>
                </li>
            </ul>
            <div class="tab-content" id="acaraTabContent">
                <div class="tab-pane fade show active" id="akan-datang" role="tabpanel">
                    @include('kepsek.kalender-acara.partials.acara-list', [
                        'acaraList' => $acaraAkanDatang,
                    ])
                </div>
                <div class="tab-pane fade" id="terbaru" role="tabpanel">
                    @include('kepsek.kalender-acara.partials.acara-list', ['acaraList' => $acaraTerbaru])
                </div>
                <div class="tab-pane fade" id="terdahulu" role="tabpanel">
                    @include('kepsek.kalender-acara.partials.acara-list', ['acaraList' => $acaraTerdahulu])
                </div>
            </div>
        </div>

    </div>

    <!-- Modal Tambah Acara -->
    <div class="modal fade" id="modalTambahAcara" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content modern-modal">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-plus-circle"></i> Tambah Acara Baru</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form id="formTambahAcara">
                    @csrf
                    <div class="modal-body">
                        <div class="alert-info-gallery">
                            <i class="fas fa-info-circle"></i>
                            <p>Buat acara baru untuk ditampilkan di kalender sekolah.</p>
                        </div>
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label"><i class="fas fa-heading"></i> Judul Acara <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control modern-input" name="judul_acara"
                                    placeholder="Contoh: Upacara Bendera" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label"><i class="fas fa-align-left"></i> Deskripsi</label>
                                <textarea class="form-control modern-input" name="deskripsi" rows="3"
                                    placeholder="Deskripsikan acara secara singkat..."></textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label"><i class="fas fa-map-marker-alt"></i> Lokasi <span
                                        class="text-danger">*</span></label>
                                <select class="form-select modern-input" name="jenis_lokasi" id="jenisLokasiTambah"
                                    onchange="toggleLokasiField('tambah')">
                                    <option value="manual">Ketik Lokasi Manual</option>
                                    <option value="link">Masukkan Link Google Maps</option>
                                </select>
                                <input type="text" class="form-control modern-input mt-2" name="lokasi"
                                    id="lokasiTambahManual" placeholder="Contoh: Jl. Merdeka No. 10, Jakarta">
                                <input type="url" class="form-control modern-input mt-2 d-none" id="lokasiTambahLink"
                                    placeholder="Contoh: https://maps.google.com/..." disabled>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label"><i class="fas fa-palette"></i> Warna Label <span
                                        class="text-danger">*</span></label>
                                <div class="color-picker-wrapper">
                                    <input type="color" class="form-control form-control-color modern-color-input"
                                        name="warna_label" value="#3788d8" required>
                                    <span class="color-label">Pilih warna untuk acara</span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label"><i class="fas fa-calendar-day"></i> Tanggal Mulai <span
                                        class="text-danger">*</span></label>
                                <input type="datetime-local" class="form-control modern-input" name="tanggal_mulai"
                                    required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label"><i class="fas fa-calendar-day"></i> Tanggal Selesai <span
                                        class="text-danger">*</span></label>
                                <input type="datetime-local" class="form-control modern-input" name="tanggal_selesai"
                                    required>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary modern-btn" data-bs-dismiss="modal">
                            <i class="fas fa-times"></i> Batal
                        </button>
                        <button type="submit" class="btn btn-primary modern-btn">
                            <i class="fas fa-save"></i> Simpan Acara
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Edit Acara -->
    <div class="modal fade" id="modalEditAcara" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content modern-modal">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-edit"></i> Edit Acara</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="editAcaraContent">
                    <!-- Isi akan dimuat secara dinamis -->
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Detail Acara -->
    <div class="modal fade" id="modalDetailAcara" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content modern-modal">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-info-circle"></i> Detail Acara</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="detailAcaraContent">
                    <!-- Isi akan dimuat secara dinamis -->
                </div>
            </div>
        </div>
    </div>
    <!-- Toast Container -->
    <div aria-live="polite" aria-atomic="true" class="position-relative">
        <div id="toastContainer" class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 1100;">
            <!-- Toast akan dimasukkan di sini secara dinamis -->
        </div>
    </div>
@endsection
@section('scripts')
    <!-- FullCalendar JS -->
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.js'></script>
    <script src='https://cdn.jsdelivr.net/npm/@fullcalendar/core@6.1.15/locales-all.global.min.js'></script>

    <!-- Inline script untuk URL (opsional jika kamu gunakan data-* attributes) -->
    <script>
        // URL endpoints
        window.EVENTS_URL = '{{ route('kepsek.kalender-acara.events') }}';
        window.BASE_URL = '/kepsek/kalender-acara';
    </script>

    <!-- Sertakan file JavaScript eksternal kamu -->
    <script src="{{ asset('js/kepsek/kalender-acara/kalender-acara.js') }}"></script> <!-- Sesuaikan path file -->
    <!-- Pastikan SweetAlert2 dan Bootstrap JS sudah disertakan di layout -->
@endsection
