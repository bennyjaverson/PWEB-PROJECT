<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class kontributor extends Model
{
    protected $table = 'kontributors';

    protected $primaryKey = 'id_kontributor';

    protected $fillable = [
        'id_karyawan',
        'id_program_kerja',
    ];

    // Relasi ke Karyawan
    public function karyawans(): BelongsTo
    {
        return $this->belongsTo(
            karyawan::class,
            'id_karyawan',
            'id_karyawan'
        );
    }

    // Relasi ke Program Kerja
    public function program_kerjas(): BelongsTo
    {
        return $this->belongsTo(
            program_kerja::class,
            'id_program_kerja',
            'id_program_kerja'
        );
    }

    // Relasi ke Laporan
    public function laporans(): HasMany
    {
        return $this->hasMany(
            laporan::class,
            'progres_by',
            'id_kontributor'
        );
    }
}
