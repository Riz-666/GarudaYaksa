<form id="formEditGallery" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="alert-info-gallery">
        <i class="fas fa-info-circle"></i>
        <p>Perbarui informasi galeri. Kosongkan file jika tidak ingin mengganti.</p>
    </div>

    <div class="row g-3">
        <!-- Judul -->
        <div class="col-md-6">
            <label class="form-label">
                <i class="fas fa-heading"></i> Judul <span class="text-danger">*</span>
            </label>
            <input type="text" class="form-control" name="judul" value="{{ $galeri->judul }}" required>
        </div>

        <!-- Tipe -->
        <div class="col-md-6">
            <label class="form-label">
                <i class="fas fa-layer-group"></i> Tipe <span class="text-danger">*</span>
            </label>
            <select class="form-select" name="tipe" id="tipeMediaEdit" required>
                <option value="foto" {{ $galeri->tipe == 'foto' ? 'selected' : '' }}>Foto</option>
                <option value="video" {{ $galeri->tipe == 'video' ? 'selected' : '' }}>Video</option>
            </select>
        </div>

        <!-- Kategori (tanpa fasilitas) -->
        <div class="col-md-6">
            <label class="form-label">
                <i class="fas fa-tag"></i> Kategori <span class="text-danger">*</span>
            </label>
            <select class="form-select" name="kategori" required>
                <option value="kegiatan" {{ $galeri->kategori == 'kegiatan' ? 'selected' : '' }}>Kegiatan</option>
                <option value="acara" {{ $galeri->kategori == 'acara' ? 'selected' : '' }}>Acara</option>
                <!-- Hapus opsi fasilitas -->
            </select>
        </div>

        <!-- File Saat Ini -->
        <div class="col-12">
            <label class="form-label">
                <i class="fas fa-file-upload"></i> File Saat Ini
            </label>
            @if ($galeri->tipe == 'foto')
                <div class="current-media">
                    <img src="{{ asset('storage/' . $galeri->file_path) }}" alt="{{ $galeri->judul }}">
                </div>
            @else
                <div class="current-media">
                    <video controls width="200">
                        <source src="{{ asset('storage/' . $galeri->file_path) }}" type="video/mp4">
                        Browser Anda tidak mendukung video.
                    </video>
                </div>
            @endif
        </div>

        <!-- Ganti File -->
        <div class="col-12">
            <label class="form-label">
                <i class="fas fa-file-upload"></i> Ganti File
            </label>
            <input type="file" class="form-control" name="file" id="fileInputEdit" accept="image/*,video/*">
            <small class="text-muted" id="fileHintEdit">
                @if ($galeri->tipe == 'foto')
                    Format: JPG, PNG, JPEG. Maksimal 5MB.
                @else
                    Format: MP4, AVI, MOV. Maksimal 50MB.
                @endif
                Kosongkan jika tidak ingin mengganti.
            </small>
            <div class="preview-media" id="preview-edit"></div>
        </div>

        <!-- Tampilkan Catatan dari Kepsek (jika status revisi/ditolak) -->
        @if (in_array($galeri->status, ['revisi', 'ditolak']) && $galeri->deskripsi)
            <div class="col-12">
                <label class="form-label">
                    <i class="fas fa-comment-dots"></i> Catatan dari Kepsek:
                </label>
                <div class="alert alert-info">
                    <strong>Status: {{ ucfirst($galeri->status) }}</strong><br>
                    {{ $galeri->deskripsi }}
                </div>
            </div>
        @endif

        <!-- Deskripsi (untuk input baru oleh guru) -->
        <div class="col-12">
            <small class="text-muted">Catatan: Jika kamu mengedit galeri ini (termasuk file atau data lain), statusnya akan kembali menjadi 'Menunggu' untuk diverifikasi ulang.</small>
        </div>

    </div>
</form>

<div class="modal-footer">
    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
        <i class="fas fa-times"></i> Batal
    </button>
    <button type="button" class="btn btn-primary" onclick="submitEditForm({{ $galeri->id }})">
        <i class="fas fa-save"></i> Simpan Perubahan
    </button>
</div>

<script>
    // Preview File (Foto atau Video) untuk edit
    function previewFile(event, previewId) {
        const preview = document.getElementById(previewId);
        const file = event.target.files[0];

        if (file) {
            const reader = new FileReader();

            if (file.type.startsWith('image/')) {
                reader.onload = function(e) {
                    preview.innerHTML = `<img src="${e.target.result}" alt="Preview">`;
                }
            } else if (file.type.startsWith('video/')) {
                reader.onload = function(e) {
                    preview.innerHTML = `
                    <video controls width="200">
                        <source src="${e.target.result}" type="${file.type}">
                        Browser Anda tidak mendukung video.
                    </video>
                `;
                }
            }

            reader.readAsDataURL(file);
        } else {
            preview.innerHTML = '';
        }
    }

    // Update file input based on tipe for edit form
    function updateFileInputEdit() {
        const tipe = document.getElementById('tipeMediaEdit').value;
        const fileInput = document.getElementById('fileInputEdit');
        const fileHint = document.getElementById('fileHintEdit');

        if (tipe === 'foto') {
            fileInput.accept = 'image/*';
            fileHint.textContent = 'Format: JPG, PNG, JPEG. Maksimal 5MB. Kosongkan jika tidak ingin mengganti.';
        } else if (tipe === 'video') {
            fileInput.accept = 'video/*';
            fileHint.textContent = 'Format: MP4, AVI, MOV. Maksimal 50MB. Kosongkan jika tidak ingin mengganti.';
        }
    }

    // Inisialisasi event listener saat script ini dieksekusi di dalam modal
    // Event listener untuk tipe media
    document.getElementById('tipeMediaEdit').addEventListener('change', updateFileInputEdit);
    document.getElementById('fileInputEdit').addEventListener('change', function(event) {
        previewFile(event, 'preview-edit');
    });
</script>
