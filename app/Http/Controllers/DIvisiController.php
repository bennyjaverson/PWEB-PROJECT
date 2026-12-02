<?php

namespace App\Http\Controllers;

use App\Models\divisi;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DivisiController extends Controller
{
    public function index()
    {
        $divisis = divisi::withCount('karyawans')
            ->orderBy('nama_divisi')
            ->get();

        return view('divisi.index', compact('divisis'));
    }

    public function create()
    {
        return view('divisi.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_divisi' => ['required', 'string', 'max:100', 'unique:divisis,nama_divisi'],
        ]);

        divisi::create($validated);

        return redirect()
            ->route('divisi.index')
            ->with('success', 'Divisi berhasil ditambahkan.');
    }

    public function show(divisi $divisi)
    {
        $divisi->load('karyawans.akuns');

        return view('divisi.show', compact('divisi'));
    }

    public function edit(divisi $divisi)
    {
        return view('divisi.edit', compact('divisi'));
    }

    public function update(Request $request, divisi $divisi)
    {
        $validated = $request->validate([
            'nama_divisi' => [
                'required',
                'string',
                'max:100',
                Rule::unique('divisis', 'nama_divisi')->ignore($divisi->id_divisi, 'id_divisi'),
            ],
        ]);

        $divisi->update($validated);

        return redirect()
            ->route('divisi.index')
            ->with('success', 'Data divisi berhasil diperbarui.');
    }

    public function destroy(divisi $divisi)
    {
        if ($divisi->karyawans()->exists()) {
            return redirect()
                ->route('divisi.index')
                ->with('error', 'Divisi tidak bisa dihapus karena masih memiliki karyawan.');
        }

        $divisi->delete();

        return redirect()
            ->route('divisi.index')
            ->with('success', 'Divisi berhasil dihapus.');
    }
}