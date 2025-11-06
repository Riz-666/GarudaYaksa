    <!-- resources/views/login.blade.php -->
    @extends('layouts.app')
    <title>@yield('title', 'Login | ' . $siteSetting->nama_sekolah)</title>
    @section('css')
        <link rel="stylesheet" href="{{ asset('css/login.css') }}">

        <style>
            .captcha-wrapper {
                display: flex;
                justify-content: center;
                padding: 1rem;
                background: #f8fafc;
                border-radius: 10px;
                box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
            }
        </style>
    @endsection
    @section('body')
        <div class="login-container">
            <div class="login-card">
                <div class="login-header">
                    <div class="login-icon">
                        <img src="{{ $siteSetting->favicon ? asset('storage/' . $siteSetting->favicon) : asset('images/garudayaksa.png') }}"
                            alt="" style="width: 100px">
                    </div>
                    <h2>Selamat Datang</h2>
                    <p>{{ $siteSetting->nama_sekolah }}</p>
                </div>

                <div class="login-body">
                    <!-- Update Form -->
                    <form id="loginForm" method="POST" action="{{ route('submit.login') }}">
                        @csrf
                        <div class="form-group">
                            <label class="form-label">Email atau Username</label>
                            <div class="input-group-custom">
                                <i class="fas fa-user input-icon"></i>
                                <input type="text" class="form-control @error('email') is-invalid @enderror"
                                    name="email" value="{{ old('email') }}" placeholder="Masukkan email atau username"
                                    required> <!-- Ganti name menjadi 'email', tambahkan old dan error class -->
                            </div>
                            @error('email')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label class="form-label">Password</label>
                            <div class="input-group-custom">
                                <i class="fas fa-lock input-icon"></i>
                                <input type="password" class="form-control @error('password') is-invalid @enderror"
                                    id="password" name="password" placeholder="Masukkan password" required>
                                <i class="fas fa-eye password-toggle" id="togglePassword"></i>
                            </div>
                            @error('password')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="remember-forgot">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="remember" name="remember">
                                <!-- Tambahkan name="remember" -->
                                <label class="form-check-label" for="remember">
                                    Ingat saya
                                </label>
                            </div>
                        </div>
                        <div class="form-group mt-3 text-center">
                            <div class="captcha-wrapper">
                                <div class="g-recaptcha" data-sitekey="{{ config('services.recaptcha.site_key') }}"></div>
                            </div>
                        </div>
                        <button type="submit" class="btn-login">
                            Masuk
                        </button>
                    </form>
                    <!-- End Update Form -->

                    <div class="divider">
                        <span>atau</span>
                    </div>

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
                        <span>Login dengan Google</span>
                    </a>
                    <div class="register-link">
                        Belum punya akun? <a href="{{ route('register') }}">Daftar sekarang</a>
                        <!-- Pastikan route name benar -->
                    </div>
                </div>
            </div>
        </div>
        <script src="https://www.google.com/recaptcha/api.js" async defer></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

        <!-- SweetAlert Script -->
        <script>
            // Toggle Password Visibility
            const togglePassword = document.getElementById('togglePassword');
            const passwordInput = document.getElementById('password');

            togglePassword.addEventListener('click', function() {
                const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordInput.setAttribute('type', type);

                this.classList.toggle('fa-eye');
                this.classList.toggle('fa-eye-slash');
            });

            // Add ripple effect on button click
            document.querySelector('.btn-login').addEventListener('click', function(e) {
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

            // Tambahkan script SweetAlert untuk error login
            @if ($errors->has('email') || $errors->has('password'))
                Swal.fire({
                    title: 'Login Gagal!',
                    text: 'Email atau password yang Anda masukkan salah.',
                    icon: 'error',
                    showCancelButton: true,
                    confirmButtonText: 'Pergi Daftar',
                    cancelButtonText: 'Coba Kembali',
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Arahkan ke halaman register jika tombol 'Pergi Daftar' diklik
                        window.location.href = '{{ route('register') }}';
                    }
                    // Jika tombol 'Coba Kembali' diklik (atau close), SweetAlert tertutup, form tetap di halaman login
                });
            @endif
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
