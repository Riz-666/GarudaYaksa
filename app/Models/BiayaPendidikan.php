<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BiayaPendidikan extends Model
{
    use SoftDeletes;

    protected $table = 'biaya_pendidikan';

    protected $fillable = [
        'program',
        'jenis_biaya',
        'nominal',
    ];

    protected $casts = [
        'nominal' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    public const PROGRAM_OPTIONS = [
        'kb' => 'KB',
        'tk_a' => 'TK A',
        'tk_b' => 'TK B',
    ];

    public const JENIS_BIAYA_OPTIONS = [
        'uang_pangkal' => 'Uang Pangkal',
        'SPP' => 'SPP',
        'seragam' => 'Seragam',
        'buku' => 'Buku',
        'kegiatan' => 'Kegiatan',
    ];

    // Helper untuk tampilan
    public function getProgramLabelAttribute()
    {
        return self::PROGRAM_OPTIONS[$this->program] ?? $this->program;
    }

    public function getJenisBiayaLabelAttribute()
    {
        return self::JENIS_BIAYA_OPTIONS[$this->jenis_biaya] ?? $this->jenis_biaya;
    }
}
