@extends('layouts.app')
<title>@yield('title', 'Daftar | ' . $siteSetting->nama_sekolah)</title>
@section('css')
 <link rel="stylesheet" href="{{ asset('css/register.css') }}">
@endsection
@section('body')

<div class="register-container">
    <div class="register-card">
        <div class="register-header">
            <div class="register-icon">
                <img src="{{ $siteSetting->favicon ? asset('storage/' . $siteSetting->favicon) : asset('images/garudayaksa.png') }}" alt="" style="width: 100px">
            </div>
            <h2>Daftar Akun Orang Tua</h2>
            <p>{{ $siteSetting->nama_sekolah }}</p>
        </div>

        <div class="register-body">
            <form id="registerForm" action="{{ Route('register.store') }}" method="POST" >
                @csrf

                <div class="form-row">
                    <!-- Nama Lengkap -->
                    <div class="form-group full-width">
                        <label class="form-label">Nama Lengkap <span class="required">*</span></label>
                        <div class="input-group-custom">
                            <i class="fas fa-user input-icon"></i>
                            <input type="text" class="form-control @error('nama') is-invalid @enderror"
                                   name="nama" value="{{ old('nama') }}"
                                   placeholder="Masukkan nama lengkap" required>
                        </div>
                        @error('nama')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div class="form-group">
                        <label class="form-label">Email <span class="required">*</span></label>
                        <div class="input-group-custom">
                            <i class="fas fa-envelope input-icon"></i>
                            <input type="email" class="form-control @error('email') is-invalid @enderror"
                                   name="email" value="{{ old('email') }}"
                                   placeholder="contoh@email.com" required>
                        </div>
                        @error('email')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- NIK -->
                    <div class="form-group">
                        <label class="form-label">NIK <span class="required">*</span></label>
                        <div class="input-group-custom">
                            <i class="fas fa-id-card input-icon"></i>
                            <input type="text" class="form-control @error('nik') is-invalid @enderror"
                                   name="nik" value="{{ old('nik') }}"
                                   placeholder="16 digit NIK" maxlength="16" required>
                        </div>
                        @error('nik')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- No HP -->
                    <div class="form-group">
                        <label class="form-label">No. HP <span class="required">*</span></label>
                        <div class="input-group-custom">
                            <i class="fas fa-phone input-icon"></i>
                            <input type="tel" class="form-control @error('no_hp') is-invalid @enderror"
                                   name="no_hp" value="{{ old('no_hp') }}"
                                   placeholder="08xxxxxxxxxx" required>
                        </div>
                        @error('no_hp')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div class="form-group">
                        <label class="form-label">Password <span class="required">*</span></label>
                        <div class="input-group-custom">
                            <i class="fas fa-lock input-icon"></i>
                            <input type="password" class="form-control @error('password') is-invalid @enderror"
                                   id="password" name="password"
                                   placeholder="Minimal 8 karakter" required>
                            <i class="fas fa-eye password-toggle" id="togglePassword"></i>
                        </div>
                        <div class="password-strength">
                            <div class="strength-bar"></div>
                            <div class="strength-bar"></div>
                            <div class="strength-bar"></div>
                            <div class="strength-bar"></div>
                        </div>
                        <div class="strength-text" id="strengthText"></div>
                        @error('password')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Konfirmasi Password -->
                    <div class="form-group">
                        <label class="form-label">Konfirmasi Password <span class="required">*</span></label>
                        <div class="input-group-custom">
                            <i class="fas fa-lock input-icon"></i>
                            <input type="password" class="form-control"
                                   id="password_confirmation" name="password_confirmation"
                                   placeholder="Ulangi password" required>
                            <i class="fas fa-eye password-toggle" id="togglePasswordConfirm"></i>
                        </div>
                    </div>

                    <!-- Alamat -->
                    <div class="form-group full-width">
                        <label class="form-label">Alamat Lengkap <span class="required">*</span></label>
                        <div class="input-group-custom">
                            <i class="fas fa-map-marker-alt input-icon" style="top: 20px;"></i>
                            <textarea class="form-control @error('alamat') is-invalid @enderror"
                                      name="alamat"
                                      placeholder="Masukkan alamat lengkap" required>{{ old('alamat') }}</textarea>
                        </div>
                        @error('alamat')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Hidden Role Field -->
                <input type="hidden" name="role" value="ortu">

                <!-- Terms & Conditions -->
                <div class="terms-checkbox">
                    <input type="checkbox" id="terms" name="terms" required>
                    <label for="terms">
                        Saya menyetujui <a href="#">Syarat & Ketentuan</a> serta
                        <a href="#">Kebijakan Privasi</a> {{ $siteSetting->nama_sekolah }}
                    </label>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn-register" id="btnSubmit">
                    Daftar Sekarang
                </button>
            </form>

            <div class="divider">
                <span>atau</span>
            </div>

            <!-- Google Sign Up Button -->
            <a href="{{ route('auth.google') }}" class="btn-google">
                <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M19.9895 10.1871C19.9895 9.36767 19.9214 8.76973 19.7742 8.14966H10.1992V11.848H15.8195C15.7062 12.7671 15.0943 14.1512 13.7346 15.0813L13.7155 15.2051L16.7429 17.4969L16.9527 17.5174C18.8789 15.7789 19.9895 13.221 19.9895 10.1871Z" fill="#4285F4"/>
                    <path d="M10.1993 19.9313C12.9527 19.9313 15.2643 19.0454 16.9527 17.5174L13.7346 15.0813C12.8734 15.6682 11.7176 16.0779 10.1993 16.0779C7.50243 16.0779 5.21352 14.3395 4.39759 11.9366L4.27799 11.9465L1.13003 14.3273L1.08887 14.4391C2.76588 17.6945 6.21061 19.9313 10.1993 19.9313Z" fill="#34A853"/>
                    <path d="M4.39748 11.9366C4.18219 11.3166 4.05759 10.6521 4.05759 9.96565C4.05759 9.27909 4.18219 8.61473 4.38615 7.99466L4.38045 7.8626L1.19304 5.44366L1.08875 5.49214C0.397576 6.84305 0.000976562 8.36008 0.000976562 9.96565C0.000976562 11.5712 0.397576 13.0882 1.08875 14.4391L4.39748 11.9366Z" fill="#FBBC05"/>
                    <path d="M10.1993 3.85336C12.1142 3.85336 13.406 4.66168 14.1425 5.33717L17.0207 2.59107C15.253 0.985496 12.9527 0 10.1993 0C6.2106 0 2.76588 2.23672 1.08887 5.49214L4.38626 7.99466C5.21352 5.59183 7.50242 3.85336 10.1993 3.85336Z" fill="#EB4335"/>
                </svg>
                <span>Daftar dengan Google</span>
            </a>
            <div class="login-link">
                Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a>
            </div>
        </div>
    </div>
</div>

<!-- ========== JAVASCRIPT ========== -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Toggle Password Visibility
    const togglePassword = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');
    const togglePasswordConfirm = document.getElementById('togglePasswordConfirm');
    const passwordConfirmInput = document.getElementById('password_confirmation');

    if (togglePassword) {
        togglePassword.addEventListener('click', function() {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            this.classList.toggle('fa-eye');
            this.classList.toggle('fa-eye-slash');
        });
    }

    if (togglePasswordConfirm) {
        togglePasswordConfirm.addEventListener('click', function() {
            const type = passwordConfirmInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordConfirmInput.setAttribute('type', type);
            this.classList.toggle('fa-eye');
            this.classList.toggle('fa-eye-slash');
        });
    }

    // Password Strength Checker
    const strengthBars = document.querySelectorAll('.strength-bar');
    const strengthText = document.getElementById('strengthText');

    passwordInput.addEventListener('input', function() {
        const password = this.value;
        let strength = 0;

        if (password.length >= 8) strength++;
        if (password.match(/[a-z]/) && password.match(/[A-Z]/)) strength++;
        if (password.match(/[0-9]/)) strength++;
        if (password.match(/[^a-zA-Z0-9]/)) strength++;

        strengthBars.forEach((bar, index) => {
            if (index < strength) {
                bar.classList.add('active');
            } else {
                bar.classList.remove('active');
            }
        });

        const strengthTexts = ['', 'Lemah', 'Sedang', 'Kuat', 'Sangat Kuat'];
        strengthText.textContent = password.length > 0 ? strengthTexts[strength] : '';
    });

    // NIK Validation (Only Numbers)
    const nikInput = document.querySelector('input[name="nik"]');
    if (nikInput) {
        nikInput.addEventListener('input', function() {
            this.value = this.value.replace(/[^0-9]/g, '');
        });
    }

    // Phone Number Validation
    const phoneInput = document.querySelector('input[name="no_hp"]');
    if (phoneInput) {
        phoneInput.addEventListener('input', function() {
            this.value = this.value.replace(/[^0-9]/g, '');
        });
    }

    // Form Validation
    const form = document.getElementById('registerForm');
    const btnSubmit = document.getElementById('btnSubmit');

    form.addEventListener('submit', function(e) {
        const password = passwordInput.value;
        const passwordConfirm = passwordConfirmInput.value;
        const terms = document.getElementById('terms').checked;

        // Check password match
        if (password !== passwordConfirm) {
            e.preventDefault();
            alert('Password dan konfirmasi password tidak sama!');
            passwordConfirmInput.focus();
            return false;
        }

        // Check password length
        if (password.length < 8) {
            e.preventDefault();
            alert('Password minimal 8 karakter!');
            passwordInput.focus();
            return false;
        }

        // Check terms
        if (!terms) {
            e.preventDefault();
            alert('Anda harus menyetujui Syarat & Ketentuan!');
            return false;
        }

        // Disable button to prevent double submission
        btnSubmit.disabled = true;
        btnSubmit.textContent = 'Mendaftar...';
    });

    // Ripple Effect on Button
    btnSubmit.addEventListener('click', function(e) {
        if (!form.checkValidity()) return;

        const ripple = document.createElement('span');
        const rect = this.getBoundingClientRect();
        const size = Math.max(rect.width, rect.height);
        const x = e.clientX - rect.left - size / 2;
        const y = e.clientY - rect.top - size / 2;

        ripple.style.width = ripple.style.height = size + 'px';
        ripple.style.left = x + 'px';
        ripple.style.top = y + 'px';
        ripple.classList.add('ripple');

        this.appendChild(ripple);

        setTimeout(() => ripple.remove(), 600);
    });
});
</script>
@endsection
