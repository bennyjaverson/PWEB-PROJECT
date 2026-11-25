<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class laporan extends Model
{
    protected $table = 'laporans';
    protected $primaryKey = 'id_laporan';
    protected $fillable = ['tanggal_progres','id_program_kerja','progres_by'];

    public function program_kerjas() : BelongsTo{
        return $this->belongsTo(program_kerja::class,'id_program_kerja','id_program_kerja');
    }

    public function kontributors() : BelongsTo{
        return $this->belongsTo(kontributor::class,'progres_by','id_kontributor');
    }
}
