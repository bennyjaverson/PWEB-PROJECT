<?php

namespace App\Models;

use app\Enums\Status_kehadiran;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

class kehadiran extends Model
{
    protected $primaryKey = 'id_kehadiran';
    protected $fillable = ['id_karyawan','tanggal_kehadiran'];
    protected $attributes = ['status_kehadiran'=>'Alpha'];

    public function karyawans(): BelongsTo{
        return $this->belongsTo(karyawan::class,'id_karyawan','id_karyawan');
    }
    
    protected function casts(): array{
        return [
            'status_kehadiran'=> Status_kehadiran::class
        ];
    }
}
