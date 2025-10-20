<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class BiayaPendidikanSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();

        $data = [
            // --- KB ---
            ['program' => 'kb', 'jenis_biaya' => 'uang_pangkal', 'nominal' => 1500000],
            ['program' => 'kb', 'jenis_biaya' => 'SPP',          'nominal' => 250000],
            ['program' => 'kb', 'jenis_biaya' => 'seragam',      'nominal' => 400000],
            ['program' => 'kb', 'jenis_biaya' => 'buku',         'nominal' => 300000],
            ['program' => 'kb', 'jenis_biaya' => 'kegiatan',     'nominal' => 350000],

            // --- TK A ---
            ['program' => 'tk_a', 'jenis_biaya' => 'uang_pangkal', 'nominal' => 2000000],
            ['program' => 'tk_a', 'jenis_biaya' => 'SPP',          'nominal' => 300000],
            ['program' => 'tk_a', 'jenis_biaya' => 'seragam',      'nominal' => 450000],
            ['program' => 'tk_a', 'jenis_biaya' => 'buku',         'nominal' => 350000],
            ['program' => 'tk_a', 'jenis_biaya' => 'kegiatan',     'nominal' => 400000],

            // --- TK B ---
            ['program' => 'tk_b', 'jenis_biaya' => 'uang_pangkal', 'nominal' => 2200000],
            ['program' => 'tk_b', 'jenis_biaya' => 'SPP',          'nominal' => 320000],
            ['program' => 'tk_b', 'jenis_biaya' => 'seragam',      'nominal' => 500000],
            ['program' => 'tk_b', 'jenis_biaya' => 'buku',         'nominal' => 400000],
            ['program' => 'tk_b', 'jenis_biaya' => 'kegiatan',     'nominal' => 450000],
        ];

        // Tambahin timestamp otomatis biar gak null
        foreach ($data as &$item) {
            $item['created_at'] = $now;
            $item['updated_at'] = $now;
        }

        DB::table('biaya_pendidikan')->insert($data);
    }
}
