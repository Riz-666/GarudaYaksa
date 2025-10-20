<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Testimoni extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'testimoni';

    protected $fillable = [
        'pendaftaran_id',
        'user_id',
        'isi',
        'is_featured',
        'disetujui_oleh',
        'approved_at',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'approved_at' => 'datetime',
    ];

    // Relasi ke Pendaftaran
    public function pendaftaran()
    {
        return $this->belongsTo(Pendaftaran::class);
    }

    // Relasi ke User yang membuat testimoni
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke User yang approve (Admin/Kepsek)
    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'disetujui_oleh');
    }

    // Accessor untuk status approval
    public function getStatusBadgeAttribute()
    {
        if ($this->approved_at) {
            return '<span class="badge bg-success"><i class="fas fa-check-circle"></i> Disetujui</span>';
        }

        return '<span class="badge bg-warning"><i class="fas fa-clock"></i> Menunggu Persetujuan</span>';
    }

    // Accessor untuk rating stars
    public function getRatingStarsAttribute()
    {
        $stars = '';
        $rating = $this->rating ?? 5;

        for ($i = 1; $i <= 5; $i++) {
            if ($i <= $rating) {
                $stars .= '<i class="fas fa-star text-warning"></i>';
            } else {
                $stars .= '<i class="far fa-star text-warning"></i>';
            }
        }

        return $stars;
    }

    // Scope untuk testimoni yang sudah disetujui
    public function scopeApproved($query)
    {
        return $query->whereNotNull('approved_at');
    }

    // Scope untuk testimoni yang featured
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true)->whereNotNull('approved_at');
    }
}
