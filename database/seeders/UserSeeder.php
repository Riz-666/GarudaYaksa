<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Ortu
        User::updateOrCreate(
            ['email' => 'rizth@gmail.com'],
            [
                'nama' => 'Devangga Rizki Naraya',
                'password' => Hash::make('12345678'),
                'role' => 'ortu',
                'nik' => '1234567890123456',
                'alamat' => 'jl. ngasal211212',
                'no_hp' => '083894417833',
                'google_id' => null,
            ]
        );

        // Kepsek
        User::updateOrCreate(
            ['email' => 'nuniez@gmail.com'],
            [
                'nama' => 'Nuni Wahyuningsih',
                'password' => Hash::make('12345678'),
                'role' => 'kepsek',
                'nik' => '1987658976543672',
                'alamat' => 'jl. ngasal 666',
                'no_hp' => '081290093681',
                'google_id' => null,
            ]
        );

        // Guru
        User::updateOrCreate(
            ['email' => 'guru@gmail.com'],
            [
                'nama' => 'Guru Pertama',
                'password' => Hash::make('12345678'),
                'role' => 'guru',
                'nik' => '1987658976886672',
                'alamat' => 'jl. ngasal 123',
                'no_hp' => '081290012381',
                'google_id' => null,
            ]
        );
    }
}
