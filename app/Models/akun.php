<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Akun extends Authenticatable
{
    protected $primaryKey = 'id_akun';
    protected $fillable = ['nama_lengkap','email','noHP','is_atasan'];
    protected $hidden = ['password_akun'];

    protected function casts(): array{
        return ['is_atasan'=>'boolean'];
    }

    public function getAuthPasswordName(): string{
        return'password_akun';
    }
    
    public function karyawans(): HasOne{
        return $this->hasOne(karyawan::class,'id_akun','id_akun');
    }

}
