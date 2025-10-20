<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Faker\Factory as Faker;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Pendaftaran;
use App\Models\DokumenPendaftaran;
use App\Models\Testimoni;
use App\Models\KalenderAcara;

class DummySeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        // ---------------------------
        // 1) Pastikan ada users dulu
        // ---------------------------
        $usersCount = User::count();
        if ($usersCount < 10) {
            // buat beberapa user acak (jika belum ada atau kurang)
            for ($i = 0; $i < 20; $i++) {
                $randomDate = $faker->dateTimeBetween('-3 years', 'now');
                User::create([
                    'nama' => $faker->name,
                    'email' => $faker->unique()->safeEmail,
                    'password' => Hash::make('password123'),
                    'role' => $faker->randomElement(['ortu', 'guru']),
                    'nik' => $faker->numerify('################'),
                    'alamat' => $faker->address,
                    'no_hp' => $faker->phoneNumber,
                    'google_id' => null,
                    'created_at' => $randomDate,
                    'updated_at' => $randomDate,
                ]);
            }
        }

        // Pastikan ada minimal 1 admin/kepsek untuk testimoni approval reference
        $admin = User::where('role', 'admin')->orWhere('role', 'kepsek')->first();
        if (!$admin) {
            $adminCreatedAt = $faker->dateTimeBetween('-3 years', 'now');
            $admin = User::create([
                'nama' => 'Admin Sekolah',
                'email' => 'admin.tkdummy@example.com',
                'password' => Hash::make('admin12345'),
                'role' => 'admin',
                'nik' => $faker->numerify('320000################'),
                'alamat' => 'Jl. Admin Dummy',
                'no_hp' => $faker->phoneNumber,
                'google_id' => null,
                'created_at' => $adminCreatedAt,
                'updated_at' => $adminCreatedAt,
            ]);
        }

        $users = User::pluck('id')->toArray();

        // ---------------------------
        // 2) Buat 100 pendaftaran
        // ---------------------------
        for ($i = 1; $i <= 100; $i++) {
            // tanggal pendaftaran acak (3 tahun terakhir)
            $regDate = $faker->dateTimeBetween('-3 years', 'now');

            // usia anak 2-6 tahun
            $usia_anak = $faker->numberBetween(2, 6);

            // tanggal lahir anak disesuaikan random antara usia range
            $birthDate = $faker->dateTimeBetween("-{$usia_anak} years -11 months", "-{$usia_anak} years");

            $pendaftaran = Pendaftaran::create([
                'no_pendaftaran' => null, // model akan generate
                'tahun_ajaran' => $faker->numberBetween(2022, 2026),
                'user_id' => $faker->randomElement($users),
                'usia_anak' => $usia_anak,
                'program' => $faker->randomElement(['kb_a', 'kb_b', 'tk_a', 'tk_b']),
                'nama_siswa' => $faker->firstName,
                'nik_siswa' => $faker->numerify('320000############'),
                // simpan TTL siswa sebagai "Kota, d-m-Y" (sesuai contoh sebelumnya)
                'ttl_siswa' => $faker->city . ', ' . Carbon::instance($birthDate)->format('d-m-Y'),
                'jenis_pendaftaran' => $faker->randomElement(['baru', 'pindahan']),
                // jenis_kelamin sesuai request: 'L' atau 'P'
                'jenis_kelamin' => $faker->randomElement(['L', 'P']),
                'tinggi_badan' => $faker->numberBetween(80, 120),
                'berat_badan' => $faker->numberBetween(10, 30),
                'golongan_darah' => $faker->randomElement(['A', 'B', 'AB', 'O']),
                'anak_ke' => $faker->numberBetween(1, 4),
                'alamat' => $faker->address,
                'nama_ayah' => $faker->name('male'),
                'ttl_ayah' => Carbon::instance($faker->dateTimeBetween('-60 years', '-25 years'))->format('Y-m-d'),
                'pendidikan_ayah' => $faker->randomElement(['SMA', 'D3', 'S1']),
                'pekerjaan_ayah' => $faker->randomElement(['Karyawan', 'Wiraswasta', 'PNS', 'Petani']),
                'penghasilan_ayah' => $faker->numberBetween(1000000, 15000000),
                'nama_ibu' => $faker->name('female'),
                'ttl_ibu' => Carbon::instance($faker->dateTimeBetween('-55 years', '-22 years'))->format('Y-m-d'),
                'pekerjaan_ibu' => $faker->randomElement(['Ibu Rumah Tangga', 'Guru', 'Karyawan']),
                'pendidikan_ibu' => $faker->randomElement(['SMA', 'D3', 'S1']),
                'penghasilan_ibu' => $faker->numberBetween(1000000, 10000000),
                'hp_ortu' => $faker->phoneNumber,
                'no_hp_darurat' => $faker->phoneNumber,
                'catatan_khusus' => $faker->optional(0.2)->sentence(),
                'status' => $faker->randomElement(['diajukan', 'diproses', 'diterima']),
                'created_at' => $regDate,
                'updated_at' => $regDate,
            ]);

            // ---------------------------
            // 3) Dokumen pendaftaran
            // ---------------------------
            DokumenPendaftaran::create([
                'pendaftaran_id' => $pendaftaran->id,
                'pas_foto' => "dummy/pas_foto_{$pendaftaran->id}.jpg",
                'foto_ktp' => "dummy/ktp_{$pendaftaran->id}.jpg",
                'kartu_keluarga' => "dummy/kk_{$pendaftaran->id}.jpg",
                'kms' => "dummy/kms_{$pendaftaran->id}.jpg",
                'akta_kelahiran' => "dummy/akta_{$pendaftaran->id}.jpg",
            ]);

            // ---------------------------
            // 4) Testimoni (sekitar 50%)
            // ---------------------------
            if ($faker->boolean(50)) {
                // kalau approved, pilih approval time setelah regDate
                $approved = $faker->boolean(60);
                $approvedAt = $approved ? $faker->dateTimeBetween($regDate, 'now') : null;

                Testimoni::create([
                    'pendaftaran_id' => $pendaftaran->id,
                    'user_id' => $pendaftaran->user_id,
                    'isi' => $faker->sentence(10, true),
                    'is_featured' => $faker->boolean(25),
                    'disetujui_oleh' => $approved ? $admin->id : null,
                    'approved_at' => $approvedAt,
                    'created_at' => $approvedAt ?? $faker->dateTimeBetween($regDate, 'now'),
                    'updated_at' => $approvedAt ?? $faker->dateTimeBetween($regDate, 'now'),
                ]);
            }
        }

        // ---------------------------
        // 5) Kalender acara (30 event) - tanggal acak bulan & tahun
        // ---------------------------
        for ($j = 1; $j <= 30; $j++) {
            $year = $faker->numberBetween(2022, 2026);
            $month = $faker->numberBetween(1, 12);
            $day = $faker->numberBetween(1, 28);
            $hour = $faker->numberBetween(7, 15);

            // ambil user_id random dari daftar user yang udah ada
            $randomUserId = $faker->randomElement($users);

            $mulai = Carbon::create($year, $month, $day, $hour, 0, 0);
            $selesai = (clone $mulai)->addHours($faker->numberBetween(1, 6));

            KalenderAcara::create([
                'user_id' => $randomUserId,
                'judul_acara' => 'Kegiatan ' . ucfirst($faker->word),
                'deskripsi' => $faker->sentence(8),
                'lokasi' => $faker->randomElement(['Aula Sekolah', 'Lapangan', 'Ruang Kelas', 'Taman Bermain']),
                'tanggal_mulai' => $mulai,
                'tanggal_selesai' => $selesai,
                'warna_label' => $faker->randomElement(['#FFB6C1', '#ADD8E6', '#90EE90', '#FFD700', '#FFA07A']),
                'created_at' => $faker->dateTimeBetween('-3 years', 'now'),
                'updated_at' => $faker->dateTimeBetween('-3 years', 'now'),
            ]);
        }

        $this->command->info('✅ Selesai: generate data dummy seluruh tabel (100 pendaftaran, dokumen, testimoni acak, kalender acara, users bila perlu).');
    }
}
