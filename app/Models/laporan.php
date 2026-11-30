<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;

class laporan extends Model
{
    protected $table = 'laporans';
    protected $primaryKey = 'id_laporan';
    protected $fillable = ['tanggal_progres', 'id_program_kerja', 'progres_by'];

    protected function casts(): array
    {
        return ['tanggal_progres' => 'date'];
    }

    public function scopeUntuk($query, akun $akun)
    {
        return $query->whereHas('program_kerjas', fn ($query) => $query->untuk($akun));
    }

    public static function simpanUntuk(akun $akun, array $data): self
    {
        return DB::transaction(function () use ($akun, $data) {
            $programKerja = program_kerja::ditugaskan($akun)->lockForUpdate()->findOrFail($data['id_program_kerja']);
            $karyawan = $akun->karyawans;
            abort_unless($karyawan, 403, 'Akun belum terhubung dengan karyawan.');
            $tanggalTerakhir = $programKerja->laporans()->orderByDesc('tanggal_progres')->first()?->tanggal_progres->format('Y-m-d');
            if ($tanggalTerakhir && $data['tanggal_progres'] < $tanggalTerakhir) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'tanggal_progres' => 'Tanggal tidak boleh mendahului laporan terakhir (' . $tanggalTerakhir . ').',
                ]);
            }
            $kontributor = kontributor::firstOrCreate([
                'id_program_kerja' => $programKerja->id_program_kerja,
                'id_karyawan' => $karyawan->id_karyawan,
            ]);
            $laporan = static::create([
                'id_program_kerja' => $programKerja->id_program_kerja,
                'tanggal_progres' => $data['tanggal_progres'],
                'progres_by' => $kontributor->id_kontributor,
            ]);

            // ponytail: skema hanya menyimpan progres terkini; riwayat nilai perlu kolom laporan baru.
            $nilaiProgres = (float) $data['nilai_progres'];
            $programKerja->progres = $nilaiProgres;
            $programKerja->status_progres = $nilaiProgres >= 100 ? 'Selesai' : ($nilaiProgres > 0 ? 'Sedang' : 'Belum');
            $programKerja->save();

            return $laporan;
        });
    }

    public function program_kerjas(): BelongsTo
    {
        return $this->belongsTo(program_kerja::class, 'id_program_kerja', 'id_program_kerja');
    }

    public function pelapor(): BelongsTo
    {
        return $this->belongsTo(kontributor::class, 'progres_by', 'id_kontributor');
    }
}
