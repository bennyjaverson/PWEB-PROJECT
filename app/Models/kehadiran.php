<?php

namespace App\Models;

use App\Enums\status_kehadiran;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class kehadiran extends Model
{
    protected $table = 'kehadirans';

    protected $primaryKey = 'id_kehadiran';

    protected $fillable = [
        'id_karyawan',
        'tanggal_kehadiran',
        'status_kehadiran',
    ];

    protected $attributes = [
        'status_kehadiran' => 'Alpha',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_kehadiran' => 'date',
            'status_kehadiran' => status_kehadiran::class,
        ];
    }

    public function karyawans(): BelongsTo
    {
        return $this->belongsTo(
            karyawan::class,
            'id_karyawan',
            'id_karyawan'
        );
    }
}
