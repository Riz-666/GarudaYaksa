@if($acaraList->isEmpty())
    <div class="empty-state text-center py-5">
        <div class="empty-icon mb-3">
            <i class="fas fa-calendar-times fa-4x text-muted"></i>
        </div>
        <h5 class="text-muted">Tidak ada acara yang ditemukan</h5>
        <p class="text-muted small">Coba ubah filter pencarian atau tambahkan acara baru</p>
    </div>
@else
    <div class="row">
        @foreach($acaraList as $acara)
            <div class="col-md-6 col-lg-4 mb-3">
                <div class="card acara-card h-100 shadow-sm" style="border-left: 5px solid {{ $acara->warna_label }};">
                    <div class="card-body d-flex flex-column">
                        <!-- Header dengan Badge Status -->
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h5 class="card-title mb-0">{{ $acara->judul_acara }}</h5>
                            @php
                                $now = now();
                                $start = $acara->tanggal_mulai;
                                $end = $acara->tanggal_selesai;
                            @endphp
                            @if($now->lt($start))
                                <span class="badge bg-primary">Akan Datang</span>
                            @elseif($now->between($start, $end))
                                <span class="badge bg-success">Sedang Berlangsung</span>
                            @else
                                <span class="badge bg-secondary">Selesai</span>
                            @endif
                        </div>

                        <!-- Tanggal -->
                        <p class="card-text text-muted small mb-2">
                            <i class="fas fa-calendar-alt me-1"></i>
                            {{ $acara->tanggal_mulai->isoFormat('D MMM Y, HH:mm') }}
                            @if($acara->tanggal_mulai->format('Y-m-d') !== $acara->tanggal_selesai->format('Y-m-d'))
                                <br>
                                <span class="ms-3">s/d {{ $acara->tanggal_selesai->isoFormat('D MMM Y, HH:mm') }}</span>
                            @else
                                - {{ $acara->tanggal_selesai->format('H:i') }}
                            @endif
                        </p>

                        <!-- Lokasi -->
                        <p class="card-text mb-2">
                            <i class="fas fa-map-marker-alt me-1 text-danger"></i>
                            @if(filter_var($acara->lokasi, FILTER_VALIDATE_URL))
                                <a href="{{ $acara->lokasi }}" target="_blank" rel="noopener noreferrer" class="text-decoration-none">
                                    <i class="fas fa-external-link-alt me-1"></i>Lihat di Google Maps
                                </a>
                            @else
                                <span>{{ $acara->lokasi }}</span>
                            @endif
                        </p>

                        <!-- Deskripsi -->
                        @if($acara->deskripsi)
                            <p class="card-text text-muted small mb-3" style="flex-grow: 1;">
                                <i class="fas fa-align-left me-1"></i>
                                {{ Str::limit($acara->deskripsi, 100) }}
                            </p>
                        @endif

                        <!-- Action Buttons -->
                        <div class="d-flex justify-content-end gap-2 mt-auto">
                            @if($acara->user_id === Auth::id())
                                <!-- Hanya pemilik yang bisa edit & hapus -->
                                <button class="btn btn-sm btn-outline-warning" onclick="editAcara({{ $acara->id }})" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-sm btn-outline-danger" onclick="deleteAcara({{ $acara->id }}, '{{ addslashes($acara->judul_acara) }}')" title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </button>
                            @else
                                <!-- Tampilkan badge pemilik -->
                                <span class="badge bg-info text-dark ms-2 mt-3" title="Dibuat oleh {{ $acara->user->nama ?? 'User' }}">
                                    <i class="fas fa-user"></i> {{ $acara->user->nama ?? 'User' }}
                                </span>
                            @endif
                            <button class="btn btn-sm btn-outline-primary" onclick="viewDetailAcara({{ $acara->id }})" title="Detail">
                                <i class="fas fa-eye"></i> Detail
                            </button>
                            <button class="btn btn-sm btn-outline-warning" onclick="editAcara({{ $acara->id }})" title="Edit">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-sm btn-outline-danger" onclick="deleteAcara({{ $acara->id }}, '{{ addslashes($acara->judul_acara) }}')" title="Hapus">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-between align-items-center mt-4">
        <div class="text-muted small">
            Menampilkan {{ $acaraList->firstItem() ?? 0 }} - {{ $acaraList->lastItem() ?? 0 }} dari {{ $acaraList->total() }} acara
        </div>
        <div class="paginations">
            {{ $acaraList->links('pagination::bootstrap-5') }}
        </div>
    </div>
@endif

<style>
.acara-card {
    transition: all 0.3s ease;
    border-radius: 10px;
}
.paginations .text-muted{
    display: none;
}
.acara-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 16px rgba(0,0,0,0.1) !important;
}

.empty-state .empty-icon {
    animation: pulse 2s ease-in-out infinite;
}

@keyframes pulse {
    0%, 100% { opacity: 0.4; }
    50% { opacity: 0.8; }
}

.badge {
    font-size: 0.7rem;
    padding: 0.25rem 0.5rem;
}
</style>

<script>
// Fungsi untuk view detail (opsional, jika belum ada)
function viewDetailAcara(id) {
    fetch(`/kepsek/kalender-acara/${id}`)
        .then(response => {
            if (!response.ok) throw new Error('HTTP ' + response.status);
            return response.text();
        })
        .then(html => {
            document.getElementById('detailAcaraContent').innerHTML = html;
            new bootstrap.Modal(document.getElementById('modalDetailAcara')).show();
        })
        .catch(error => {
            console.error('❌ Error loading detail:', error);
            showToast('error', 'Gagal memuat detail acara.');
        });
}
</script>
