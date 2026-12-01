<?php

namespace App\Http\Controllers;

use App\Models\kontributor;
use App\Models\karyawan;
use App\Models\program_kerja;
use App\Models\laporan;
use App\Enums\Status_progres;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class KontributorController extends Controller
{
    // Menampilkan daftar kontributor untuk Pimpinan
    public function index()
    {
        abort_unless(Auth::user()->is_atasan, 403);

        $kontributors = kontributor::with([
            'karyawans.akuns',
            'program_kerjas'
        ])->get();

        $karyawans = karyawan::with('akuns')->get();

        $programKerjas = program_kerja::all();

        return view('kontributor.index', compact(
            'kontributors',
            'karyawans',
            'programKerjas'
        ));
    }

    // Menambahkan kontributor ke program kerja
    public function store(Request $request)
    {
        abort_unless(Auth::user()->is_atasan, 403);

        $request->validate([
            'id_karyawan' => [
                'required',
                'exists:karyawans,id_karyawan'
            ],
            'id_program_kerja' => [
                'required',
                'exists:program_kerjas,id_program_kerja',
                Rule::unique('kontributors')->where(
                    fn ($query) => $query
                        ->where('id_karyawan', $request->id_karyawan)
                )
            ]
        ]);

        kontributor::create([
            'id_karyawan' => $request->id_karyawan,
            'id_program_kerja' => $request->id_program_kerja,
        ]);

        return redirect()
            ->route('kontributor.index')
            ->with('success', 'Kontributor berhasil ditambahkan!');
    }

    // Menghapus kontributor dari program kerja
    public function destroy($id)
    {
        abort_unless(Auth::user()->is_atasan, 403);

        $kontributor = kontributor::findOrFail($id);

        // Tidak menghapus kontributor yang sudah memiliki laporan
        if ($kontributor->laporans()->exists()) {
            return back()->with(
                'error',
                'Kontributor tidak dapat dihapus karena sudah memiliki riwayat progres.'
            );
        }

        $kontributor->delete();

        return redirect()
            ->route('kontributor.index')
            ->with('success', 'Kontributor berhasil dihapus!');
    }

    // Menampilkan program kerja milik Anggota
    public function anggota()
    {
        $akun = Auth::user();

        abort_if($akun->is_atasan, 403);

        $karyawan = $akun->karyawans;

        abort_unless($karyawan, 403, 'Data anggota tidak ditemukan.');

        $kontributors = kontributor::with([
            'program_kerjas.penanggungjawab.akuns',
            'laporans'
        ])
            ->where('id_karyawan', $karyawan->id_karyawan)
            ->get();

        return view('kontributor.anggota', compact(
            'kontributors'
        ));
    }

    // Memperbarui progres program kerja oleh Anggota
    public function updateProgres(Request $request, $id)
    {
        $akun = Auth::user();

        abort_if($akun->is_atasan, 403);

        $karyawan = $akun->karyawans;

        abort_unless($karyawan, 403);

        $kontributor = kontributor::where(
            'id_kontributor',
            $id
        )
            ->where('id_karyawan', $karyawan->id_karyawan)
            ->firstOrFail();

        $statusValid = array_map(
            fn ($case) => $case->value,
            Status_progres::cases()
        );

        $request->validate([
            'status_progres' => [
                'required',
                Rule::in($statusValid)
            ]
        ]);

        $kontributor->program_kerjas->update([
            'status_progres' => $request->status_progres
        ]);

        // Mencatat riwayat pembaruan progres
        laporan::create([
            'tanggal_progres' => today(),
            'id_program_kerja' => $kontributor->id_program_kerja,
            'progres_by' => $kontributor->id_kontributor,
        ]);

        return redirect()
            ->route('kontributor.anggota')
            ->with('success', 'Progres program kerja berhasil diperbarui!');
    }
}
