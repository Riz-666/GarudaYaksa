<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class FasilitasSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();

        $fasilitas = [
            [
                'nama_fasilitas' => 'Ruang Kelas Nyaman',
                'deskripsi' => 'Setiap ruang kelas dilengkapi AC, pencahayaan baik, dan peralatan belajar lengkap.',
                'foto' => 'kelas_nyaman.jpg',
            ],
            [
                'nama_fasilitas' => 'Taman Bermain Edukatif',
                'deskripsi' => 'Taman bermain aman dan ramah anak dengan permainan edukatif.',
                'foto' => 'taman_bermain.jpg',
            ],
            [
                'nama_fasilitas' => 'Perpustakaan Mini',
                'deskripsi' => 'Beragam buku anak dan dongeng menarik untuk menumbuhkan minat baca.',
                'foto' => 'perpustakaan_mini.jpg',
            ],
            [
                'nama_fasilitas' => 'Lapangan Olahraga',
                'deskripsi' => 'Area luas untuk kegiatan olahraga dan senam pagi.',
                'foto' => 'lapangan_olahraga.jpg',
            ],
            [
                'nama_fasilitas' => 'Ruang Musik dan Seni',
                'deskripsi' => 'Tempat anak mengekspresikan kreativitas melalui musik dan gambar.',
                'foto' => 'ruang_seni.jpg',
            ],
            [
                'nama_fasilitas' => 'Kantin Sehat',
                'deskripsi' => 'Menyediakan makanan bergizi dengan menu yang diawasi gizi sekolah.',
                'foto' => 'kantin_sehat.jpg',
            ],
            [
                'nama_fasilitas' => 'Ruang UKS',
                'deskripsi' => 'Tempat perawatan kesehatan ringan bagi siswa yang kurang sehat.',
                'foto' => 'ruang_uks.jpg',
            ],
            [
                'nama_fasilitas' => 'Ruang Kepala Sekolah',
                'deskripsi' => 'Ruang kerja Kepala Sekolah untuk koordinasi dan pertemuan resmi.',
                'foto' => 'ruang_kepsek.jpg',
            ],
            [
                'nama_fasilitas' => 'Area Parkir Aman',
                'deskripsi' => 'Area parkir yang luas dan aman untuk orang tua dan guru.',
                'foto' => 'area_parkir.jpg',
            ],
            [
                'nama_fasilitas' => 'Ruang Multimedia',
                'deskripsi' => 'Ruang dilengkapi proyektor dan komputer untuk kegiatan pembelajaran digital.',
                'foto' => 'ruang_multimedia.jpg',
            ],
        ];

        foreach ($fasilitas as &$item) {
            $item['created_at'] = $now;
            $item['updated_at'] = $now;
        }

        DB::table('fasilitas')->insert($fasilitas);
    }
}
