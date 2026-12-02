<?php

namespace App\Http\Controllers;

use App\Models\kehadiran;
use App\Models\laporan;
use App\Models\program_kerja;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function atasan()
    {
        $jumlahBelum = program_kerja::where(
            'status_progres','Belum'
        )->count();

        $jumlahSedang = program_kerja::where(
            'status_progres','Sedang'
        )->count();

        $jumlahHadir = kehadiran::whereDate(
            'tanggal_kehadiran',today()
        )
            ->where('status_kehadiran', 'Hadir')
            ->distinct()
            ->count('id_karyawan');

        $karyawanTeratas = DB::table('laporans')
            ->join(
                'kontributors','laporans.progres_by','=','kontributors.id_kontributor'
            )
            ->join(
                'karyawans','kontributors.id_karyawan','=','karyawans.id_karyawan'
            )
            ->join(
                'akuns','karyawans.id_akun','=','akuns.id_akun'
            )
            ->select(
                'karyawans.id_karyawan','karyawans.NIK','akuns.nama_lengkap',
                DB::raw('COUNT(laporans.id_laporan) as jumlah_laporan')
            )
            ->whereMonth('laporans.tanggal_progres', now()->month)
            ->whereYear('laporans.tanggal_progres', now()->year)
            ->groupBy(
                'karyawans.id_karyawan','karyawans.NIK','akuns.nama_lengkap'
            )
            ->orderByDesc('jumlah_laporan')
            ->limit(3)
            ->get();

        return view('dashboard.atasan', compact(
            'jumlahBelum','jumlahSedang','jumlahHadir','karyawanTeratas'
        ));
    }

    public function karyawan(Request $request)
    {
        $akun = $request->user();
        $karyawan = $akun->karyawans;

        $programBelumSelesai = collect();
        $laporanTerbaru = null;

        if ($karyawan) {
            $programBelumSelesai = program_kerja::with([
                'penanggungjawab.akuns'
            ])
                ->whereIn('status_progres', ['Belum', 'Sedang'])
                ->where(function ($query) use ($karyawan) {
                    $query->where(
                        'id_penanggungjawab',
                        $karyawan->id_karyawan
                    )
                    ->orWhereHas('kontributors', function ($query) use ($karyawan) {
                        $query->where(
                            'id_karyawan',
                            $karyawan->id_karyawan
                        );
                    });
                })
                ->orderBy('tanggal_tenggat')
                ->get();

            $laporanTerbaru = laporan::with('program_kerjas')
                ->whereHas('pelapor', function ($query) use ($karyawan) {
                    $query->where(
                        'id_karyawan',
                        $karyawan->id_karyawan
                    );
                })
                ->orderByDesc('tanggal_progres')
                ->orderByDesc('id_laporan')
                ->first();
        }

        return view('dashboard.karyawan', compact(
            'programBelumSelesai',
            'laporanTerbaru',
            'karyawan'
        ));
    }
}
