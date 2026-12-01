<?php

namespace App\Http\Controllers;
use App\Models\akun;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function index()
    {
        $akun = akun::with('karyawans.divisis')->findOrFail(Auth::id());

        return view('profile.index', compact('akun'));
    }
}
