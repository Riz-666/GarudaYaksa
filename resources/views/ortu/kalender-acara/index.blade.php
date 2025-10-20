<!DOCTYPE html>
@extends('ortu.ortu-layouts.ortu-app')

@section('title', 'Kalender Acara | ' . $siteSetting->nama_sekolah)
@section('page-title', 'Kalender Acara')
@section('css')
    <!-- CSS Kustom -->
    <link rel="stylesheet" href="{{ asset('css/ortu/kalender-acara/kalender-acara.css') }}">
@endsection

@section('ortu-body')
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="page-header">
            <div class="page-header-left">
                <h2><i class="fas fa-calendar-alt"></i> Kalender Acara</h2>
                <p class="text-muted mb-0">pantau acara-acara sekolah</p>
            </div>
            <div class="page-header-right">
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
                    @include('ortu.kalender-acara.partials.acara-list', [
                        'acaraList' => $acaraAkanDatang,
                    ])
                </div>
                <div class="tab-pane fade" id="terbaru" role="tabpanel">
                    @include('ortu.kalender-acara.partials.acara-list', ['acaraList' => $acaraTerbaru])
                </div>
                <div class="tab-pane fade" id="terdahulu" role="tabpanel">
                    @include('ortu.kalender-acara.partials.acara-list', ['acaraList' => $acaraTerdahulu])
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

    <!-- Set route untuk calendar events -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const calendarEl = document.getElementById('calendar');
            if (calendarEl) {
                calendarEl.dataset.eventsUrl = '{{ route('ortu.kalender-acara.events') }}';
            }
        });
    </script>

    <!-- Kalender Acara External JS -->
    <script src="{{ asset('js/ortu/kalender-acara/kalender-acara.js') }}"></script>
@endsection
