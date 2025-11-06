@extends('layouts.app')
<title>@yield('title', 'Daftar | ' . $siteSetting->nama_sekolah)</title>
@section('css')
    <link rel="stylesheet" href="{{ asset('css/register.css') }}">
    <style>
        .captcha-wrapper {
            display: flex;
            justify-content: center;
            padding: 1rem;
            background: #f8fafc;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
        }

        /* Modal Styles */
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
            backdrop-filter: blur(4px);
            z-index: 9999;
            animation: fadeIn 0.3s ease;
        }

        .modal-overlay.active {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .modal-content {
            background: white;
            border-radius: 20px;
            width: 100%;
            max-width: 700px;
            max-height: 85vh;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            animation: slideUp 0.3s ease;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        .modal-header {
            padding: 25px 30px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: none;
        }

        .modal-header h3 {
            margin: 0;
            font-size: 1.5rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .modal-close {
            background: rgba(255, 255, 255, 0.2);
            border: none;
            color: white;
            width: 35px;
            height: 35px;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            transition: all 0.3s ease;
        }

        .modal-close:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: rotate(90deg);
        }

        .modal-body {
            padding: 30px;
            overflow-y: auto;
            flex: 1;
        }

        .modal-body::-webkit-scrollbar {
            width: 8px;
        }

        .modal-body::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        .modal-body::-webkit-scrollbar-thumb {
            background: #667eea;
            border-radius: 10px;
        }

        .modal-body::-webkit-scrollbar-thumb:hover {
            background: #764ba2;
        }

        .modal-body h4 {
            color: #667eea;
            font-size: 1.2rem;
            margin-top: 25px;
            margin-bottom: 15px;
            font-weight: 600;
        }

        .modal-body h4:first-child {
            margin-top: 0;
        }

        .modal-body p {
            color: #4a5568;
            line-height: 1.8;
            margin-bottom: 15px;
            text-align: justify;
        }

        .modal-body ul, .modal-body ol {
            color: #4a5568;
            line-height: 1.8;
            margin-bottom: 15px;
            padding-left: 25px;
        }

        .modal-body li {
            margin-bottom: 10px;
        }

        .terms-checkbox label a {
            color: var(--primary-red);
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .terms-checkbox label a:hover {
            color: #764ba2;
            text-decoration: underline;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 768px) {
            .modal-content {
                max-height: 90vh;
            }

            .modal-header {
                padding: 20px;
            }

            .modal-header h3 {
                font-size: 1.2rem;
            }

            .modal-body {
                padding: 20px;
            }
        }
    </style>
@endsection
@section('body')
    <div class="register-container">
        <div class="register-card">
            <div class="register-header">
                <div class="register-icon">
                    <img src="{{ $siteSetting->favicon ? asset('storage/' . $siteSetting->favicon) : asset('images/garudayaksa.png') }}"
                        alt="" style="width: 100px">
                </div>
                <h2>Daftar Akun Orang Tua</h2>
                <p>{{ $siteSetting->nama_sekolah }}</p>
            </div>

            <div class="register-body">
                <form id="registerForm" action="{{ Route('register.store') }}" method="POST">
                    @csrf

                    <div class="form-row">
                        <!-- Nama Lengkap -->
                        <div class="form-group full-width">
                            <label class="form-label">Nama Lengkap <span class="required">*</span></label>
                            <div class="input-group-custom">
                                <i class="fas fa-user input-icon"></i>
                                <input type="text" class="form-control @error('nama') is-invalid @enderror"
                                    name="nama" value="{{ old('nama') }}" placeholder="Masukkan nama lengkap" required>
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
                                    name="email" value="{{ old('email') }}" placeholder="contoh@email.com" required>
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
                                <input type="text" class="form-control @error('nik') is-invalid @enderror" name="nik"
                                    value="{{ old('nik') }}" placeholder="16 digit NIK" maxlength="16" required>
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
                                    name="no_hp" value="{{ old('no_hp') }}" placeholder="08xxxxxxxxxx" required>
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
                                    id="password" name="password" placeholder="Minimal 8 karakter" required>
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
                                <input type="password" class="form-control" id="password_confirmation"
                                    name="password_confirmation" placeholder="Ulangi password" required>
                                <i class="fas fa-eye password-toggle" id="togglePasswordConfirm"></i>
                            </div>
                        </div>

                        <!-- Alamat -->
                        <div class="form-group full-width">
                            <label class="form-label">Alamat Lengkap <span class="required">*</span></label>
                            <div class="input-group-custom">
                                <i class="fas fa-map-marker-alt input-icon" style="top: 20px;"></i>
                                <textarea class="form-control @error('alamat') is-invalid @enderror" name="alamat"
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
                            Saya menyetujui <a href="#" id="openTerms">Syarat & Ketentuan</a> serta
                            <a href="#" id="openPrivacy">Kebijakan Privasi</a> {{ $siteSetting->nama_sekolah }}
                        </label>
                    </div>
                    <div class="captcha-wrapper mb-4">
                        <div class="g-recaptcha" data-sitekey="{{ config('services.recaptcha.site_key') }}"></div>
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
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M19.9895 10.1871C19.9895 9.36767 19.9214 8.76973 19.7742 8.14966H10.1992V11.848H15.8195C15.7062 12.7671 15.0943 14.1512 13.7346 15.0813L13.7155 15.2051L16.7429 17.4969L16.9527 17.5174C18.8789 15.7789 19.9895 13.221 19.9895 10.1871Z"
                            fill="#4285F4" />
                        <path
                            d="M10.1993 19.9313C12.9527 19.9313 15.2643 19.0454 16.9527 17.5174L13.7346 15.0813C12.8734 15.6682 11.7176 16.0779 10.1993 16.0779C7.50243 16.0779 5.21352 14.3395 4.39759 11.9366L4.27799 11.9465L1.13003 14.3273L1.08887 14.4391C2.76588 17.6945 6.21061 19.9313 10.1993 19.9313Z"
                            fill="#34A853" />
                        <path
                            d="M4.39748 11.9366C4.18219 11.3166 4.05759 10.6521 4.05759 9.96565C4.05759 9.27909 4.18219 8.61473 4.38615 7.99466L4.38045 7.8626L1.19304 5.44366L1.08875 5.49214C0.397576 6.84305 0.000976562 8.36008 0.000976562 9.96565C0.000976562 11.5712 0.397576 13.0882 1.08875 14.4391L4.39748 11.9366Z"
                            fill="#FBBC05" />
                        <path
                            d="M10.1993 3.85336C12.1142 3.85336 13.406 4.66168 14.1425 5.33717L17.0207 2.59107C15.253 0.985496 12.9527 0 10.1993 0C6.2106 0 2.76588 2.23672 1.08887 5.49214L4.38626 7.99466C5.21352 5.59183 7.50242 3.85336 10.1993 3.85336Z"
                            fill="#EB4335" />
                    </svg>
                    <span>Daftar dengan Google</span>
                </a>
                <div class="login-link">
                    Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Syarat & Ketentuan -->
    <div class="modal-overlay" id="modalTerms">
        <div class="modal-content">
            <div class="modal-header">
                <h3><i class="fas fa-file-contract"></i> Syarat & Ketentuan</h3>
                <button class="modal-close" onclick="closeModal('modalTerms')">&times;</button>
            </div>
            <div class="modal-body">
                <h4>1. Pendahuluan</h4>
                <p>Selamat datang di sistem informasi {{ $siteSetting->nama_sekolah }}. Dengan menggunakan layanan kami, Anda menyetujui syarat dan ketentuan berikut.</p>

                <h4>2. Penggunaan Akun</h4>
                <p>Setiap orang tua wajib membuat akun dengan data yang valid dan benar. Anda bertanggung jawab atas keamanan akun dan password Anda.</p>
                <ul>
                    <li>Data yang dimasukkan harus akurat dan sesuai dengan identitas asli</li>
                    <li>Dilarang memberikan akses akun kepada pihak lain</li>
                    <li>Segera laporkan jika terjadi penyalahgunaan akun</li>
                </ul>

                <h4>3. Privasi Data</h4>
                <p>Kami menjaga kerahasiaan data pribadi Anda sesuai dengan kebijakan privasi yang berlaku. Data yang dikumpulkan hanya akan digunakan untuk keperluan administrasi sekolah.</p>

                <h4>4. Kewajiban Pengguna</h4>
                <ul>
                    <li>Memberikan informasi yang benar dan lengkap</li>
                    <li>Menjaga keamanan akun dan password</li>
                    <li>Menggunakan sistem dengan bijak dan sesuai tujuan</li>
                    <li>Tidak melakukan tindakan yang merugikan pihak lain</li>
                </ul>

                <h4>5. Perubahan Syarat & Ketentuan</h4>
                <p>{{ $siteSetting->nama_sekolah }} berhak mengubah syarat dan ketentuan ini sewaktu-waktu. Perubahan akan diberitahukan melalui sistem atau email terdaftar.</p>

                <h4>6. Kontak</h4>
                <p>Jika Anda memiliki pertanyaan mengenai syarat dan ketentuan ini, silakan hubungi kami melalui kontak yang tersedia di website sekolah.</p>
            </div>
        </div>
    </div>

    <!-- Modal Kebijakan Privasi -->
    <div class="modal-overlay" id="modalPrivacy">
        <div class="modal-content">
            <div class="modal-header">
                <h3><i class="fas fa-shield-alt"></i> Kebijakan Privasi</h3>
                <button class="modal-close" onclick="closeModal('modalPrivacy')">&times;</button>
            </div>
            <div class="modal-body">
                <h4>1. Informasi yang Kami Kumpulkan</h4>
                <p>Kami mengumpulkan informasi yang Anda berikan saat mendaftar, termasuk:</p>
                <ul>
                    <li>Nama lengkap</li>
                    <li>Alamat email</li>
                    <li>Nomor Induk Kependudukan (NIK)</li>
                    <li>Nomor telepon</li>
                    <li>Alamat lengkap</li>
                </ul>

                <h4>2. Penggunaan Informasi</h4>
                <p>Informasi yang kami kumpulkan digunakan untuk:</p>
                <ul>
                    <li>Verifikasi identitas orang tua/wali murid</li>
                    <li>Komunikasi terkait kegiatan sekolah</li>
                    <li>Administrasi dan pengelolaan data siswa</li>
                    <li>Meningkatkan kualitas layanan kami</li>
                </ul>

                <h4>3. Keamanan Data</h4>
                <p>Kami berkomitmen untuk melindungi data pribadi Anda dengan menerapkan langkah-langkah keamanan yang sesuai, termasuk enkripsi data dan akses terbatas.</p>

                <h4>4. Pembagian Informasi</h4>
                <p>Kami tidak akan membagikan, menjual, atau menyewakan informasi pribadi Anda kepada pihak ketiga tanpa persetujuan Anda, kecuali:</p>
                <ul>
                    <li>Diwajibkan oleh hukum</li>
                    <li>Untuk kepentingan keamanan dan perlindungan</li>
                    <li>Dengan persetujuan eksplisit dari Anda</li>
                </ul>

                <h4>5. Hak Pengguna</h4>
                <p>Anda memiliki hak untuk:</p>
                <ul>
                    <li>Mengakses dan memperbarui informasi pribadi Anda</li>
                    <li>Meminta penghapusan data pribadi Anda</li>
                    <li>Menolak penggunaan data untuk tujuan tertentu</li>
                </ul>

                <h4>6. Cookie dan Teknologi Pelacakan</h4>
                <p>Website kami menggunakan cookie untuk meningkatkan pengalaman pengguna. Anda dapat mengatur browser Anda untuk menolak cookie, namun ini mungkin mempengaruhi fungsionalitas website.</p>

                <h4>7. Perubahan Kebijakan</h4>
                <p>Kami dapat memperbarui kebijakan privasi ini dari waktu ke waktu. Perubahan akan dipublikasikan di halaman ini dengan tanggal revisi terbaru.</p>

                <h4>8. Hubungi Kami</h4>
                <p>Jika Anda memiliki pertanyaan tentang kebijakan privasi ini, silakan hubungi kami di {{ $siteSetting->nama_sekolah }}.</p>
            </div>
        </div>
    </div>

    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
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
                    const type = passwordConfirmInput.getAttribute('type') === 'password' ? 'text' :
                        'password';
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

            // Modal Functions
            const openTermsBtn = document.getElementById('openTerms');
            const openPrivacyBtn = document.getElementById('openPrivacy');
            const modalTerms = document.getElementById('modalTerms');
            const modalPrivacy = document.getElementById('modalPrivacy');

            openTermsBtn.addEventListener('click', function(e) {
                e.preventDefault();
                openModal('modalTerms');
            });

            openPrivacyBtn.addEventListener('click', function(e) {
                e.preventDefault();
                openModal('modalPrivacy');
            });

            // Close modal when clicking outside
            modalTerms.addEventListener('click', function(e) {
                if (e.target === this) {
                    closeModal('modalTerms');
                }
            });

            modalPrivacy.addEventListener('click', function(e) {
                if (e.target === this) {
                    closeModal('modalPrivacy');
                }
            });

            // Close modal with ESC key
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    closeModal('modalTerms');
                    closeModal('modalPrivacy');
                }
            });
        });

        function openModal(modalId) {
            document.getElementById(modalId).classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function closeModal(modalId) {
            document.getElementById(modalId).classList.remove('active');
            document.body.style.overflow = 'auto';
        }
    </script>
    <script>
        @if (session('swal_title'))
            Swal.fire({
                title: "{{ session('swal_title') }}",
                text: "{{ session('swal_text') }}",
                icon: "{{ session('swal_icon') }}",
                confirmButtonText: 'OK'
            });
        @endif
    </script>
@endsection
