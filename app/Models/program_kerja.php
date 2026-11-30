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

    public static function katalogUntuk(akun $akun)
    {
        $query = static::with(['penanggungjawab.akuns', 'kontributors']);

        if (!$akun->is_atasan) {
            $query->where(function ($query) use ($akun) {
                $query->whereHas('penanggungjawab', function ($query) use ($akun) {
                    $query->where('id_akun', $akun->id_akun);
                })->orWhereHas('kontributors.karyawans', function ($query) use ($akun) {
                    $query->where('id_akun', $akun->id_akun);
                });
            });
        }

        return $query->get();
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
