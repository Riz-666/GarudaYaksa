<form id="formEditUser" method="POST">
    @csrf
    @method('PUT')
    <input type="hidden" name="user_id" value="{{ $user->id }}">

    <div class="modal-body">
        <div class="alert-info-custom">
            <i class="fas fa-info-circle"></i>
            <p>Kosongkan password jika tidak ingin mengubahnya.</p>
        </div>

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">
                    <i class="fas fa-user"></i> Nama Lengkap <span class="text-danger">*</span>
                </label>
                <input type="text" class="form-control" name="nama" value="{{ $user->nama }}" required>
            </div>

            <div class="col-md-6">
                <label class="form-label">
                    <i class="fas fa-envelope"></i> Email <span class="text-danger">*</span>
                </label>
                <input type="email" class="form-control" name="email" value="{{ $user->email }}" required>
            </div>

            <div class="col-md-6">
                <label class="form-label">
                    <i class="fas fa-user-tag"></i> Role <span class="text-danger">*</span>
                </label>
                <select class="form-select" name="role" required>
                    <option value="kepsek" {{ $user->role == 'kepsek' ? 'selected' : '' }}>Kepala Sekolah</option>
                    <option value="guru" {{ $user->role == 'guru' ? 'selected' : '' }}>Guru</option>
                    <option value="ortu" {{ $user->role == 'ortu' ? 'selected' : '' }}>Orang Tua</option>
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label">
                    <i class="fas fa-id-card"></i> NIK
                </label>
                <input type="text" class="form-control" placeholder="Nomor Induk Kependudukan..." name="nik" value="{{ $user->nik }}" maxlength="16">
            </div>

            <div class="col-md-6">
                <label class="form-label">
                    <i class="fas fa-lock"></i> Password Baru
                </label>
                <div class="password-input-group">
                    <input type="password" class="form-control" id="edit_password" name="password" placeholder="Kosongkan jika tidak diubah">
                    <button type="button" class="password-toggle" onclick="togglePassword('edit_password')">
                        <i class="fas fa-eye" id="edit_password-icon"></i>
                    </button>
                </div>
                <div class="password-strength-bar">
                    <div class="password-strength-fill" id="editStrengthBar"></div>
                </div>
                <div class="password-strength-text" id="editStrengthText"></div>
            </div>

            <div class="col-md-6">
                <label class="form-label">
                    <i class="fas fa-lock"></i> Konfirmasi Password
                </label>
                <div class="password-input-group">
                    <input type="password" class="form-control" id="edit_password_confirmation" name="password_confirmation" placeholder="Ulangi password baru">
                    <button type="button" class="password-toggle" onclick="togglePassword('edit_password_confirmation')">
                        <i class="fas fa-eye" id="edit_password_confirmation-icon"></i>
                    </button>
                </div>
                <small id="editPasswordMatch" class="text-danger" style="display:none;">Password tidak cocok</small>
            </div>

            <div class="col-md-6">
                <label class="form-label">
                    <i class="fas fa-phone"></i> No. HP
                </label>
                <input type="text" class="form-control" name="no_hp" value="{{ $user->no_hp }}" maxlength="15">
            </div>

            <div class="col-12">
                <label class="form-label">
                    <i class="fas fa-map-marker-alt"></i> Alamat
                </label>
                <textarea class="form-control" name="alamat" rows="3">{{ $user->alamat }}</textarea>
            </div>
        </div>
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
            <i class="fas fa-times"></i> Batal
        </button>
        <button type="submit" class="btn btn-primary">
            <i class="fas fa-save"></i> Update Pengguna
        </button>
    </div>
</form>
