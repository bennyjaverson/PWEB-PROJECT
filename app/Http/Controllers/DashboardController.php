<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function atasan()
    {
        return view('dashboard.atasan');
    }

    public function karyawan()
    {
        return view('dashboard.karyawan');
    }
}