<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class GuruStaffSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();

        $data = [
            [
                'nip' => '198305162010021002',
                'nama' => 'Ahmad Fadli',
                'jabatan' => 'Guru TK B',
                'kualifikasi' => 'S1 Pendidikan Guru PAUD',
                'foto' => 'ahmad_fadli.jpg',
                'deskripsi' => 'Berpengalaman lebih dari 8 tahun dalam pendidikan anak usia dini.',
                'urutan_tampil' => 2,
            ],
            [
                'nip' => '198711292011031003',
                'nama' => 'Lina Marlina',
                'jabatan' => 'Guru KB',
                'kualifikasi' => 'S1 Psikologi Pendidikan',
                'foto' => 'lina_marlina.jpg',
                'deskripsi' => 'Membimbing anak-anak KB agar aktif dan percaya diri.',
                'urutan_tampil' => 3,
            ],
            [
                'nip' => '197912102008041004',
                'nama' => 'Bambang Suharto',
                'jabatan' => 'Staf Tata Usaha',
                'kualifikasi' => 'D3 Administrasi Perkantoran',
                'foto' => 'bambang_suharto.jpg',
                'deskripsi' => 'Mengelola administrasi sekolah dengan rapi dan efisien.',
                'urutan_tampil' => 4,
            ],
            [
                'nip' => '198904122013051005',
                'nama' => 'Dewi Kurniasih',
                'jabatan' => 'Guru Pendamping',
                'kualifikasi' => 'S1 PG-PAUD',
                'foto' => 'dewi_kurniasih.jpg',
                'deskripsi' => 'Mendampingi kegiatan belajar dengan penuh kasih sayang.',
                'urutan_tampil' => 5,
            ],
            [
                'nip' => '198202072006011006',
                'nama' => 'Rizky Maulana',
                'jabatan' => 'Guru Olahraga',
                'kualifikasi' => 'S1 Pendidikan Jasmani',
                'foto' => 'rizky_maulana.jpg',
                'deskripsi' => 'Mengajarkan pentingnya olahraga dan kebugaran sejak dini.',
                'urutan_tampil' => 6,
            ],
            [
                'nip' => '198512242009021007',
                'nama' => 'Maria Agustina',
                'jabatan' => 'Guru Seni dan Musik',
                'kualifikasi' => 'S1 Seni Musik',
                'foto' => 'maria_agustina.jpg',
                'deskripsi' => 'Meningkatkan kreativitas anak melalui musik dan seni.',
                'urutan_tampil' => 7,
            ],
            [
                'nip' => '199103182015061008',
                'nama' => 'Doni Saputra',
                'jabatan' => 'Petugas Kebersihan',
                'kualifikasi' => null,
                'foto' => 'doni_saputra.jpg',
                'deskripsi' => 'Menjaga kebersihan dan kerapian lingkungan sekolah.',
                'urutan_tampil' => 8,
            ],
            [
                'nip' => '198707112010021009',
                'nama' => 'Indah Permata',
                'jabatan' => 'Guru Bahasa Inggris',
                'kualifikasi' => 'S1 Pendidikan Bahasa Inggris',
                'foto' => 'indah_permata.jpg',
                'deskripsi' => 'Mengajarkan Bahasa Inggris dengan metode menyenangkan.',
                'urutan_tampil' => 9,
            ],
            [
                'nip' => '197601252003011010',
                'nama' => 'Surya Nugroho',
                'jabatan' => 'Kepala Sekolah',
                'kualifikasi' => 'S2 Manajemen Pendidikan',
                'foto' => 'surya_nugroho.jpg',
                'deskripsi' => 'Memimpin sekolah dengan visi pendidikan yang maju dan inovatif.',
                'urutan_tampil' => 10,
            ],
        ];

        // Tambahkan created_at & updated_at acak
        foreach ($data as &$item) {
            $randomMonthsAgo = rand(1, 12);
            $randomDaysAgo = rand(0, 30);
            $timestamp = $now->copy()->subMonths($randomMonthsAgo)->subDays($randomDaysAgo);
            $item['created_at'] = $timestamp;
            $item['updated_at'] = $timestamp->copy()->addDays(rand(0, 10));
        }

        DB::table('guru_staff')->insert($data);
    }
}
