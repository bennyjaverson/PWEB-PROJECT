<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class laporan extends Model
{
    protected $table = 'laporans';

    protected $primaryKey = 'id_laporan';

    protected $fillable = [
        'tanggal_progres',
        'id_program_kerja',
        'progres_by',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_progres' => 'date',
        ];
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

    // Relasi ke Kontributor
    public function kontributors(): BelongsTo
    {
        return $this->belongsTo(
            kontributor::class,
            'progres_by',
            'id_kontributor'
        );
    }
}
