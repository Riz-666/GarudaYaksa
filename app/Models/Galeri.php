<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Galeri extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'gallery';

    protected $fillable = [
        'judul',
        'tipe',
        'file_path',
        'kategori',
        'deskripsi',
        'status',
        'user_id',
    ];

    protected $casts = [
        'urutan_tampil' => 'integer', // Kalau nanti mau pakai lagi
    ];

    // Relasi ke User (opsional, tapi bagus untuk eager loading)
    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }
}
