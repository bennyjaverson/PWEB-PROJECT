<?php

namespace App\Http\Controllers;

use App\Models\laporan;
use App\Models\program_kerja;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LaporanController extends Controller
{
    public function katalog(Request $request)
    {
        $laporans = laporan::untuk($request->user())
            ->with(['program_kerjas', 'pelapor.karyawans.akuns'])
            ->orderByDesc('tanggal_progres')->orderByDesc('id_laporan')->paginate(15);

        return view('laporan_report.laporan_report', compact('laporans'));
    }

    public function tambah(Request $request)
    {
        abort_unless($request->user()->karyawans, 403, 'Akun belum terhubung dengan karyawan.');
        $programKerjas = program_kerja::ditugaskan($request->user())->orderBy('nama_program_kerja')->get();

        return view('laporan_report.tambah', compact('programKerjas'));
    }

    public function simpan(Request $request)
    {
        $akun = $request->user();
        abort_unless($akun->karyawans, 403, 'Akun belum terhubung dengan karyawan.');
        $data = $request->validate([
            'id_program_kerja' => ['required', 'integer', Rule::in(program_kerja::ditugaskan($akun)->pluck('id_program_kerja')->all())],
            'tanggal_progres' => ['required', 'date_format:Y-m-d', 'before_or_equal:today'],
            'nilai_progres' => ['required', 'numeric', 'between:0,100'],
        ]);
        $laporan = laporan::simpanUntuk($akun, $data);

        return redirect()->route('laporan.show', $laporan)->with('sukses', 'Laporan berhasil ditambahkan.');
    }

    public function detail(Request $request, string $laporan)
    {
        $laporan = laporan::untuk($request->user())->with(['program_kerjas', 'pelapor.karyawans.akuns'])->findOrFail($laporan);

        return view('laporan_report.detail', compact('laporan'));
    }
}
