<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class GuruStaff extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The table associated with the model.
     */
    protected $table = 'guru_staff';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'nama',
        'jabatan',
        'nip',
        'kualifikasi',
        'foto',
        'deskripsi',
        'urutan_tampil',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'urutan_tampil' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /**
     * Scope untuk mencari Kepala Sekolah.
     */
    public function scopeKepalaSekolah($query)
    {
        return $query->where('jabatan', 'Kepala Sekolah')
                    ->orWhere('jabatan', 'LIKE', '%Kepala Sekolah%');
    }

    /**
     * Scope untuk ordering berdasarkan urutan tampil.
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('urutan_tampil', 'asc');
    }

    /**
     * Get foto URL.
     */
    public function getFotoUrlAttribute()
    {
        return $this->foto ? asset('storage/' . $this->foto) : asset('images/default-avatar.png');
    }
}
