<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    public function index(){
        return view('auth.login');
    }

    public function login(Request $request){
        $credentials = $request->validate([
            'email' => ['required','email'],'password' => ['required','string']
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $akun = Auth::user();

            if($akun->is_atasan){
                return redirect()->route('dashboard.atasan');
            }

            return redirect('/dashboard/karyawan');
        }

        return back()->withErrors([
            'email' => 'email atau password anda salah',
        ]) -> onlyInput('email');
    }

    public function logout(Request $request){
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
