<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\Krs;
use App\Models\Pengumuman;

class DashboardController extends Controller
{
    public function index()
    {
        $dosen = auth()->user()->dosen;
        $kelas = $dosen->kelas()->with(['mataKuliah', 'semester'])
            ->withCount('mahasiswa')->orderBy('hari')->orderBy('jam_mulai')->get();
        $totalPeserta = $kelas->sum('mahasiswa_count');
        $nilaiTerisi = Krs::whereHas('kelas', fn ($q) => $q->where('dosen_id', $dosen->id))->whereHas('nilai')->count();
        $jumlahAbsensi = Absensi::whereHas('kelas', fn ($q) => $q->where('dosen_id', $dosen->id))->count();
        $jumlahPengumuman = Pengumuman::whereHas('kelas', fn ($q) => $q->where('dosen_id', $dosen->id))->count();

        return view('dosen.dashboard', compact('dosen', 'kelas', 'totalPeserta', 'nilaiTerisi', 'jumlahAbsensi', 'jumlahPengumuman'));
    }
}
