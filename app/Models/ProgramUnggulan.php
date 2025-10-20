<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProgramUnggulan extends Model
{
    use SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'program_unggulan';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'nama_program',
        'judul',
        'deskripsi',
        'foto',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /**
     * The allowed values for 'nama_program'.
     * You can use this in validation or UI.
     */
    public const NAMA_PROGRAM_OPTIONS = [
        'kb'        => 'KB',
        'tk'        => 'TK',
        'ekskul'    => 'Ekskul',
        'Kurikulum' => 'Kurikulum',
    ];
}
