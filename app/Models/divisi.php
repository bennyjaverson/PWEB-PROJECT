<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;

class divisi extends Model
{
    protected $primaryKey = 'id_divisi';
    protected $fillable = ['nama_divisi'];

    public function karyawans(): HasMany{
        return $this->hasMany(karyawan::class,'id_divisi','id_divisi');
    }
}
