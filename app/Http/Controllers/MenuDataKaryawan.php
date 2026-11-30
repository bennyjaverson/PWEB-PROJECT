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
        $akuns = akun::with('karyawans.divisis')->orderBy('nama_lengkap')->paginate(10);
        return view('karyawan.index', compact('akuns'));
    }

    public function create()
    {
        $divisis = divisi::orderBy('nama_divisi')->get();

        return view('karyawan.tambah', compact('divisis'));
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

    public function edit($id)
{
    $akun = akun::with('karyawans.divisis')
        ->findOrFail($id);

    $divisis = divisi::orderBy('nama_divisi')->get();

    return view('karyawan.edit', compact('akun', 'divisis'));
}

public function update(Request $request, $id)
{
    $akun = akun::with('karyawans')->findOrFail($id);

    $validated = $request->validate([
        'nama_lengkap' => ['required', 'string', 'max:255'],
        'email' => [
            'required',
            'email',
            Rule::unique('akuns', 'email')->ignore($akun->id_akun, 'id_akun'),
        ],
        'noHP' => [
            'required',
            'string',
            'max:15',
            Rule::unique('akuns', 'noHP')->ignore($akun->id_akun, 'id_akun'),
        ],
        'password' => ['nullable', 'string', 'min:8', 'confirmed'],
    ]);

    if (!$akun->is_atasan) {
        if (!$akun->karyawans) {
            abort(404, 'Data karyawan tidak ditemukan.');
        }

        $validatedKaryawan = $request->validate([
            'NIK' => [
                'required',
                'string',
                'max:18',
                Rule::unique('karyawans', 'NIK')->ignore(
                    $akun->karyawans->id_karyawan,
                    'id_karyawan'
                ),
            ],
            'id_divisi' => ['required', 'exists:divisis,id_divisi'],
        ]);

        $validated = array_merge($validated, $validatedKaryawan);
    }

    DB::transaction(function () use ($akun, $validated) {
        $akun->nama_lengkap = $validated['nama_lengkap'];
        $akun->email = $validated['email'];
        $akun->noHP = $validated['noHP'];

        if (!empty($validated['password'])) {
            $akun->password_akun = $validated['password'];
        }

        $akun->save();

        if (!$akun->is_atasan) {
            $akun->karyawans()->update([
                'NIK' => $validated['NIK'],
                'id_divisi' => $validated['id_divisi'],
            ]);
        }
    });

    return redirect()
        ->route('karyawan.index')
        ->with('success', 'Data akun berhasil diperbarui.');
}
}
