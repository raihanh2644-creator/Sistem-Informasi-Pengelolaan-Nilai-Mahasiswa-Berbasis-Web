@extends('layouts.app')
@section('judul', 'Dashboard Dosen')
@section('isi')
    <div class="kartu">
        <h2>Dashboard Dosen</h2>
        <p>Selamat datang, {{ auth()->user()->dosen->nama }}.</p>
    </div>
@endsection
