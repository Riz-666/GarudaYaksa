<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SiteSettingSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('site_setting')->insert([
            'nama_sekolah' => 'KB - TK Garuda Yaksa',
            'alamat' => 'Perum Griya Alam Sentul Blok A1 No 23 Babakan Madang Kabupaten Bogor 16810 Jawa Barat',
            'email' => 'yayasantunascendekiagarudayaksa@gmail.com',
            'telp' => '081399794661',
            'whatsapp' => '081399794661',
            'youtube' => 'https://youtube.com',
            'logo' => 'images/garudayaksa-bg.jpeg',
            'favicon' => 'images/garudayaksa.png',
            'meta_description' => 'KB-TK Garuda Yaksa adalah lembaga pendidikan anak usia dini yang berfokus pada pembelajaran aktif, kreatif, dan menyenangkan untuk membentuk karakter anak yang cerdas dan berakhlak.',
            'meta_keywords' => 'KB TK Garuda Yaksa, Tunas Cendekia, pendidikan anak, PAUD, TK terbaik Bogor, sekolah anak usia dini',
            'jam_operasional' => 'Senin - Jumat : 07.00 - 16.00',
            'peta_embed' => 'https://www.google.com/maps/place/KB-TK+Tunas+Cendekia+Garuda+Yaksa/@-6.5567313,106.8619162,17z/data=!3m1!4b1!4m6!3m5!1s0x2e69c79a8db06383:0x9b49849613ceb6d9!8m2!3d-6.5567313!4d106.8619162!16s%2Fg%2F11k40r0ztn?entry=ttu&g_ep=EgoyMDI1MTAxNC4wIKXMDSoASAFQAw%3D%3D',
            'tiktok' => 'https://www.tiktok.com/@kbtkgarudayaksa',
            'instagram' => 'https://www.instagram.com/tunascendekiagarudayaksa/',
            'latitude' => -6.5567313,
            'longitude' => 106.8593413,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
