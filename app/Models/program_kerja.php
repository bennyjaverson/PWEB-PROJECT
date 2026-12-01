<?php

namespace App\Models;

use app\Enums\Status_progres;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

class program_kerja extends Model
{
    protected $primaryKey = 'id_program_kerja';
    protected $fillable = ['nama_program_kerja','deskripsi','tanggal_dimulai','tanggal_tenggat','id_penanggungjawab','progres',];
    protected $attributes =['status_progres'=>'Belum'];

    public function penanggungjawab(): BelongsTo{
        return $this->belongsTo(karyawan::class,'id_penanggungjawab','id_karyawan');
    }

    protected function casts(): array{
        return [
            'status_progres'=> Status_progres::class
        ];
    }

    public function kontributors() : HasMany{
        return $this->hasMany(Kontributor::class,'id_program_kerja','id_program_kerja');
    }

    public function laporans() : HasMany{
        return $this->hasMany(laporan::class,'id_program_kerja','id_program_kerja');
    }
}
