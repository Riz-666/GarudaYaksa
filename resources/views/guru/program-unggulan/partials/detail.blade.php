<div class="gallery-detail-content">
    <div class="gallery-detail-header">
        <div class="gallery-detail-media">
            @if($programUnggulan->foto)
                <img src="{{ asset('storage/' . $programUnggulan->foto) }}" alt="{{ $programUnggulan->judul }}" class="detail-media-preview" >
            @else
                <div class="no-media py-5">Tidak ada foto</div>
            @endif
        </div>
        <div class="gallery-detail-info">
            <h3>{{ $programUnggulan->judul }}</h3>
            <div class="detail-badges">
                <span class="badge-kategori {{ $programUnggulan->nama_program }}">
                    <i class="fas fa-{{ $programUnggulan->nama_program == 'kb' ? 'baby' : ($programUnggulan->nama_program == 'tk' ? 'child' : ($programUnggulan->nama_program == 'ekskul' ? 'running' : 'book-open')) }}"></i>
                    {{ ucfirst($programUnggulan->nama_program) }}
                </span>
            </div>
        </div>
    </div>
    <div class="gallery-detail-body">
        @if($programUnggulan->deskripsi)
        <div class="detail-item">
            <label><i class="fas fa-align-left"></i> Deskripsi</label>
            <p>{{ $programUnggulan->deskripsi }}</p>
        </div>
        @endif
        <div class="detail-item">
            <label><i class="fas fa-calendar-plus"></i> Ditambahkan</label>
            <p>{{ $programUnggulan->created_at->format('d F Y H:i') }} WIB</p>
        </div>
        @if($programUnggulan->updated_at != $programUnggulan->created_at)
        <div class="detail-item">
            <label><i class="fas fa-sync-alt"></i> Terakhir Diubah</label>
            <p>{{ $programUnggulan->updated_at->format('d M Y H:i') }}</p>
        </div>
        @endif
    </div>
</div>
<style>
.gallery-detail-content { padding: 1.5rem; }
.gallery-detail-header { margin-bottom: 2rem; }
.gallery-detail-media { margin-bottom: 1.5rem; text-align: center; background: #f8f9fa; border-radius: 15px; padding: 1rem; }
.detail-media-preview { max-width: 100%; max-height: 400px; border-radius: 10px; object-fit: contain; }
.gallery-detail-info h3 { font-size: 1.5rem; font-weight: bold; color: var(--dark-gray); margin: 1rem 0; }
.detail-badges { display: flex; gap: 0.75rem; flex-wrap: wrap; }
.gallery-detail-body { padding-top: 1rem; }
.detail-item { margin-bottom: 1.25rem; }
.detail-item label { display: flex; align-items: center; gap: 0.5rem; font-weight: 600; color: #555; margin-bottom: 0.5rem; }
.detail-item p { margin: 0; color: #666; line-height: 1.6; }
</style>
