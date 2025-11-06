<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB; // ✅ TAMBAHKAN INI

class Pendaftaran extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'pendaftaran';

    protected $fillable = [
        'no_pendaftaran',
        'tahun_ajaran',
        'user_id',
        'usia_anak',
        'program',
        'nama_siswa',
        'nik_siswa',
        'ttl_siswa',
        'jenis_pendaftaran',
        'jenis_kelamin',
        'tinggi_badan',
        'berat_badan',
        'golongan_darah',
        'anak_ke',
        'alamat',
        'nama_ayah',
        'ttl_ayah',
        'pendidikan_ayah',
        'pekerjaan_ayah',
        'penghasilan_ayah',
        'nama_ibu',
        'ttl_ibu',
        'pekerjaan_ibu',
        'pendidikan_ibu',
        'penghasilan_ibu',
        'hp_ortu',
        'no_hp_darurat',
        'catatan_khusus',
        'status',
    ];

    protected $casts = [
        'ttl_ayah' => 'date',
        'ttl_ibu' => 'date',
        'penghasilan_ayah' => 'decimal:2',
        'penghasilan_ibu' => 'decimal:2',
        'tahun_ajaran' => 'integer',
    ];

    // Relasi ke User (Orang Tua)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke Dokumen
    public function dokumen()
    {
        return $this->hasOne(DokumenPendaftaran::class);
    }

    public function testimoni()
    {
        return $this->hasOne(Testimoni::class, 'pendaftaran_id');
    }

    // Accessor untuk nama program
    public function getProgramNameAttribute()
    {
        $programs = [
            'kb_a' => 'KB A (Usia 2-3 Tahun)',
            'kb_b' => 'KB B (Usia 3-4 Tahun)',
            'tk_a' => 'TK A (Usia 4-5 Tahun)',
            'tk_b' => 'TK B (Usia 5-6 Tahun)',
        ];
        return $programs[$this->program] ?? '-';
    }

    // Accessor untuk status badge
    public function getStatusBadgeAttribute()
    {
        $badges = [
            'diajukan' => '<span class="badge bg-warning">Diajukan</span>',
            'diproses' => '<span class="badge bg-info">Sedang Diproses</span>',
            'diterima' => '<span class="badge bg-success">Diterima</span>',
        ];
        return $badges[$this->status] ?? '-';
    }

    // ✅ FIX: Generate nomor pendaftaran otomatis
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($pendaftaran) {
            if (empty($pendaftaran->no_pendaftaran)) {
                $pendaftaran->no_pendaftaran = self::generateNoPendaftaran();
            }
        });
    }

    // ✅ FIX: Gunakan DB::table() BUKAN Eloquent untuk avoid infinite loop
    public static function generateNoPendaftaran()
    {
        $tahun = date('Y');
        $bulan = date('m');
        $prefix = "REG-{$tahun}{$bulan}-";

        // ✅ GUNAKAN DB::table() BUKAN self::where()
        $lastRecord = DB::table('pendaftaran')
            ->where('no_pendaftaran', 'like', $prefix . '%')
            ->whereNull('deleted_at')
            ->orderBy('no_pendaftaran', 'desc')
            ->first();

        if ($lastRecord) {
            $lastNumber = (int) substr($lastRecord->no_pendaftaran, -4);
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }

        return $prefix . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
    }
}
