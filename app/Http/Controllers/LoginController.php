<?php

namespace App\Http\Controllers;

use \Notification;
use App\Models\User;
use App\Notifications\NewUserRegistrationNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class LoginController extends Controller
{
    // Mapping role ke dashboard route
    private function getDashboardRoute($role)
    {
        $routes = [
            'kepsek' => 'kepsek.dashboard',
            'guru' => 'guru.dashboard',
            'ortu' => 'ortu.dashboard',
        ];

        return $routes[$role] ?? '/';
    }

    // Cek apakah profil user lengkap (khusus ortu)
    private function isProfileComplete($user)
    {
        if ($user->role !== 'ortu') {
            return true; // Role selain ortu tidak perlu cek
        }

        $requiredFields = ['nik', 'alamat', 'no_hp'];

        foreach ($requiredFields as $field) {
            if (empty($user->$field)) {
                return false;
            }
        }

        return true;
    }

    public function showLoginForm()
    {
        // Redirect jika sudah login
        if (Auth::check()) {
            return redirect()->route($this->getDashboardRoute(Auth::user()->role));
        }

        return view('login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();

            $user = Auth::user();

            // Cek kelengkapan profil untuk ortu
            if (!$this->isProfileComplete($user)) {
                return redirect()->route('ortu.profile.edit')
                    ->with('profile_incomplete', true)
                    ->with('swal_title', 'Data Diri Tidak Lengkap!')
                    ->with('swal_text', 'Lengkapi Data Diri Untuk Melanjutkan Pendaftaran!')
                    ->with('swal_icon', 'warning');
            }

            $dashboardRoute = $this->getDashboardRoute($user->role);

            return redirect()->intended(route($dashboardRoute))
                ->with('success', 'Login berhasil! Selamat datang kembali.');
        }

        return back()->withErrors([
            'email' => 'Email atau password yang Anda masukkan salah.',
        ])->onlyInput('email');
    }

    public function showRegisterForm()
    {
        // Redirect jika sudah login
        if (Auth::check()) {
            return redirect()->route($this->getDashboardRoute(Auth::user()->role));
        }

        return view('register');
    }

    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama' => ['required', 'string', 'max:100', 'regex:/^[a-zA-Z\s]+$/u'],
            'email' => ['required', 'string', 'email', 'max:100', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'nik' => ['required', 'string', 'size:16', 'unique:users'],
            'alamat' => ['required', 'string'],
            'no_hp' => ['required', 'string', 'max:20'],
            'terms' => ['accepted'],
        ], [
            'terms.accepted' => 'Anda harus menyetujui Syarat & Ketentuan.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'nik.size' => 'NIK harus 16 digit.',
            'email.unique' => 'Email sudah terdaftar.',
            'nik.unique' => 'NIK sudah terdaftar.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $user = User::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'ortu',
            'nik' => $request->nik,
            'alamat' => $request->alamat,
            'no_hp' => $request->no_hp,
        ]);

        // Auto login setelah register
        Auth::login($user);

        if ($user->role !== 'kepsek') {
            $kepseks = User::where('role', 'kepsek')->get();
            Notification::send($kepseks, new NewUserRegistrationNotification($user));
        }

        // Redirect ke dashboard dengan pesan sukses
        return redirect()->route('ortu.dashboard')
            ->with('swal_title', 'Registrasi Berhasil!')
            ->with('swal_text', 'Selamat datang di KB - TK Garuda Yaksa.')
            ->with('swal_icon', 'success');
    }

    public function redirectToGoogle()
{
    return Socialite::driver('google')->redirect();
}

public function handleGoogleCallback(Request $request)
{
    try {
        $googleUser = Socialite::driver('google')->user();

        // Cek apakah user sudah pernah login dengan Google
        $existingUser = User::where('google_id', $googleUser->id)->first();

        if ($existingUser) {
            // User sudah ada dengan Google ID
            Auth::login($existingUser);

            // Cek kelengkapan profil
            if (!$this->isProfileComplete($existingUser)) {
                $profileRoute = $existingUser->role === 'ortu'
                    ? 'ortu.profile.edit'
                    : $this->getDashboardRoute($existingUser->role) . '.profile.edit';

                return redirect()->route($profileRoute, ['id' => $existingUser->id])
                    ->with('profile_incomplete', true)
                    ->with('swal_title', 'Data Diri Tidak Lengkap!')
                    ->with('swal_text', 'Lengkapi Data Diri Untuk Melanjutkan Pendaftaran!')
                    ->with('swal_icon', 'warning');
            }

            $dashboardRoute = $this->getDashboardRoute($existingUser->role);

            return redirect()->route($dashboardRoute)
                ->with('swal_title', 'Login Berhasil!')
                ->with('swal_text', 'Selamat datang kembali.')
                ->with('swal_icon', 'success');
        }

        // Cek apakah email sudah terdaftar (tanpa Google ID)
        $userByEmail = User::where('email', $googleUser->email)->first();

        if ($userByEmail) {
            // Email sudah terdaftar tapi belum link ke Google
            $userByEmail->update([
                'google_id' => $googleUser->id,
            ]);

            Auth::login($userByEmail);

            // Cek kelengkapan profil
            if (!$this->isProfileComplete($userByEmail)) {
                $profileRoute = $userByEmail->role === 'ortu'
                    ? 'ortu.profile.edit'
                    : $this->getDashboardRoute($userByEmail->role) . '.profile.edit';

                return redirect()->route($profileRoute, ['id' => $userByEmail->id])
                    ->with('profile_incomplete', true)
                    ->with('swal_title', 'Data Diri Tidak Lengkap!')
                    ->with('swal_text', 'Lengkapi Data Diri Untuk Melanjutkan Pendaftaran!')
                    ->with('swal_icon', 'warning');
            }

            $dashboardRoute = $this->getDashboardRoute($userByEmail->role);

            return redirect()->route($dashboardRoute)
                ->with('swal_title', 'Akun Berhasil Dihubungkan!')
                ->with('swal_text', 'Akun Anda telah dihubungkan dengan Google.')
                ->with('swal_icon', 'success');
        }

        // ========================================
        // USER BARU - KIRIM NOTIFIKASI KE KEPSEK
        // ========================================
        $defaultString = 'default_google_password_gy';
        $user = User::create([
            'nama' => $googleUser->name,
            'email' => $googleUser->email,
            'google_id' => $googleUser->id,
            'role' => 'ortu',
            'password' => Hash::make($defaultString),
            'has_set_local_password' => false,
        ]);

        // 🔥 KIRIM NOTIFIKASI KE SEMUA KEPSEK
        $kepseks = User::where('role', 'kepsek')->get();
        if ($kepseks->count() > 0) {
            \Notification::send($kepseks, new NewUserRegistrationNotification($user));
        }

        Auth::login($user);

        // Redirect langsung ke halaman edit profile karena data tidak lengkap
        return redirect()->route('ortu.profile.edit', Auth::user()->id)
            ->with('profile_incomplete', true)
            ->with('swal_title', 'Data Diri Tidak Lengkap!')
            ->with('swal_text', 'Lengkapi Data Diri Untuk Melanjutkan Pendaftaran!')
            ->with('swal_icon', 'warning');

    } catch (\Exception $e) {
        \Log::error('Google OAuth Error: ' . $e->getMessage());

        return redirect()->route('login')
            ->with('swal_title', 'Login Gagal!')
            ->with('swal_text', 'Terjadi kesalahan saat login dengan Google. Silakan coba lagi atau hubungi admin.')
            ->with('swal_icon', 'error');
    }
}

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')
            ->with('swal_title', 'Logout Berhasil!')
            ->with('swal_text', 'Anda telah keluar dari sistem.')
            ->with('swal_icon', 'success');
    }
}
