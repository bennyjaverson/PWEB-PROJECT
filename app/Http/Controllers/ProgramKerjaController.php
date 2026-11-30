<?php

namespace App\Http\Controllers;

use App\Models\karyawan;
use App\Models\program_kerja;
use Illuminate\Http\Request;

class ProgramKerjaController extends Controller
{
    public function katalog(Request $request)
    {
        $akun = $request->user();
        $karyawan = $akun->karyawans;
        $programKerjas = program_kerja::katalogUntuk($akun);

        return view('program_kerja.katalog', compact('programKerjas', 'karyawan'));
    }

    public function tambah(Request $request)
    {
        abort_unless($request->user()->is_atasan, 403);
        $karyawans = karyawan::pilihanProgramKerja();

        return view('program_kerja.tambah', compact('karyawans'));
    }

    public function simpan(Request $request)
    {
        abort_unless($request->user()->is_atasan, 403);
        $data = $request->validate([
            'nama_program_kerja' => ['required', 'string', 'max:255'],
            'deskripsi' => ['required', 'string'],
            'tanggal_dimulai' => ['required', 'date_format:Y-m-d'],
            'tanggal_tenggat' => ['required', 'date_format:Y-m-d', 'after_or_equal:tanggal_dimulai'],
            'id_penanggungjawab' => ['required', 'integer', 'exists:karyawans,id_karyawan'],
        ]);
        program_kerja::create($data + ['progres' => 0]);

        return redirect()->route('program_kerja.katalog')->with('sukses', 'Program kerja berhasil ditambahkan.');
    }

    public function ubah(Request $request, program_kerja $programKerja)
    {
        abort_unless($request->user()->is_atasan, 403);
        $karyawans = karyawan::pilihanProgramKerja();

        return view('program_kerja.ubah', compact('programKerja', 'karyawans'));
    }

    public function perbarui(Request $request, program_kerja $programKerja)
    {
        abort_unless($request->user()->is_atasan, 403);
        $data = $request->validate([
            'nama_program_kerja' => ['required', 'string', 'max:255'],
            'deskripsi' => ['required', 'string'],
            'tanggal_dimulai' => ['required', 'date_format:Y-m-d'],
            'tanggal_tenggat' => ['required', 'date_format:Y-m-d', 'after_or_equal:tanggal_dimulai'],
            'id_penanggungjawab' => ['required', 'integer', 'exists:karyawans,id_karyawan'],
        ]);
        $programKerja->update($data);

        return redirect()->route('program_kerja.katalog')->with('sukses', 'Program kerja berhasil diubah.');
    }
}
