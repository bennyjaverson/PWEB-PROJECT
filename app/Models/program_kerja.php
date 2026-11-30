<?php

namespace App\Models;

use App\Enums\status_progres;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

class program_kerja extends Model
{
    protected $primaryKey = 'id_program_kerja';
    protected $fillable = ['nama_program_kerja','deskripsi','tanggal_dimulai','tanggal_tenggat','id_penanggungjawab','progres'];
    protected $attributes =['status_progres'=>'Belum'];

    public function scopeDitugaskan($query, akun $akun)
    {
        return $query->where(function ($query) use ($akun) {
            $query->whereHas('penanggungjawab', fn ($query) => $query->where('id_akun', $akun->id_akun))
                ->orWhereHas('kontributors.karyawans', fn ($query) => $query->where('id_akun', $akun->id_akun));
        });
    }

    public function scopeUntuk($query, akun $akun)
    {
        return $akun->is_atasan ? $query : $query->ditugaskan($akun);
    }

    public static function katalogUntuk(akun $akun)
    {
        return static::with(['penanggungjawab.akuns', 'kontributors'])->untuk($akun)->get();
    }

    public function penanggungjawab(): BelongsTo{
        return $this->belongsTo(karyawan::class,'id_penanggungjawab','id_karyawan');
    }

    protected function casts(): array{
        return [
            'status_progres'=> status_progres::class
        ];
    }

    public function kontributors() : HasMany{
        return $this->hasMany(kontributor::class,'id_program_kerja','id_program_kerja');
    }

    public function laporans() : HasMany{
        return $this->hasMany(laporan::class,'id_program_kerja','id_program_kerja');
    }
}
