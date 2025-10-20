@extends('kepsek.kepsek-layouts.kepsek-app')
<title>@yield('title', 'Edit Profile | '.$siteSetting->nama_sekolah)</title>
@section('css')
    <link rel="stylesheet" href="{{ asset('css/kepsek/profile.css') }}">
@endsection
@section('kepsek-body')

<div class="container-fluid">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                    <h2 class="mb-1">Edit Profile</h2>
                    <p class="text-muted mb-0">Kelola informasi akun Anda</p>
                </div>
                <a href="{{ route('kepsek.dashboard') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>
        </div>
    </div>

    @if(session('profile_incomplete'))
    <!-- Alert Profile Incomplete -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="alert-incomplete">
                <div class="alert-icon">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <div class="alert-content">
                    <h5>Data Diri Belum Lengkap!</h5>
                    <p class="mb-0">Mohon lengkapi semua data diri Anda untuk melanjutkan ke dashboard.</p>
                </div>
            </div>
        </div>
    </div>
    @endif

    <div class="row">
        <!-- Left Column - Data Diri -->
        <div class="col-lg-8">
            <!-- Profile Info Card -->
            <div class="profile-card">
                <div class="profile-card-header">
                    <i class="fas fa-user-edit"></i>
                    <h5>Data Diri</h5>
                </div>
                <div class="profile-card-body">
                    <form id="profileForm" action="{{ route('kepsek.profile.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <!-- Nama Lengkap -->
                        <div class="form-group">
                            <label class="form-label required">Nama Lengkap</label>
                            <div class="input-with-icon">
                                <i class="fas fa-user"></i>
                                <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror"
                                       value="{{ old('nama', Auth::user()->nama) }}" placeholder="Masukkan nama lengkap" required>
                            </div>
                            @error('nama')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Email -->
                        <div class="form-group">
                            <label class="form-label required">Email</label>
                            <div class="input-with-icon">
                                <i class="fas fa-envelope"></i>
                                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                       value="{{ old('email', Auth::user()->email) }}" placeholder="contoh@email.com" required>
                            </div>
                            @error('email')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                            @if(Auth::user()->google_id)
                                <small class="form-text text-info">
                                    <i class="fab fa-google"></i> Email dari akun Google
                                </small>
                            @endif
                        </div>

                        <div class="row">
                            <!-- NIK -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label required">NIK</label>
                                    <div class="input-with-icon">
                                        <i class="fas fa-id-card"></i>
                                        <input type="text" name="nik" class="form-control @error('nik') is-invalid @enderror"
                                               value="{{ old('nik', Auth::user()->nik) }}" placeholder="16 digit NIK"
                                               maxlength="16" required oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                                    </div>
                                    @error('nik')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- No HP -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label required">No. HP</label>
                                    <div class="input-with-icon">
                                        <i class="fas fa-phone"></i>
                                        <input type="text" name="no_hp" class="form-control @error('no_hp') is-invalid @enderror"
                                               value="{{ old('no_hp', Auth::user()->no_hp) }}" placeholder="08xxxxxxxxxx"
                                               required oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                                    </div>
                                    @error('no_hp')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Alamat -->
                        <div class="form-group">
                            <label class="form-label required">Alamat Lengkap</label>
                            <div class="input-with-icon">
                                <i class="fas fa-map-marker-alt"></i>
                                <textarea name="alamat" class="form-control @error('alamat') is-invalid @enderror"
                                          rows="4" placeholder="Masukkan alamat lengkap" required>{{ old('alamat', Auth::user()->alamat) }}</textarea>
                            </div>
                            @error('alamat')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Submit Button -->
                        <div class="form-actions">
                            <button type="reset" class="btn-reset">
                                <i class="fas fa-undo"></i> Reset
                            </button>
                            <button type="submit" class="btn-submit">
                                <i class="fas fa-save"></i> Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Right Column - Change Password & Info -->
        <div class="col-lg-4">
            <!-- Profile Summary Card -->
            <div class="summary-card">
                <div class="summary-avatar">
                    @php
                        $nama = Auth::user()->nama;
                        $inisial_parts = array_filter(explode(' ', $nama));
                        $inisial = '';
                        foreach ($inisial_parts as $part) {
                            $inisial .= strtoupper(substr(trim($part), 0, 1));
                        }
                        $inisial = substr($inisial, 0, 2);
                    @endphp
                    {{ $inisial }}
                </div>
                <h5>{{ Auth::user()->nama }}</h5>
                <p class="role-badge">Kepala Sekolah</p>
                <div class="summary-info">
                    <div class="info-row">
                        <i class="fas fa-envelope"></i>
                        <span>{{ Auth::user()->email }}</span>
                    </div>
                    <div class="info-row">
                        <i class="fas fa-calendar-alt"></i>
                        <span>Bergabung {{ Auth::user()->created_at->format('d M Y') }}</span>
                    </div>
                </div>
            </div>

            <!-- Change Password Card -->
            <div class="password-card">
                <div class="password-card-header">
                    <i class="fas fa-lock"></i>
                    <h5>Ganti Password</h5>
                </div>
                <div class="password-card-body">
                    @if(Auth::user()->google_id)
                    <div class="google-note">
                        <i class="fab fa-google"></i>
                        <div>
                            <strong>Catatan:</strong>
                            <p>Anda login menggunakan akun Google. Untuk password lama, Bisa di Kosongkan Jika Baru Pertama Kali Mengganti Password.</p>
                        </div>
                    </div>
                    @endif

                    <form id="passwordForm" action="{{ route('kepsek.profile.password') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <!-- Password Lama -->
                        <div class="form-group">
                            <label class="form-label required">Password Lama</label>
                            <div class="input-with-icon">
                                <i class="fas fa-lock"></i>
                                <input type="password" name="current_password" id="currentPassword"
                                       class="form-control @error('current_password') is-invalid @enderror"
                                       placeholder="Masukkan password lama">
                                <button type="button" class="toggle-password" onclick="togglePassword('currentPassword')">
                                    <i class="fas fa-eye" id="toggleCurrentPassword"></i>
                                </button>
                            </div>
                            @error('current_password')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Password Baru -->
                        <div class="form-group">
                            <label class="form-label required">Password Baru</label>
                            <div class="input-with-icon">
                                <i class="fas fa-lock"></i>
                                <input type="password" name="new_password" id="newPassword"
                                       class="form-control @error('new_password') is-invalid @enderror"
                                       placeholder="Minimal 8 karakter" required minlength="8">
                                <button type="button" class="toggle-password" onclick="togglePassword('newPassword')">
                                    <i class="fas fa-eye" id="toggleNewPassword"></i>
                                </button>
                            </div>
                            <!-- Password Strength Bar -->
                            <div class="password-strength">
                                <div class="strength-bar">
                                    <div class="strength-bar-fill" id="strengthBar"></div>
                                </div>
                                <div class="strength-text" id="strengthText"></div>
                            </div>
                            @error('new_password')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Konfirmasi Password -->
                        <div class="form-group">
                            <label class="form-label required">Konfirmasi Password Baru</label>
                            <div class="input-with-icon">
                                <i class="fas fa-lock"></i>
                                <input type="password" name="new_password_confirmation" id="confirmPassword"
                                       class="form-control" placeholder="Ulangi password baru" required>
                                <button type="button" class="toggle-password" onclick="togglePassword('confirmPassword')">
                                    <i class="fas fa-eye" id="toggleConfirmPassword"></i>
                                </button>
                            </div>
                            <div class="password-match" id="passwordMatch"></div>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" class="btn-change-password">
                            <i class="fas fa-key"></i> Ganti Password
                        </button>
                    </form>
                </div>
            </div>

            <!-- Security Tips -->
            <div class="tips-card-small">
                <div class="tips-header-small">
                    <i class="fas fa-shield-alt"></i>
                    <h6>Tips Keamanan</h6>
                </div>
                <div class="tips-body-small">
                    <ul>
                        <li>Gunakan password minimal 8 karakter</li>
                        <li>Kombinasikan huruf besar, kecil, angka & simbol</li>
                        <li>Jangan gunakan password yang sama di platform lain</li>
                        <li>Ganti password secara berkala</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Toggle Password Visibility
    function togglePassword(fieldId) {
        const field = document.getElementById(fieldId);
        const icon = document.getElementById('toggle' + fieldId.charAt(0).toUpperCase() + fieldId.slice(1));

        if (field.type === 'password') {
            field.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            field.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }

    // Password Strength Checker
    const newPassword = document.getElementById('newPassword');
    const strengthBar = document.getElementById('strengthBar');
    const strengthText = document.getElementById('strengthText');

    newPassword.addEventListener('input', function() {
        const password = this.value;
        let strength = 0;

        if (password.length >= 8) strength++;
        if (password.match(/[a-z]/) && password.match(/[A-Z]/)) strength++;
        if (password.match(/[0-9]/)) strength++;
        if (password.match(/[^a-zA-Z0-9]/)) strength++;

        // Update bar
        const percentage = (strength / 4) * 100;
        strengthBar.style.width = percentage + '%';

        // Update color & text
        if (strength === 0) {
            strengthBar.className = 'strength-bar-fill';
            strengthText.textContent = '';
        } else if (strength === 1) {
            strengthBar.className = 'strength-bar-fill weak';
            strengthText.textContent = 'Lemah';
        } else if (strength === 2) {
            strengthBar.className = 'strength-bar-fill medium';
            strengthText.textContent = 'Sedang';
        } else if (strength === 3) {
            strengthBar.className = 'strength-bar-fill strong';
            strengthText.textContent = 'Kuat';
        } else {
            strengthBar.className = 'strength-bar-fill very-strong';
            strengthText.textContent = 'Sangat Kuat';
        }
    });

    // Password Match Checker
    const confirmPassword = document.getElementById('confirmPassword');
    const passwordMatch = document.getElementById('passwordMatch');

    confirmPassword.addEventListener('input', function() {
        if (this.value === '') {
            passwordMatch.textContent = '';
            passwordMatch.className = 'password-match';
        } else if (this.value === newPassword.value) {
            passwordMatch.textContent = '✓ Password cocok';
            passwordMatch.className = 'password-match match';
        } else {
            passwordMatch.textContent = '✗ Password tidak cocok';
            passwordMatch.className = 'password-match no-match';
        }
    });

    newPassword.addEventListener('input', function() {
        if (confirmPassword.value !== '') {
            if (confirmPassword.value === this.value) {
                passwordMatch.textContent = '✓ Password cocok';
                passwordMatch.className = 'password-match match';
            } else {
                passwordMatch.textContent = '✗ Password tidak cocok';
                passwordMatch.className = 'password-match no-match';
            }
        }
    });

    // Form Validation
    document.getElementById('passwordForm').addEventListener('submit', function(e) {
        const newPass = newPassword.value;
        const confirmPass = confirmPassword.value;

        if (newPass.length < 8) {
            e.preventDefault();
            Swal.fire({
                icon: 'warning',
                title: 'Password Terlalu Pendek',
                text: 'Password minimal 8 karakter',
                confirmButtonColor: '#b10d14'
            });
            return false;
        }

        if (newPass !== confirmPass) {
            e.preventDefault();
            Swal.fire({
                icon: 'warning',
                title: 'Password Tidak Cocok',
                text: 'Password baru dan konfirmasi password harus sama',
                confirmButtonColor: '#b10d14'
            });
            return false;
        }
    });

    // Profile Form Validation
    document.getElementById('profileForm').addEventListener('submit', function(e) {
        const nik = document.querySelector('[name="nik"]').value;

        if (nik.length !== 16) {
            e.preventDefault();
            Swal.fire({
                icon: 'warning',
                title: 'NIK Tidak Valid',
                text: 'NIK harus 16 digit',
                confirmButtonColor: '#b10d14'
            });
            return false;
        }
    });
</script>

@endsection
