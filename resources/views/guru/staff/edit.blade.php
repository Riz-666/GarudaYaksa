<form id="formEditStaff" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="alert-info-staff">
        <i class="fas fa-info-circle"></i>
        <p>Perbarui informasi guru/staff. Kosongkan foto jika tidak ingin mengganti.</p>
    </div>

    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label">
                <i class="fas fa-user"></i> Nama Lengkap <span class="text-danger">*</span>
            </label>
            <input type="text" class="form-control" name="nama" value="{{ $guruStaff->nama }}" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">
                <i class="fas fa-user"></i> NIP <span class="text-danger">*</span>
            </label>
            <input type="number" class="form-control" name="nip" value="{{ $guruStaff->nip }}" placeholder="16 digit NIK" maxlength="16" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">
                <i class="fas fa-id-badge"></i> Jabatan <span class="text-danger">*</span>
            </label>
            <select class="form-select" name="jabatan" required>
                <option value="">Pilih Jabatan</option>
                <option value="Kepala Sekolah" {{ $guruStaff->jabatan == 'Kepala Sekolah' ? 'selected' : '' }}>Kepala Sekolah</option>
                <option value="Guru Kelas KB A" {{ $guruStaff->jabatan == 'Guru Kelas KB A' ? 'selected' : '' }}>Guru Kelas KB A</option>
                <option value="Guru Kelas KB B" {{ $guruStaff->jabatan == 'Guru Kelas KB B' ? 'selected' : '' }}>Guru Kelas KB B</option>
                <option value="Guru Kelas TK A" {{ $guruStaff->jabatan == 'Guru Kelas TK A' ? 'selected' : '' }}>Guru Kelas TK A</option>
                <option value="Guru Kelas TK B" {{ $guruStaff->jabatan == 'Guru Kelas TK B' ? 'selected' : '' }}>Guru Kelas TK B</option>
                <option value="Guru Pendamping" {{ $guruStaff->jabatan == 'Guru Pendamping' ? 'selected' : '' }}>Guru Pendamping</option>
                <option value="Staff Administrasi" {{ $guruStaff->jabatan == 'Staff Administrasi' ? 'selected' : '' }}>Staff Administrasi</option>
                <option value="Staff Kebersihan" {{ $guruStaff->jabatan == 'Staff Kebersihan' ? 'selected' : '' }}>Staff Kebersihan</option>
                <option value="Staff Keamanan" {{ $guruStaff->jabatan == 'Staff Keamanan' ? 'selected' : '' }}>Staff Keamanan</option>
            </select>
        </div>

        <div class="col-md-6">
            <label class="form-label">
                <i class="fas fa-graduation-cap"></i> Kualifikasi Pendidikan
            </label>
            <input type="text" class="form-control" name="kualifikasi" value="{{ $guruStaff->kualifikasi }}">
        </div>

        <div class="col-md-6">
            <label class="form-label">
                <i class="fas fa-sort-numeric-up"></i> Urutan Tampil <span class="text-danger">*</span>
            </label>
            <input type="number" class="form-control" name="urutan_tampil" value="{{ $guruStaff->urutan_tampil }}" min="0" required>
        </div>

        <div class="col-12">
            <label class="form-label">
                <i class="fas fa-image"></i> Foto Staff Saat Ini
            </label>
            @if($guruStaff->foto)
            <div class="current-photo">
                <img src="{{ asset('storage/' . $guruStaff->foto) }}" alt="{{ $guruStaff->nama }}" width="100">
            </div>
            @else
            <div class="no-photo">Tidak ada foto saat ini</div>
            @endif
        </div>

        <div class="col-12">
            <label class="form-label">
                <i class="fas fa-file-upload"></i> Ganti Foto Staff
            </label>
            <input type="file" class="form-control" name="foto" accept="image/*" onchange="previewImage(event, 'preview-edit')">
            <small class="text-muted">Format: JPG, PNG, JPEG. Maksimal 2MB. Kosongkan jika tidak ingin mengganti.</small>
            <div class="preview-foto" id="preview-edit"></div>
        </div>

        <div class="col-12">
            <label class="form-label">
                <i class="fas fa-align-left"></i> Deskripsi
            </label>
            <textarea class="form-control" name="deskripsi" rows="3">{{ $guruStaff->deskripsi }}</textarea>
        </div>
    </div>
</form>

<div class="modal-footer">
    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
        <i class="fas fa-times"></i> Batal
    </button>
    <button type="submit" class="btn btn-primary" form="formEditStaff">
        <i class="fas fa-save"></i> Simpan Perubahan
    </button>
</div>

<!-- Script untuk preview image di edit modal -->
<script>
// Preview Image untuk edit modal
function previewImage(event, previewId) {
    const preview = document.getElementById(previewId);
    const file = event.target.files[0];

    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.innerHTML = `<img src="${e.target.result}" alt="Preview">`;
        }
        reader.readAsDataURL(file);
    } else {
        preview.innerHTML = '';
    }
}
</script>
