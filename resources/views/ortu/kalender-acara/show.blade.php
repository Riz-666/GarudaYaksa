<div class="acara-detail-content">
    <div class="acara-detail-header">
        <h3>{{ $kalender_acara->judul_acara }}</h3>
        <div class="detail-badges">
            <span class="badge-status" style="background-color: {{ $kalender_acara->warna_label }}; color: white;">
                <i class="fas fa-palette"></i> Warna Acara
            </span>
        </div>
    </div>
    <div class="acara-detail-body">
        @if($kalender_acara->deskripsi)
        <div class="detail-item">
            <label><i class="fas fa-align-left"></i> Deskripsi</label>
            <p>{{ $kalender_acara->deskripsi }}</p>
        </div>
        @endif
        <div class="detail-item">
            <label><i class="fas fa-calendar-day"></i> Tanggal</label>
            <p>{{ $kalender_acara->tanggal_mulai_formatted }} - {{ $kalender_acara->tanggal_selesai_formatted }}</p>
        </div>
        <div class="detail-item">
            <label><i class="fas fa-map-marker-alt"></i> Lokasi</label>
            @if(filter_var($kalender_acara->lokasi, FILTER_VALIDATE_URL))
                <p><a href="{{ $kalender_acara->lokasi }}" target="_blank" rel="noopener noreferrer">Lihat di Peta</a></p>
            @else
                <p>{{ $kalender_acara->lokasi }}</p>
            @endif
        </div>
        <div class="detail-item">
            <label><i class="fas fa-user"></i> Dibuat Oleh</label>
            <p>{{ $kalender_acara->user->nama ?? 'Tidak Diketahui' }}</p> <!-- Asumsi relasi user -->
        </div>
        <div class="detail-item">
            <label><i class="fas fa-clock"></i> Dibuat Pada</label>
            <p>{{ $kalender_acara->created_at->format('d F Y H:i') }}</p>
        </div>
        @if($kalender_acara->updated_at != $kalender_acara->created_at)
        <div class="detail-item">
            <label><i class="fas fa-sync-alt"></i> Diubah Pada</label>
            <p>{{ $kalender_acara->updated_at->format('d F Y H:i') }}</p>
        </div>
        @endif
    </div>
</div>

<style>
.acara-detail-content { padding: 1.5rem; }
.acara-detail-header { margin-bottom: 1.5rem; }
.acara-detail-header h3 { margin: 0 0 0.5rem 0; font-size: 1.5rem; }
.detail-badges { display: flex; gap: 0.5rem; flex-wrap: wrap; }
.detail-item { margin-bottom: 1rem; }
.detail-item label { display: block; font-weight: 600; color: #555; margin-bottom: 0.25rem; }
.detail-item p { margin: 0; color: #666; }
</style>
