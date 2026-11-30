<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;

class karyawan extends Model
{
    protected $primaryKey = 'id_karyawan';
    protected $fillable = ['id_akun','id_divisi','NIK'];

    public static function pilihanProgramKerja()
    {
        return static::with('akuns')->whereHas('akuns')->get();
    }

    public function akuns() : BelongsTo{
        return $this->belongsTo(akun::class,'id_akun','id_akun');
    }

    public function divisis() : BelongsTo{
        return $this->belongsTo(divisi::class,'id_divisi','id_divisi');
    }

    public function kehadirans() : HasMany{
        return $this->hasMany(kehadiran::class,'id_karyawan','id_karyawan');
    }

    public function kontributors() : HasMany{
        return $this->hasMany(kontributor::class,'id_karyawan','id_karyawan');
    }

    public function program_kerjas() : HasMany{
        return $this->hasMany(program_kerja::class,'id_penanggungjawab','id_karyawan');
    }
}
