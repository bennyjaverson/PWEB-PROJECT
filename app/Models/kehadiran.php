<?php

namespace App\Models;

use app\enums\status_kehadiran;
use Illuminate\Database\Eloquent\Model;

class kehadiran extends Model
{
    protected $table = 'id_kehadiran';
    protected $fillable = ['id_karyawan','tanggal_kehadiran'];
    protected $attributes = ['status_kehadiran'=>'Alpha'];

    public function karyawans(): BelongsTo{
        return $this->belongsTo(karyawan::class,'id_karyawan','id_karyawan');
    }
    
    protected function casts(): array{
        return [
            'Alpha'=>'boolean','status_kehadiran'=> status_kehadiran::class
        ];
    }
}
