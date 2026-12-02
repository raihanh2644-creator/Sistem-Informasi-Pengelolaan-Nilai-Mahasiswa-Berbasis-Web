@extends('layouts.admin')
@section('judul', 'Dashboard Admin')
@section('isi')
    <h1>Dashboard Admin</h1>
    <div class="sub">Selamat datang, {{ auth()->user()->username }}.</div>

    <div class="baris">
        @foreach ($jumlah as $label => $angka)
            <div class="kartu">
                <em>{{ $label }}</em>
                <strong>{{ $angka }}</strong>
            </div>
        @endforeach
    </div>
@endsection
