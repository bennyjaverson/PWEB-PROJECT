<?php

namespace App\Http\Controllers;

use App\Models\divisi;
use App\Models\akun;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Http\Request;

class MenuDataKaryawan extends Controller
{
    public function index(){
        $akuns = akun::with('karyawan.divisis')->orderBy('nama_lengkap')->paginate(10);
        return view('karyawan.index', compact('akuns'));
    }

    public function create()
    {
        $divisis = divisi::orderBy('nama_divisi')->get();

        return view('karyawan.create', compact('divisis'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:akuns,email'],
            'noHP' => ['required', 'string', 'max:15', 'unique:akuns,noHP'],
            'role' => ['required', Rule::in(['atasan', 'karyawan'])],
            'password' => ['required', 'string', 'min:8', 'confirmed'],

            'NIK' => ['required_if:role,karyawan', 'nullable', 'string', 'max:18', 'unique:karyawans,NIK'],
            'id_divisi' => ['required_if:role,karyawan', 'nullable', 'exists:divisis,id_divisi'],
        ]);

        DB::transaction(function () use ($validated) {

            $isAtasan = $validated['role'] === 'atasan';

            $akun = akun::create([
                'nama_lengkap' => $validated['nama_lengkap'],
                'email' => $validated['email'],
                'noHP' => $validated['noHP'],
                'is_atasan' => $isAtasan,
                'password_akun' => $validated['password'],
            ]);

            if (!$isAtasan) {
                $akun->karyawans()->create([
                    'NIK' => $validated['NIK'],
                    'id_divisi' => $validated['id_divisi'],
                ]);
            }
        });

        return redirect()
            ->route('karyawan.index')
            ->with('success', 'Data akun berhasil ditambahkan.');
    }
}
