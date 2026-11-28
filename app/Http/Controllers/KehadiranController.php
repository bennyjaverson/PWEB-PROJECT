<?php

namespace App\Http\Controllers;

use App\Models\kehadiran;
use Illuminate\Http\Request;

class KehadiranController extends Controller
{
        public function index()
    {
        $karyawan = \App\Models\karyawan::find(1);

        if (!$karyawan) {
            abort(404, 'Data karyawan pengujian tidak ditemukan.');
        }

        $kehadirans = \App\Models\kehadiran::where(
            'id_karyawan',
            $karyawan->id_karyawan
        )
        ->orderBy('tanggal_kehadiran', 'desc')
        ->get();

        return view('kehadiran.index', compact(
            'karyawan',
            'kehadirans'
        ));
    }
}
