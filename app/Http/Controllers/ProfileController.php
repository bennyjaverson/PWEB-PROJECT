<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function index()
    {
        $akun = Auth::user()->load('karyawans.divisis');

        return view('profile.index', compact('akun'));
    }
}
