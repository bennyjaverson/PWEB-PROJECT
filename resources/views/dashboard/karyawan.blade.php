@extends('layouts.dashboard')

@section('title', 'Dashboard Karyawan')

@section('content')

    <h1>Dashboard Karyawan</h1>

    <p>Selamat datang, {{ Auth::user()->nama_lengkap }}!</p>

@endsection