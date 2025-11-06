<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light fixed-top">
    <div class="container">
        <a class="navbar-brand" href="#">
            <img src="{{ $siteSetting->favicon ? asset('storage/' . $siteSetting->favicon) : asset('images/garudayaksa.png') }}"
                alt="" style="width:50px">
            {{ $siteSetting->nama_sekolah }}
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="/">Beranda</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        Tentang Kami
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="{{ Route('profile') }}">Profil Sekolah</a></li>
                        <li><a class="dropdown-item" href="{{ Route('profile') }}#pengajar">Guru & Staff</a></li>
                        <li><a class="dropdown-item" href="{{ Route('profile') }}#fasilitas">Fasilitas</a></li>
                    </ul>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        Program Unggulan
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="{{ Route('program.kbtk') }}">Kegiatan KB- TK</a></li>
                        <li><a class="dropdown-item" href="{{ Route('program.ekskul') }}">Ekstrakurikuler</a></li>
                        <li><a class="dropdown-item" href="{{ Route('program.kurikulum') }}">Kurikulum</a></li>
                    </ul>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        Galeri
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="{{ Route('gallery.foto.index') }}">Foto Kegiatan</a></li>
                        <li><a class="dropdown-item" href="{{ Route('gallery.video.index') }}">Video Kegiatan</a></li>
                    </ul>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        Pendaftaran
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="{{ Route('formulir.pendaftaran') }}">Formulir Online</a></li>
                        <li><a class="dropdown-item" href="{{ Route('biaya.index') }}">Biaya Pendidikan</a></li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ Route('profile') }}#maps">Kontak</a>
                </li>
                @auth
                    <!-- User Dropdown -->
                    <li class="nav-item dropdown">
                        <a class="nav-link" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <!-- Tampilkan nama user -->
                            <div class="profile-avatar">
                                @php
                                    $nama = Auth::user()->nama;
                                    $inisial_parts = array_filter(explode(' ', $nama)); // Pisahkan kata, hapus elemen kosong
                                    $inisial = '';
                                    foreach ($inisial_parts as $part) {
                                        $inisial .= strtoupper(substr(trim($part), 0, 1)); // Ambil huruf pertama setiap kata
                                    }
                                    // Batasi maksimal 3 karakter inisial (opsional)
                                    $inisial = substr($inisial, 0, 3);
                                @endphp
                                {{ $inisial }}</div>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <!-- Dashboard Link berdasarkan Role -->
                            @if (Auth::user()->role === 'kepsek')
                                <li><a class="dropdown-item" href="{{ route('kepsek.dashboard') }}">Dashboard</a></li>
                            @elseif(Auth::user()->role === 'guru')
                                <li><a class="dropdown-item" href="{{ route('guru.dashboard') }}">Dashboard</a></li>
                            @elseif(Auth::user()->role === 'ortu')
                                <li><a class="dropdown-item" href="{{ route('ortu.dashboard') }}">Dashboard</a></li>
                            @endif
                            <!-- Profile Link -->
                            <!-- Tambahkan kondisi jika role adalah 'ortu' -->
                            @if (Auth::user()->role === 'ortu')
                                <li><a class="dropdown-item"
                                        href="{{ route('ortu.profile.edit', Auth::user()->id) }}">Profile</a></li>
                            @elseif (Auth::user()->role === 'guru')
                                <li><a class="dropdown-item"
                                        href="{{ route('guru.profile.edit', Auth::user()->id) }}">Profile</a></li>
                            @else
                                <!-- Jika Anda punya route profile umum atau profile per role, gunakan itu -->
                                <!-- Contoh sederhana: -->
                                <li><a class="dropdown-item"
                                        href="{{ Route('kepsek.profile.edit', Auth::user()->id) }}">Profile</a></li>
                                <!-- Atau, jika tidak ada profile untuk role ini: -->
                                <!-- <li class="dropdown-item-text">Profile (Tidak Tersedia)</li> -->
                            @endif
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <!-- Logout Form -->
                            <li>
                                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                    @csrf
                                </form>
                                <a class="dropdown-item" href="{{ route('logout') }}"
                                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    Logout
                                </a>
                            </li>
                        </ul>
                    </li>
                @else
                    <!-- Guest Link: Login -->
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login') }}">Login / Daftar</a>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

@section('scripts')
    <script>
        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // Click animation for nav links
        document.querySelectorAll('.nav-link').forEach(link => {
            link.addEventListener('click', function(e) {
                // Add click animation
                this.classList.add('active-click');

                // Create ripple effect
                const ripple = document.createElement('span');
                const rect = this.getBoundingClientRect();
                const size = Math.max(rect.width, rect.height);
                const x = e.clientX - rect.left - size / 2;
                const y = e.clientY - rect.top - size / 2;

                ripple.style.width = ripple.style.height = size + 'px';
                ripple.style.left = x + 'px';
                ripple.style.top = y + 'px';
                ripple.style.position = 'absolute';
                ripple.style.borderRadius = '50%';
                ripple.style.background = 'rgba(247, 147, 27, 0.4)';
                ripple.style.pointerEvents = 'none';
                ripple.style.animation = 'ripple 0.6s ease-out';

                this.appendChild(ripple);

                // Remove ripple after animation
                setTimeout(() => {
                    ripple.remove();
                }, 600);

                // Remove click class after animation
                setTimeout(() => {
                    this.classList.remove('active-click');
                }, 300);
            });
        });

        // Click animation for dropdown items
        document.querySelectorAll('.dropdown-item').forEach(item => {
            item.addEventListener('click', function(e) {
                // Add pulse effect
                this.style.animation = 'navClickAnim 0.3s ease';
                setTimeout(() => {
                    this.style.animation = '';
                }, 300);
            });
        });

        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    const offset = 80;
                    const targetPosition = target.offsetTop - offset;
                    window.scrollTo({
                        top: targetPosition,
                        behavior: 'smooth'
                    });
                }
            });
        });

        // Close navbar when clicking outside
        document.addEventListener('click', function(event) {
            const navbar = document.querySelector('.navbar-collapse');
            const toggler = document.querySelector('.navbar-toggler');

            if (!navbar.contains(event.target) && !toggler.contains(event.target)) {
                if (navbar.classList.contains('show')) {
                    toggler.click();
                }
            }
        });

        // Navbar toggler animation
        const toggler = document.querySelector('.navbar-toggler');
        if (toggler) {
            toggler.addEventListener('click', function() {
                this.style.animation = 'navClickAnim 0.3s ease';
                setTimeout(() => {
                    this.style.animation = '';
                }, 300);
            });
        }
    </script>
@endsection
