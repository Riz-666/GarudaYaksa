<form id="formEditGallery" enctype="multipart/form-data"
    data-kepsek-bukan-pemilik="{{ auth()->user()->role === 'kepsek' && auth()->id() !== $galeri->user_id ? 'true' : 'false' }}">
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
            <input type="text" class="form-control" name="judul" value="{{ $galeri->judul }}"
                {{ auth()->user()->role === 'kepsek' && auth()->id() !== $galeri->user_id ? 'disabled' : '' }} required>
        </div>

        <!-- Tipe -->
        <div class="col-md-6">
            <label class="form-label">
                <i class="fas fa-layer-group"></i> Tipe <span class="text-danger">*</span>
            </label>
            <select class="form-select" name="tipe" id="tipeMediaEdit" required
                {{ auth()->user()->role === 'kepsek' && auth()->id() !== $galeri->user_id ? 'disabled' : '' }}>
                <option value="foto" {{ $galeri->tipe == 'foto' ? 'selected' : '' }}>Foto</option>
                <option value="video" {{ $galeri->tipe == 'video' ? 'selected' : '' }}>Video</option>
            </select>
        </div>

        <!-- Kategori -->
        <div class="col-md-6">
            <label class="form-label">
                <i class="fas fa-tag"></i> Kategori <span class="text-danger">*</span>
            </label>
            <select class="form-select" name="kategori" required
                {{ auth()->user()->role === 'kepsek' && auth()->id() !== $galeri->user_id ? 'disabled' : '' }}>
                <option value="kegiatan" {{ $galeri->kategori == 'kegiatan' ? 'selected' : '' }}>Kegiatan</option>
                <option value="acara" {{ $galeri->kategori == 'acara' ? 'selected' : '' }}>Acara</option>
            </select>
        </div>

        <!-- Status -->
        <div class="col-md-6">
            <label class="form-label">
                <i class="fas fa-flag"></i> Status <span class="text-danger">*</span>
            </label>

            @if (auth()->user()->role === 'kepsek' && auth()->id() === $galeri->user_id)
                <!-- ✅ KEPSEK PEMILIK: Status otomatis disetujui, tidak bisa diubah -->
                <input type="text" class="form-control" value="Disetujui (Otomatis)" disabled>
                <input type="hidden" name="status" value="disetujui">
                <small class="text-muted">
                    <i class="fas fa-info-circle"></i> Status otomatis disetujui untuk konten Anda sendiri
                </small>
            @else
                <!-- KEPSEK BUKAN PEMILIK atau GURU -->
                <select class="form-select" name="status" id="statusSelect" required>
                    <option value="menunggu" {{ $galeri->status == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                    <option value="disetujui" {{ $galeri->status == 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                    <option value="revisi" {{ $galeri->status == 'revisi' ? 'selected' : '' }}>Revisi</option>
                    <option value="ditolak" {{ $galeri->status == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                </select>
            @endif
        </div>

        <!-- Catatan/Alasan Revisi (hanya untuk KEPSEK BUKAN PEMILIK atau GURU) -->
@if (auth()->user()->role === 'kepsek' && auth()->id() !== $galeri->user_id)
    <div class="col-12" id="catatanContainer" style="display: none;">
        <label class="form-label">
            <i class="fas fa-comment-dots"></i> Catatan / Alasan <span class="text-danger">*</span>
        </label>
        <textarea class="form-control" name="deskripsi" rows="3"
            placeholder="Berikan alasan mengapa status ini dipilih...">{{ $galeri->deskripsi }}</textarea>
    </div>
@endif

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
    <input type="file" class="form-control" name="file" id="fileInputEdit" accept="image/*,video/*"
        {{ auth()->user()->role === 'kepsek' && auth()->id() !== $galeri->user_id ? 'disabled' : '' }}>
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

    // Inisialisasi event listener saat script ini dieksekusi
    document.addEventListener('DOMContentLoaded', function() {
    const statusSelect = document.getElementById('statusSelect');
    const catatanContainer = document.getElementById('catatanContainer');

    // ✅ TAMBAHKAN: Cek apakah statusSelect ada (tidak ada jika kepsek pemilik)
    if (!statusSelect || !catatanContainer) {
        console.log("Status select tidak ditemukan (kepsek pemilik)");
        return; // Exit jika tidak ada
    }

    // Fungsi untuk toggle catatan container
    function toggleCatatanContainer() {
        const selectedStatus = statusSelect.value;

        if (selectedStatus === 'revisi' || selectedStatus === 'ditolak') {
            catatanContainer.style.display = 'block';
            const catatanTextarea = catatanContainer.querySelector('textarea[name="deskripsi"]');
            if (catatanTextarea && !catatanTextarea.value.trim()) {
                catatanTextarea.value = "{{ $galeri->deskripsi }}";
            }
        } else {
            catatanContainer.style.display = 'none';
        }
    }

    // Event listener untuk perubahan status
    statusSelect.addEventListener('change', toggleCatatanContainer);

    // Inisialisasi awal
    toggleCatatanContainer();

    // Event listener untuk tipe media dan file input
    const tipeMediaEdit = document.getElementById('tipeMediaEdit');
    const fileInputEdit = document.getElementById('fileInputEdit');

    if (tipeMediaEdit) {
        tipeMediaEdit.addEventListener('change', updateFileInputEdit);
    }

    if (fileInputEdit) {
        fileInputEdit.addEventListener('change', function(event) {
            previewFile(event, 'preview-edit');
        });
    }
});
</script>
