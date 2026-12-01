@extends('layouts.app')
@section('judul', 'Dashboard Admin')
@section('isi')
    <div class="kartu">
        <h2>Dashboard Admin</h2>
        <p>Selamat datang, {{ auth()->user()->username }}.</p>
    </div>
@endsection
