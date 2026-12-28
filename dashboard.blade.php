@extends('layouts.app')
@section('judul', 'Dashboard Petugas')
@section('isi')
<h1>Dashboard Petugas</h1>
<p class="muted">Ringkasan kegiatan Bank Sampah Digital.</p>
<div class="grid">
    <div class="stat"><span class="muted">Nasabah</span><b>{{ $jumlahNasabah }}</b></div>
    <div class="stat"><span class="muted">Jemput menunggu</span><b class="{{ $jemputMenunggu ? 'late' : '' }}">{{ $jemputMenunggu }}</b><a href="{{ route('petugas.jemput.index') }}">Jadwalkan →</a></div>
    <div class="stat"><span class="muted">Penarikan menunggu</span><b class="{{ $penarikanMenunggu ? 'late' : '' }}">{{ $penarikanMenunggu }}</b><a href="{{ route('petugas.penarikan.index') }}">Proses →</a></div>
    <div class="stat"><span class="muted">Sampah terkumpul</span><b>{{ \App\Support\Format::kg($totalKg) }}</b></div>
</div>
<p><a class="btn" href="{{ route('petugas.setoran.create') }}">+ Catat setoran</a></p>
<div class="card">
    <h2>Sampah terkumpul per kelompok</h2>
    @php $maks = max(1, (float) $perKelompok->max()); @endphp
    @forelse ($perKelompok as $kel => $kg)
    <div class="kat"><span>{{ $kel }}</span><div class="bar"><i style="width:{{ round($kg / $maks * 100) }}%"></i></div><b>{{ \App\Support\Format::kg($kg) }}</b></div>
    @empty<p class="muted">Belum ada setoran.</p>@endforelse
    <p class="muted">Total nilai yang sudah dikreditkan ke nasabah: <b>{{ \App\Support\Format::rp($totalNilai) }}</b></p>
</div>
@endsection
