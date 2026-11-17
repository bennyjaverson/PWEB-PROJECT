<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class program_kerja extends Model
{
    protected $primary = 'id_program_kerja';
    protected $fillable = ['nama_program_kerja','deskripsi','tanggal_dimulai','tanggal_tenggat','id_penanggungjawab','progres'];
    protected $attributes =['status_progres'=>'Belum'];

    public function penanggungjawab(): BelongsTo{
        return $this->belongsTo(karyawan::class,'id_penanggungjawab','id_karyawan');
    }

    protected function casts(): array{
        return [
            'Belum'=>'boolean','status_progres'=> status_progres::class
        ];
    }

    protected function kontributors() : HasMany{
        return $this->hasMany(konstributor::class,'id_program_kerja','id_program_kerja');
    }
}
