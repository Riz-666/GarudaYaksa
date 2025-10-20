<div class="gallery-detail-content">
    <div class="gallery-detail-header">
        <div class="gallery-detail-media">
            @if($gallery->tipe == 'foto')
                <img src="{{ asset('storage/' . $gallery->file_path) }}" alt="{{ $gallery->judul }}" class="detail-media-preview">
            @else
                <video controls class="detail-media-preview">
                    <source src="{{ asset('storage/' . $gallery->file_path) }}" type="video/mp4">
                    Browser Anda tidak mendukung video.
                </video>
            @endif
        </div>

        <div class="gallery-detail-info">
            <h3>{{ $gallery->judul }}</h3>
            <div class="detail-badges">
                <span class="badge-tipe {{ $gallery->tipe }}">
                    <i class="fas fa-{{ $gallery->tipe == 'foto' ? 'camera' : 'video' }}"></i>
                    {{ ucfirst($gallery->tipe) }}
                </span>
                <span class="badge-kategori {{ $gallery->kategori }}">
                    <i class="fas fa-tag"></i>
                    {{ ucfirst($gallery->kategori) }}
                </span>
                <span class="badge-status {{ $gallery->status }}">
                    @if($gallery->status == 'menunggu')
                        <i class="fas fa-clock"></i>
                    @elseif($gallery->status == 'disetujui')
                        <i class="fas fa-check-circle"></i>
                    @elseif($gallery->status == 'revisi')
                        <i class="fas fa-exclamation-circle"></i>
                    @else
                        <i class="fas fa-times-circle"></i>
                    @endif
                    {{ ucfirst($gallery->status) }}
                </span>
            </div>
        </div>
    </div>

    <div class="gallery-detail-body">
        @if($gallery->deskripsi)
        <div class="detail-item">
            <label><i class="fas fa-align-left"></i> Deskripsi</label>
            <p>{{ $gallery->deskripsi }}</p>
        </div>
        @endif

        <div class="detail-item">
            <label><i class="fas fa-calendar-plus"></i> Ditambahkan</label>
            <p>{{ $gallery->created_at->format('d F Y H:i') }} WIB</p>
        </div>

        @if($gallery->updated_at != $gallery->created_at)
        <div class="detail-item">
            <label><i class="fas fa-sync-alt"></i> Terakhir Diubah</label>
            <p>{{ $gallery->updated_at->format('d M Y H:i') }}</p>
        </div>
        @endif

        <div class="detail-item">
            <label><i class="fas fa-file"></i> File Path</label>
            <p class="text-muted small">{{ $gallery->file_path }}</p>
        </div>
    </div>
</div>

<style>
.gallery-detail-content {
    padding: 1.5rem;
}

.gallery-detail-header {
    margin-bottom: 2rem;
}

.gallery-detail-media {
    margin-bottom: 1.5rem;
    text-align: center;
    background: #f8f9fa;
    border-radius: 15px;
    padding: 1rem;
}

.detail-media-preview {
    max-width: 100%;
    max-height: 400px;
    border-radius: 10px;
    object-fit: contain;
}

.gallery-detail-info h3 {
    font-size: 1.5rem;
    font-weight: bold;
    color: var(--dark-gray);
    margin: 1rem 0;
}

.detail-badges {
    display: flex;
    gap: 0.75rem;
    flex-wrap: wrap;
}

.gallery-detail-body {
    padding-top: 1rem;
}

.detail-item {
    margin-bottom: 1.25rem;
}

.detail-item label {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-weight: 600;
    color: #555;
    margin-bottom: 0.5rem;
}

.detail-item p {
    margin: 0;
    color: #666;
    line-height: 1.6;
}
</style>
