<form id="formEditProgram" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="alert-info-gallery">
        <i class="fas fa-info-circle"></i>
        <p>Perbarui data program unggulan. Kosongkan foto jika tidak ingin mengganti.</p>
    </div>
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label"><i class="fas fa-layer-group"></i> Jenis Program <span class="text-danger">*</span></label>
            <select class="form-select" name="nama_program" required>
                <option value="kb" {{ $programUnggulan->nama_program == 'kb' ? 'selected' : '' }}>KB</option>
                <option value="tk" {{ $programUnggulan->nama_program == 'tk' ? 'selected' : '' }}>TK</option>
                <option value="ekskul" {{ $programUnggulan->nama_program == 'ekskul' ? 'selected' : '' }}>Ekskul</option>
                <option value="Kurikulum" {{ $programUnggulan->nama_program == 'Kurikulum' ? 'selected' : '' }}>Kurikulum</option>
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label"><i class="fas fa-heading"></i> Judul <span class="text-danger">*</span></label>
            <input type="text" class="form-control" name="judul" value="{{ $programUnggulan->judul }}" required>
        </div>
        <div class="col-12">
            <label class="form-label"><i class="fas fa-file-upload"></i> Foto Saat Ini</label>
            @if($programUnggulan->foto)
                <div class="current-media">
                    <img src="{{ asset('storage/' . $programUnggulan->foto) }}" alt="{{ $programUnggulan->judul }}">
                </div>
            @else
                <div class="no-media">Tidak ada foto</div>
            @endif
        </div>
        <div class="col-12">
            <label class="form-label"><i class="fas fa-file-upload"></i> Ganti Foto (Opsional)</label>
            <input type="file" class="form-control" name="foto" id="fileInputEdit" accept="image/*">
            <small class="text-muted">Kosongkan jika tidak ingin mengganti.</small>
            <div class="preview-media" id="preview-edit"></div>
        </div>
        <div class="col-12">
            <label class="form-label"><i class="fas fa-align-left"></i> Deskripsi</label>
            <textarea class="form-control" name="deskripsi" rows="3">{{ $programUnggulan->deskripsi }}</textarea>
        </div>
    </div>
</form>
<div class="modal-footer">
    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
        <i class="fas fa-times"></i> Batal
    </button>
    <button type="button" class="btn btn-primary" onclick="submitEditForm({{ $programUnggulan->id }})">
        <i class="fas fa-save"></i> Simpan Perubahan
    </button>
</div>
