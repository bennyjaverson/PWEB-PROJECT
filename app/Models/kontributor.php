<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class kontributor extends Model
{
    protected $primaryKey ='id_kontributor';
    protected $fillable = ['id_karyawan','id_program_kerja'];

    public function karyawans(): BelongsTo{
        return $this->belongsTo(karyawan::class,'id_karyawan','id_karyawan');
    }

    public function program_kerjas(): BelongsTo{
        return $this->belongsTo(program_kerja::class,'id_program_kerja','id_program_kerja');
    }

    public function laporans(): Builder{
        return laporan::where('progres_by', $this->id_karyawan)
            ->where('id_program_kerja', $this->id_program_kerja);
    }
}
