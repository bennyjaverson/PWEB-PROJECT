<?php

namespace App\Http\Controllers;

use App\Models\kehadiran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class KehadiranController extends Controller
{
    // Halaman presensi anggota
    public function index()
    {
        $akun = Auth::user();
        $karyawan = $akun->karyawans;

        abort_unless($karyawan, 403, 'Data karyawan tidak ditemukan.');

        $riwayat = kehadiran::where(
            'id_karyawan',
            $karyawan->id_karyawan
        )
            ->orderBy('tanggal_kehadiran', 'desc')
            ->get();

        $presensiHariIni = kehadiran::where(
            'id_karyawan',
            $karyawan->id_karyawan
        )
            ->whereDate('tanggal_kehadiran', today())
            ->first();

        return view('kehadiran.index', compact(
            'riwayat',
            'presensiHariIni'
        ));
    }

    // Menyimpan presensi anggota
    public function store()
    {
        $akun = Auth::user();
        $karyawan = $akun->karyawans;

        abort_unless($karyawan, 403, 'Data karyawan tidak ditemukan.');

        $sudahPresensi = kehadiran::where(
            'id_karyawan',
            $karyawan->id_karyawan
        )
            ->whereDate('tanggal_kehadiran', today())
            ->exists();

        if ($sudahPresensi) {
            return back()->with(
                'error',
                'Kamu sudah melakukan presensi hari ini.'
            );
        }

        kehadiran::create([
            'id_karyawan' => $karyawan->id_karyawan,
            'tanggal_kehadiran' => today(),
            'status_kehadiran' => 'Hadir',
        ]);

        return redirect()
            ->route('kehadiran.index')
            ->with('success', 'Presensi berhasil dicatat!');
    }

    // Halaman pengelolaan kehadiran Atasan
    public function kelola()
    {
        abort_unless(Auth::user()->is_atasan, 403);

        $kehadirans = kehadiran::with([
            'karyawans.akuns',
            'karyawans.divisis'
        ])
            ->orderBy('tanggal_kehadiran', 'desc')
            ->get();

        $total = $kehadirans->count();
        $hadir = $kehadirans->where('status_kehadiran', 'Hadir')->count();
        $sakit = $kehadirans->where('status_kehadiran', 'Sakit')->count();
        $izin = $kehadirans->where('status_kehadiran', 'Izin')->count();
        $alpha = $kehadirans->where('status_kehadiran', 'Alpha')->count();

        return view('kehadiran.kelola', compact(
            'kehadirans',
            'total',
            'hadir',
            'sakit',
            'izin',
            'alpha'
        ));
    }

    // Mengubah status kehadiran oleh Atasan
    public function update(Request $request, $id)
    {
        abort_unless(Auth::user()->is_atasan, 403);

        $request->validate([
            'status_kehadiran' => [
                'required',
                Rule::in(['Hadir', 'Sakit', 'Izin', 'Alpha'])
            ]
        ]);

        $kehadiran = kehadiran::findOrFail($id);

        $kehadiran->update([
            'status_kehadiran' => $request->status_kehadiran
        ]);

        return redirect()
            ->route('kehadiran.kelola')
            ->with('success', 'Status kehadiran berhasil diperbarui!');
    }
}
