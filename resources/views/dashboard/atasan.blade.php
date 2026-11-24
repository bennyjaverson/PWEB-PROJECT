@extends('layouts.dashboard')

@section('title', 'Dashboard Atasan')

@section('content')

    <h1>Dashboard Atasan</h1>

    <p>Selamat datang, {{ Auth::user()->nama_lengkap }}!</p>

@endsection