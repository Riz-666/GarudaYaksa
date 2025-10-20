<div class="testimoni-detail">
    <div class="testimoni-detail-header mb-4">
        <div class="d-flex align-items-center">
            <div class="testimoni-detail-avatar me-3">
                <i class="fas fa-user-circle fa-3x"></i>
            </div>
            <div>
                <h5 class="mb-1">{{ $testimoni->pendaftaran->nama_ayah ?? $testimoni->pendaftaran->nama_ibu ?? 'Tidak Diketahui' }}</h5>
                <p class="text-muted mb-0">Orang Tua dari <strong>{{ $testimoni->pendaftaran->nama_siswa ?? '-' }}</strong></p>
                <small class="text-muted">
                    <i class="fas fa-calendar"></i> {{ $testimoni->created_at->format('d M Y, H:i') }}
                </small>
            </div>
        </div>
    </div>

    <div class="testimoni-detail-content">
        <div class="quote-container">
            <i class="fas fa-quote-left quote-icon-start"></i>
            <p class="testimoni-detail-text">{{ $testimoni->isi }}</p>
            <i class="fas fa-quote-right quote-icon-end"></i>
        </div>
    </div>

    <div class="testimoni-detail-footer mt-4">
        <div class="row">
            <div class="col-md-6">
                <h6>Status:</h6>
                @if($testimoni->approved_at)
                    <span class="badge bg-success">
                        <i class="fas fa-check-circle"></i> Disetujui
                    </span>
                    <div class="mt-2">
                        <small>
                            Disetujui oleh {{ $testimoni->approvedBy->name ?? 'Admin' }}
                            pada {{ $testimoni->approved_at->format('d M Y, H:i') }}
                        </small>
                    </div>
                @else
                    <span class="badge bg-warning text-dark">
                        <i class="fas fa-clock"></i> Menunggu
                    </span>
                @endif
            </div>
            <div class="col-md-6">
                <h6>Fitur:</h6>
                @if($testimoni->is_featured)
                    <span class="badge bg-purple">
                        <i class="fas fa-star"></i> Unggulan
                    </span>
                @else
                    <span class="badge bg-secondary">
                        <i class="fas fa-star"></i> Biasa
                    </span>
                @endif
            </div>
        </div>
    </div>
</div>

<style>
.testimoni-detail {
    padding: 1.5rem;
}

.testimoni-detail-avatar {
    width: 70px;
    height: 70px;
    background: linear-gradient(135deg, #b10d14, #f7931b);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
}

.quote-container {
    position: relative;
    padding: 1.5rem;
    background: linear-gradient(135deg, rgba(177, 13, 20, 0.05), rgba(247, 147, 27, 0.05));
    border-radius: 15px;
    border-left: 4px solid #b10d14;
}

.quote-icon-start {
    position: absolute;
    top: 1rem;
    left: 1rem;
    font-size: 2rem;
    color: rgba(177, 13, 20, 0.1);
}

.quote-icon-end {
    position: absolute;
    bottom: 1rem;
    right: 1rem;
    font-size: 2rem;
    color: rgba(177, 13, 20, 0.1);
}

.testimoni-detail-text {
    font-style: italic;
    font-size: 1.1rem;
    line-height: 1.6;
    color: #3d3d3d;
    margin: 0;
    padding: 0 2.5rem;
}

.badge-purple {
    background: linear-gradient(135deg, #8d288e, #6f42c1);
}
</style>
