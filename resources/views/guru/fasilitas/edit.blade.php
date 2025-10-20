<!-- File: resources/views/kepsek/fasilitas/edit.blade.php -->
<form id="formEditFasilitas" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="alert-info-fasilitas">
        <i class="fas fa-info-circle"></i>
        <p>Perbarui informasi fasilitas. Kosongkan foto jika tidak ingin mengganti.</p>
    </div>
    <div class="row g-3">
        <div class="col-12">
            <label class="form-label">
                <i class="fas fa-heading"></i> Nama Fasilitas <span class="text-danger">*</span>
            </label>
            <input type="text" class="form-control" name="nama_fasilitas" value="{{ $fasilitas->nama_fasilitas }}" required>
        </div>
        <div class="col-12">
            <label class="form-label">
                <i class="fas fa-align-left"></i> Deskripsi <span class="text-danger">*</span>
            </label>
            <textarea class="form-control" name="deskripsi" rows="3" required>{{ $fasilitas->deskripsi }}</textarea>
        </div>
        <div class="col-12">
            <label class="form-label">
                <i class="fas fa-file-upload"></i> Foto Saat Ini
            </label>
            @if ($fasilitas->foto)
                <div class="current-media">
                    <img src="{{ $fasilitas->foto_url }}" alt="{{ $fasilitas->nama_fasilitas }}" style="max-width: 200px; max-height: 200px; border-radius: 10px; border: 2px solid #e0e0e0;">
                </div>
            @else
                <div class="no-media">Tidak ada foto</div>
            @endif
        </div>
        <div class="col-12">
            <label class="form-label">
                <i class="fas fa-file-upload"></i> Ganti Foto
            </label>
            <input type="file" class="form-control" name="foto" id="fotoInputEdit" accept="image/*">
            <small class="text-muted">Format: JPG, PNG, JPEG. Maksimal 5MB. Kosongkan jika tidak ingin mengganti.</small>
            <div class="preview-media" id="preview-edit-fasilitas"></div>
        </div>
    </div>
</form>
<div class="modal-footer">
    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
        <i class="fas fa-times"></i> Batal
    </button>
    <button type="button" class="btn btn-primary" onclick="submitEditForm({{ $fasilitas->id }})">
        <i class="fas fa-save"></i> Simpan Perubahan
    </button>
</div>
