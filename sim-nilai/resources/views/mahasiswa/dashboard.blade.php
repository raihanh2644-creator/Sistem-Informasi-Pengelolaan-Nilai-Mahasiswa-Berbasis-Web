@extends('layouts.app')
@section('judul', 'Dashboard Mahasiswa')
@section('isi')
    <div class="kartu">
        <h2>Dashboard Mahasiswa</h2>
        <p>Selamat datang, {{ auth()->user()->mahasiswa->nama }}.</p>
    </div>
@endsection
