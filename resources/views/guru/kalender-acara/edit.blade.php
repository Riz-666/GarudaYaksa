<form id="formEditAcara">
    @csrf
    @method('PUT')
    <div class="alert-info-gallery">
        <i class="fas fa-info-circle"></i>
        <p>Perbarui informasi acara.</p>
    </div>
    <div class="row g-3">
        <div class="col-12">
            <label class="form-label"><i class="fas fa-heading"></i> Judul Acara <span class="text-danger">*</span></label>
            <input type="text" class="form-control" name="judul_acara" value="{{ $kalender_acara->judul_acara }}" required>
        </div>
        <div class="col-12">
            <label class="form-label"><i class="fas fa-align-left"></i> Deskripsi</label>
            <textarea class="form-control" name="deskripsi" rows="3">{{ $kalender_acara->deskripsi }}</textarea>
        </div>
        <div class="col-md-6">
            <label class="form-label"><i class="fas fa-map-marker-alt"></i> Lokasi <span class="text-danger">*</span></label>
            <select class="form-select" name="jenis_lokasi" id="jenisLokasiEdit" onchange="toggleLokasiField('edit')">
                <option value="manual" {{ filter_var($kalender_acara->lokasi, FILTER_VALIDATE_URL) ? '' : 'selected' }}>Ketik Lokasi Manual</option>
                <option value="link" {{ filter_var($kalender_acara->lokasi, FILTER_VALIDATE_URL) ? 'selected' : '' }}>Masukkan Link Google Maps</option>
            </select>
            <input type="text" class="form-control mt-2 {{ filter_var($kalender_acara->lokasi, FILTER_VALIDATE_URL) ? 'd-none' : '' }}" name="lokasi" id="lokasiEditManual" placeholder="Contoh: Jl. Merdeka No. 10, Jakarta" value="{{ filter_var($kalender_acara->lokasi, FILTER_VALIDATE_URL) ? '' : $kalender_acara->lokasi }}" required>
            <input type="url" class="form-control mt-2 {{ filter_var($kalender_acara->lokasi, FILTER_VALIDATE_URL) ? '' : 'd-none' }}" name="lokasi" id="lokasiEditLink" placeholder="Contoh: https://maps.google.com/..." value="{{ filter_var($kalender_acara->lokasi, FILTER_VALIDATE_URL) ? $kalender_acara->lokasi : '' }}" required>
        </div>
        <div class="col-md-6">
            <label class="form-label"><i class="fas fa-palette"></i> Warna Label <span class="text-danger">*</span></label>
            <input type="color" class="form-control form-control-color" name="warna_label" value="{{ $kalender_acara->warna_label }}" required>
        </div>
        <div class="col-md-6">
            <label class="form-label"><i class="fas fa-calendar-day"></i> Tanggal Mulai <span class="text-danger">*</span></label>
            <input type="datetime-local" class="form-control" name="tanggal_mulai" value="{{ $kalender_acara->tanggal_mulai->format('Y-m-d\TH:i') }}" required>
        </div>
        <div class="col-md-6">
            <label class="form-label"><i class="fas fa-calendar-day"></i> Tanggal Selesai <span class="text-danger">*</span></label>
            <input type="datetime-local" class="form-control" name="tanggal_selesai" value="{{ $kalender_acara->tanggal_selesai->format('Y-m-d\TH:i') }}" required>
        </div>
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="fas fa-times"></i> Batal</button>
        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan Perubahan</button>
    </div>
</form>

<script>
// Fungsi toggle untuk edit (bisa digabung dengan fungsi tambah jika struktur serupa)
function toggleLokasiField(type) {
    const select = document.getElementById(`jenisLokasi${type.charAt(0).toUpperCase() + type.slice(1)}`);
    const manualInput = document.getElementById(`lokasi${type.charAt(0).toUpperCase() + type.slice(1)}Manual`);
    const linkInput = document.getElementById(`lokasi${type.charAt(0).toUpperCase() + type.slice(1)}Link`);

    if (select.value === 'manual') {
        manualInput.classList.remove('d-none');
        linkInput.classList.add('d-none');
        manualInput.required = true;
        linkInput.required = false;
    } else {
        manualInput.classList.add('d-none');
        linkInput.classList.remove('d-none');
        manualInput.required = false;
        linkInput.required = true;
    }
}

// Inisialisasi toggle untuk edit saat script ini di-load (dalam konteks edit modal)
toggleLokasiField('edit');
</script>
