<?php

namespace App\Http\Controllers;

use App\Models\kontributor;
use App\Models\laporan;
use App\Models\program_kerja;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class LaporanController extends Controller
{
    public function katalog(Request $request)
    {
        $akun = $request->user();

        $query = laporan::with([
            'program_kerjas',
            'pelapor.karyawans.akuns',
        ]);

        if (!$akun->is_atasan) {
            $karyawan = $akun->karyawans;
            abort_unless($karyawan, 403);

            $query->whereHas('program_kerjas', function ($program) use ($karyawan) {
                $program->where(function ($query) use ($karyawan) {
                    $query->where('id_penanggungjawab', $karyawan->id_karyawan)
                        ->orWhereHas('kontributors', function ($query) use ($karyawan) {
                            $query->where('id_karyawan', $karyawan->id_karyawan);
                        });
                });
            });
        }

        $laporans = $query->orderByDesc('tanggal_progres')
            ->orderByDesc('id_laporan')
            ->paginate(15);

        return view('laporan_report.laporan_report', compact('laporans'));
    }

    public function tambah(Request $request)
    {
        $karyawan = $request->user()->karyawans;
        abort_unless($karyawan, 403);

        $programKerjas = program_kerja::where(function ($query) use ($karyawan) {
            $query->where('id_penanggungjawab', $karyawan->id_karyawan)
                ->orWhereHas('kontributors', function ($query) use ($karyawan) {
                    $query->where('id_karyawan', $karyawan->id_karyawan);
                });
        })->get();

        return view('laporan_report.tambah', compact('programKerjas'));
    }

    public function simpan(Request $request)
    {
        $karyawan = $request->user()->karyawans;
        abort_unless($karyawan, 403);

        $data = $request->validate([
            'id_program_kerja' => 'required|integer|exists:program_kerjas,id_program_kerja',
            'tanggal_progres' => 'required|date_format:Y-m-d|before_or_equal:today',
            'nilai_progres' => 'required|numeric|between:0,100',
            'catatan' => 'required|string',
        ]);

        $laporan = DB::transaction(function () use ($karyawan, $data) {
            $program = program_kerja::lockForUpdate()
                ->findOrFail($data['id_program_kerja']);

            $anggota = $program->kontributors()
                ->where('id_karyawan', $karyawan->id_karyawan)
                ->exists();

            $penanggungjawab = $program->id_penanggungjawab == $karyawan->id_karyawan;

            abort_unless($anggota || $penanggungjawab, 403);

            $tanggalTerakhir = $program->laporans()->max('tanggal_progres');

            if ($tanggalTerakhir && $data['tanggal_progres'] < $tanggalTerakhir) {
                throw ValidationException::withMessages([
                    'tanggal_progres' => 'Tanggal tidak boleh mendahului laporan terakhir.',
                ]);
            }

            $kontributor = kontributor::firstOrCreate([
                'id_program_kerja' => $program->id_program_kerja,
                'id_karyawan' => $karyawan->id_karyawan,
            ]);

            $laporan = laporan::create([
                'tanggal_progres' => $data['tanggal_progres'],
                'id_program_kerja' => $program->id_program_kerja,
                'progres_by' => $kontributor->id_kontributor,
                'catatan' => $data['catatan'],
            ]);

            $program->progres = $data['nilai_progres'];
            $program->status_progres = 'Belum';

            if ($program->progres >= 100) {
                $program->status_progres = 'Selesai';
            } elseif ($program->progres > 0) {
                $program->status_progres = 'Sedang';
            }

            $program->save();

            return $laporan;
        });

        return redirect()->route('laporan.show', $laporan)
            ->with('sukses', 'Laporan berhasil ditambahkan.');
    }

    public function detail(Request $request, $laporan)
    {
        $laporan = laporan::with([
            'program_kerjas',
            'pelapor.karyawans.akuns',
        ])->findOrFail($laporan);

        if (!$request->user()->is_atasan) {
            $karyawan = $request->user()->karyawans;
            abort_unless($karyawan, 403);

            $program = $laporan->program_kerjas;

            $anggota = $program->kontributors()
                ->where('id_karyawan', $karyawan->id_karyawan)
                ->exists();

            $penanggungjawab = $program->id_penanggungjawab == $karyawan->id_karyawan;

            abort_unless($anggota || $penanggungjawab, 403);
        }

        return view('laporan_report.detail', compact('laporan'));
    }
}
