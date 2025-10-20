<!-- Navbar -->
<nav class="dashboard-navbar">
    <div class="navbar-left">
        <button class="navbar-toggle" id="sidebarToggle">
            <i class="fas fa-bars"></i>
        </button>
        <div class="navbar-title">
            <h4>@yield('page-title', 'Dashboard')</h4>
        </div>
    </div>

    <div class="navbar-right">
        <a href="/" class="btn-home">
            <i class="fas fa-home"></i>
            <span>Halaman Utama</span>
        </a>

        <div class="user-profile">
            <button class="profile-toggle" id="profileToggle">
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
                    {{ $inisial }}
                </div>
                <div class="profile-info">
                    <div class="profile-name">{{ Auth::user()->nama }}</div>
                    <div class="profile-role">Kepala Sekolah</div>
                </div>
                <i class="fas fa-chevron-down profile-arrow"></i>
            </button>

            <div class="profile-dropdown" id="profileDropdown">
                <div class="dropdown-header">
                    <div class="profile-name">{{ Auth::user()->nama }}</div>
                    <div class="profile-role">{{ Auth::user()->email }}</div>
                </div>
                <a href="{{ Route('kepsek.profile.edit',Auth::user()->id) }}" class="dropdown-item">
                    <i class="fas fa-cog"></i>
                    <span>Pengaturan Akun</span>
                </a>
                <form action="{{ Route('logout') }}" method="POST">
                    @csrf
                    <button class="dropdown-item">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>
