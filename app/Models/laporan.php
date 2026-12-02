<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class laporan extends Model
{
    protected $table = 'laporans';
    protected $primaryKey = 'id_laporan';

    protected $fillable = [
        'tanggal_progres',
        'id_program_kerja',
        'progres_by',
        'catatan',
    ];

    protected function casts(): array
    {
        return ['tanggal_progres' => 'date'];
    }

    public function program_kerjas()
    {
        return $this->belongsTo(
            program_kerja::class, 'id_program_kerja', 'id_program_kerja'
        );
    }

    public function pelapor()
    {
        return $this->belongsTo(
            kontributor::class, 'progres_by', 'id_kontributor'
        );
    }
}
