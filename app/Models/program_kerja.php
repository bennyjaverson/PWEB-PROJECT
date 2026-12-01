<?php

namespace App\Models;

use App\Enums\status_progres;
use Illuminate\Database\Eloquent\Model;

class program_kerja extends Model
{
    protected $primaryKey = 'id_program_kerja';

    protected $fillable = [
        'nama_program_kerja',
        'deskripsi',
        'tanggal_dimulai',
        'tanggal_tenggat',
        'id_penanggungjawab',
        'progres',
    ];

    protected $attributes = [
        'status_progres' => 'Belum',
    ];

    protected function casts(): array
    {
        return ['status_progres' => status_progres::class];
    }

    public function penanggungjawab()
    {
        return $this->belongsTo(
            karyawan::class, 'id_penanggungjawab', 'id_karyawan'
        );
    }

    public function kontributors()
    {
        return $this->hasMany(
            kontributor::class, 'id_program_kerja', 'id_program_kerja'
        );
    }

    public function laporans()
    {
        return $this->hasMany(
            laporan::class, 'id_program_kerja', 'id_program_kerja'
        );
    }
}
