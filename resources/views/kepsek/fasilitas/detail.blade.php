<!-- File: resources/views/kepsek/fasilitas/detail.blade.php -->
<div class="fasilitas-detail-content">
    <div class="fasilitas-detail-header">
        <div class="fasilitas-detail-media">
            @if($fasilitas->foto)
                <img src="{{ $fasilitas->foto_url }}" alt="{{ $fasilitas->nama_fasilitas }}" class="detail-media-preview">
            @else
                <div class="no-image-placeholder-large">Gambar Tidak Tersedia</div>
            @endif
        </div>
        <div class="fasilitas-detail-info">
            <h3>{{ $fasilitas->nama_fasilitas }}</h3>
        </div>
    </div>
    <div class="fasilitas-detail-body">
        @if($fasilitas->deskripsi)
        <div class="detail-item">
            <label><i class="fas fa-align-left"></i> Deskripsi</label>
            <p>{{ $fasilitas->deskripsi }}</p>
        </div>
        @endif
        <div class="detail-item">
            <label><i class="fas fa-calendar-plus"></i> Ditambahkan</label>
            <p>{{ $fasilitas->created_at?->format('d F Y H:i') }} WIB</p>
        </div>
        @if($fasilitas->updated_at != $fasilitas->created_at)
        <div class="detail-item">
            <label><i class="fas fa-sync-alt"></i> Terakhir Diubah</label>
            <p>{{ $fasilitas->updated_at?->format('d M Y H:i') }} WIB</p>
        </div>
        @endif
    </div>
</div>
<style>
.fasilitas-detail-content {
    padding: 1.5rem;
}
.fasilitas-detail-header {
    margin-bottom: 2rem;
}
.fasilitas-detail-media {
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
.no-image-placeholder-large {
    display: flex;
    align-items: center;
    justify-content: center;
    height: 300px; /* Atur tinggi sesuai kebutuhan */
    background-color: #e9ecef;
    color: #6c757d;
    font-size: 1.2rem;
    border-radius: 10px;
}
.fasilitas-detail-info h3 {
    font-size: 1.5rem;
    font-weight: bold;
    color: var(--dark-gray);
    margin: 1rem 0;
}
.fasilitas-detail-body {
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
