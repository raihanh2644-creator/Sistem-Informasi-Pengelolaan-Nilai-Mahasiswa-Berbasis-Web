<?php

use App\Http\Controllers\Admin\DosenController;
use App\Http\Controllers\Admin\MahasiswaController;
use App\Http\Controllers\Admin\MataKuliahController;
use App\Http\Controllers\AuthController;
use App\Models\Dosen;
use App\Models\Kelas;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => auth()->check()
    ? redirect()->route('dashboard')
    : redirect()->route('login'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.proses');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Mengarahkan pengguna ke dashboard sesuai perannya
    Route::get('/dashboard', fn () => redirect()->route(auth()->user()->peran . '.dashboard'))
        ->name('dashboard');
});

Route::middleware(['auth', 'peran:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', fn () => view('admin.dashboard', [
        'jumlah' => [
            'Mahasiswa'   => Mahasiswa::count(),
            'Dosen'       => Dosen::count(),
            'Mata Kuliah' => MataKuliah::count(),
            'Kelas'       => Kelas::count(),
        ],
    ]))->name('dashboard');

    // CRUD Data Mahasiswa
    Route::post('mahasiswa/{mahasiswa}/reset-password', [MahasiswaController::class, 'resetPassword'])
        ->name('mahasiswa.reset-password');
    Route::resource('mahasiswa', MahasiswaController::class)
        ->except('show')
        ->parameters(['mahasiswa' => 'mahasiswa']);

    // CRUD Data Dosen
    Route::post('dosen/{dosen}/reset-password', [DosenController::class, 'resetPassword'])
        ->name('dosen.reset-password');
    Route::resource('dosen', DosenController::class)
        ->except('show')
        ->parameters(['dosen' => 'dosen']);

    // CRUD Mata Kuliah
    Route::resource('mata-kuliah', MataKuliahController::class)
        ->except('show')
        ->parameters(['mata-kuliah' => 'mata_kuliah']);
});

Route::middleware(['auth', 'peran:dosen'])->prefix('dosen')->name('dosen.')->group(function () {
    Route::get('/', fn () => view('dosen.dashboard'))->name('dashboard');
});

Route::middleware(['auth', 'peran:mahasiswa'])->prefix('mahasiswa')->name('mahasiswa.')->group(function () {
    Route::get('/', fn () => view('mahasiswa.dashboard'))->name('dashboard');
});
