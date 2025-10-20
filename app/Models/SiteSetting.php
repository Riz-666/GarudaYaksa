<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SiteSetting extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'site_setting';

    // Tambahkan latitude dan longitude ke fillable
    protected $fillable = [
        'nama_sekolah',
        'alamat',
        'email',
        'telp',
        'whatsapp',
        'youtube',
        'logo',
        'favicon',
        'meta_description',
        'meta_keywords',
        'jam_operasional',
        'peta_embed',
        'instagram',
        'latitude',  // Tambahkan ini
        'longitude', // Tambahkan ini
    ];

    /**
     * Accessor untuk URL Logo
     */
    public function getLogoUrlAttribute()
    {
        if ($this->logo) {
            return asset('storage/' . $this->logo);
        }
        return asset('images/garudayaksa-bg.jpeg'); // Default logo jika tidak ada
    }

    /**
     * Accessor untuk URL Favicon
     */
    public function getFaviconUrlAttribute()
    {
        if ($this->favicon) {
            return asset('storage/' . $this->favicon);
        }
        return asset('images/garudayaksa.png'); // Default favicon
    }

    /**
     * Accessor untuk WhatsApp Click to Chat Link
     */
    public function getWhatsappLinkAttribute()
    {
        if ($this->whatsapp) {
            // Format: 628xxx (tanpa +)
            $cleanNumber = preg_replace('/[^0-9]/', '', $this->whatsapp);
            return "https://wa.me/{$cleanNumber}";
        }
        return null;
    }

    /**
     * Accessor untuk format telepon yang lebih readable
     */
    public function getTelpFormattedAttribute()
    {
        if ($this->telp) {
            // Format: 021-1234567 atau (021) 1234567
            return $this->telp;
        }
        return '-';
    }

    /**
     * Accessor untuk email dengan mailto link
     */
    public function getEmailLinkAttribute()
    {
        if ($this->email) {
            return "mailto:{$this->email}";
        }
        return null;
    }

    /**
     * Scope untuk mengambil setting yang aktif
     * (Karena hanya ada 1 row, ini opsional)
     */
    public function scopeActive($query)
    {
        return $query->whereNull('deleted_at');
    }

    /**
     * Helper method untuk cek apakah setting sudah ada
     */
    public static function isConfigured()
    {
        return self::count() > 0;
    }

    /**
     * Helper method untuk get setting secara global
     */
    public static function getSetting()
    {
        return self::first() ?? new self();
    }
}
