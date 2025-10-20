<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;

class KalenderAcara extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'kalender_acara';

    protected $fillable = [
        'user_id',
        'judul_acara',
        'deskripsi',
        'lokasi',
        'tanggal_mulai',
        'tanggal_selesai',
        'warna_label',
    ];

    protected $casts = [
        'tanggal_mulai' => 'datetime',
        'tanggal_selesai' => 'datetime',
    ];

    /**
     * Accessor untuk format tanggal mulai yang lebih readable
     */

    
    public function getTanggalMulaiFormattedAttribute()
    {
        return Carbon::parse($this->tanggal_mulai)->translatedFormat('d F Y, H:i');
    }

    /**
     * Accessor untuk format tanggal selesai yang lebih readable
     */
    public function getTanggalSelesaiFormattedAttribute()
    {
        return Carbon::parse($this->tanggal_selesai)->translatedFormat('d F Y, H:i');
    }

    /**
     * Accessor untuk durasi acara
     */
    public function getDurasiAttribute()
    {
        $start = Carbon::parse($this->tanggal_mulai);
        $end = Carbon::parse($this->tanggal_selesai);

        return $start->diffForHumans($end, true);
    }

    /**
     * Accessor untuk status acara (upcoming, ongoing, past)
     */
    public function getStatusAcaraAttribute()
    {
        $now = Carbon::now();
        $start = Carbon::parse($this->tanggal_mulai);
        $end = Carbon::parse($this->tanggal_selesai);

        if ($now->lt($start)) {
            return 'upcoming'; // Belum mulai
        } elseif ($now->between($start, $end)) {
            return 'ongoing'; // Sedang berlangsung
        } else {
            return 'past'; // Sudah selesai
        }
    }

    /**
     * Scope untuk filter berdasarkan tahun
     */
    public function scopeByYear($query, $year)
    {
        return $query->whereYear('created_at', $year);
    }

    /**
     * Scope untuk filter berdasarkan bulan
     */
    public function scopeByMonth($query, $year, $month)
    {
        return $query->whereYear('created_at', $year)
                     ->whereMonth('created_at', $month);
    }

    /**
     * Scope untuk acara yang akan datang
     */
    public function scopeUpcoming($query)
    {
        return $query->where('tanggal_mulai', '>', Carbon::now())
                     ->orderBy('tanggal_mulai', 'asc');
    }

    /**
     * Scope untuk acara yang sedang berlangsung
     */
    public function scopeOngoing($query)
    {
        return $query->where('tanggal_mulai', '<=', Carbon::now())
                     ->where('tanggal_selesai', '>=', Carbon::now());
    }

    /**
     * Scope untuk acara yang sudah selesai
     */
    public function scopePast($query)
    {
        return $query->where('tanggal_selesai', '<', Carbon::now())
                     ->orderBy('tanggal_selesai', 'desc');
    }

    /**
     * Scope untuk acara hari ini
     */
    public function scopeToday($query)
    {
        return $query->whereDate('tanggal_mulai', Carbon::today());
    }

    /**
     * Scope untuk acara bulan ini
     */
    public function scopeThisMonth($query)
    {
        return $query->whereMonth('tanggal_mulai', Carbon::now()->month)
                     ->whereYear('tanggal_mulai', Carbon::now()->year);
    }

    /**
     * Scope untuk filter berdasarkan range tanggal
     */
    public function scopeBetweenDates($query, $startDate, $endDate)
    {
        return $query->where(function($q) use ($startDate, $endDate) {
            $q->whereBetween('tanggal_mulai', [$startDate, $endDate])
              ->orWhereBetween('tanggal_selesai', [$startDate, $endDate]);
        });
    }

    /**
     * Scope untuk filter berdasarkan lokasi
     */
    public function scopeByLokasi($query, $lokasi)
    {
        return $query->where('lokasi', 'like', '%' . $lokasi . '%');
    }

    // TAMBAHKAN DI DALAM CLASS, SEBELUM ACCESSOR
public function user()
{
    return $this->belongsTo(User::class, 'user_id');
}
}
