@extends('layouts.app')
@section('judul', 'Dashboard Dosen')
@section('isi')
@php $kelasAwal = $kelas->first(); @endphp
<main style="max-width:1400px;margin:auto">
    <header class="hero-peran"><h1>Dashboard Dosen</h1><p>Selamat datang, {{ $dosen->nama }}. Pilih ringkasan atau kelas untuk mengelola aktivitas perkuliahan.</p></header>
    <div class="grid-peran">
        @foreach([
            ['Kelas Diampu',$kelas->count(),'#kelas-ampu'],
            ['Mahasiswa Terdaftar',$totalPeserta,$kelasAwal ? route('dosen.kelas.show',$kelasAwal).'#nilai' : '#kelas-ampu'],
            ['Nilai Tersimpan',$nilaiTerisi,$kelasAwal ? route('dosen.kelas.show',$kelasAwal).'#nilai' : '#kelas-ampu'],
            ['Catatan Absensi',$jumlahAbsensi,$kelasAwal ? route('dosen.kelas.show',$kelasAwal).'#absensi' : '#kelas-ampu'],
        ] as [$label,$angka,$tujuan])
            <a class="kartu kartu-peran" href="{{ $tujuan }}"><span>{{ $label }} · buka data ↗</span><strong>{{ $angka }}</strong></a>
        @endforeach
    </div>
    <div class="tabs-peran"><a href="#kelas-ampu">Kelas</a>@if($kelasAwal)<a href="{{ route('dosen.kelas.show',$kelasAwal) }}#nilai">Nilai &amp; rekap</a><a href="{{ route('dosen.kelas.show',$kelasAwal) }}#absensi">Absensi</a><a href="{{ route('dosen.kelas.show',$kelasAwal) }}#pengumuman">Pengumuman</a>@endif</div>
    <section id="kelas-ampu" class="kartu"><h2 style="margin-top:0">Daftar Kelas yang Diampu</h2><p class="sub">Klik nama mata kuliah atau tombol kelola untuk membuka tabel nilai, absensi, dan pengumuman kelas.</p>
        <div style="overflow-x:auto"><table><thead><tr><th>Mata Kuliah</th><th>Kelas</th><th>Semester</th><th>Jadwal</th><th>Ruangan</th><th>Peserta</th><th></th></tr></thead><tbody>
        @forelse($kelas as $k)<tr class="baris-dosen"><td><a class="tautan-baris" href="{{ route('dosen.kelas.show',$k) }}">{{ $k->mataKuliah->kode }} · {{ $k->mataKuliah->nama }}</a></td><td>{{ $k->nama_kelas }}</td><td>{{ $k->semester->tahun_ajaran }} {{ ucfirst($k->semester->periode) }}</td><td>{{ $k->hari }}, {{ substr($k->jam_mulai,0,5) }}–{{ substr($k->jam_selesai,0,5) }}</td><td>{{ $k->ruangan }}</td><td>{{ $k->mahasiswa_count }}</td><td><a class="tombol" href="{{ route('dosen.kelas.show',$k) }}">Buka kelas</a></td></tr>
        @empty<tr><td colspan="7" class="kosong">Belum ada kelas yang ditugaskan.</td></tr>@endforelse
        </tbody></table></div>
    </section>
</main>
@endsection
