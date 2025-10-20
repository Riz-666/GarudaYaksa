<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title')</title>
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ $siteSetting->favicon ? asset('storage/' . $siteSetting->favicon) : asset('images/garudayaksa.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ $siteSetting->favicon ? asset('storage/' . $siteSetting->favicon) : asset('images/garudayaksa.png') }}">
    <link rel="apple-touch-icon" href="{{ $siteSetting->favicon ? asset('storage/' . $siteSetting->favicon) : asset('images/garudayaksa.png') }}">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/ortu/ortu-layouts/ortu-app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/ortu/ortu-layouts/ortu-navbar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/ortu/ortu-layouts/ortu-sidebar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/ortu/ortu-layouts/ortu-footer.css') }}">
    <link rel="stylesheet" href="{{ asset('css/ortu/ortu-layouts/ortu-responsive.css') }}">
    @yield('css')
</head>

<body>

    @include('ortu.ortu-layouts.ortu-navbar')

    @include('ortu.ortu-layouts.ortu-sidebar')

    <!-- Main Content -->
    <main class="main-content">
        @yield('ortu-body')
    </main>

    @include('ortu.ortu-layouts.ortu-footer')

    @yield('scripts')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- SweetAlert Handler -->
    <script>
        // SweetAlert untuk notifikasi umum
        @if (session('swal_title'))
            Swal.fire({
                title: '{{ session('swal_title') }}',
                text: '{{ session('swal_text') }}',
                icon: '{{ session('swal_icon') }}',
                confirmButtonText: 'OK',
                confirmButtonColor: '#b10d14'
            });
        @endif

        // SweetAlert untuk profil tidak lengkap dengan button redirect
        @if (session('profile_incomplete'))
            Swal.fire({
                title: '{{ session('swal_title') }}',
                text: '{{ session('swal_text') }}',
                icon: '{{ session('swal_icon') }}',
                showCancelButton: false,
                confirmButtonText: 'Lengkapi Data Diri',
                confirmButtonColor: '#b10d14',
                allowOutsideClick: false,
                allowEscapeKey: false
            }).then((result) => {
                if (result.isConfirmed) {
                    // Sudah di halaman edit profile, tidak perlu redirect lagi
                    @if (!request()->routeIs('ortu.profile.edit'))
                        window.location.href = '{{ route('ortu.profile.edit', ['id' => auth()->id()]) }}';
                    @endif
                }
            });
        @endif

        // Success notification (toast style)
        @if (session('success'))
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: '{{ session('success') }}',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true
            });
        @endif

        // Error notification (toast style)
        @if (session('error'))
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'error',
                title: '{{ session('error') }}',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true
            });
        @endif
    </script>

    <!-- ✅ TAMBAHKAN INI: Scripts Section untuk Child Views -->
    @yield('scripts')

</body>

</html>
