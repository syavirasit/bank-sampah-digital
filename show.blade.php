@extends('layouts.app')
@section('judul', 'Setoran #'.$setoran->id)
@section('isi')
<h1>Setoran #{{ $setoran->id }}</h1>
<p class="muted">{{ $setoran->user->name }} · {{ $setoran->tanggal->translatedFormat('l, d F Y') }} · dicatat oleh {{ $setoran->petugas?->name ?? '-' }}</p>
<div class="card" style="overflow-x:auto"><table>
    <tr><th>Jenis sampah</th><th>Berat</th><th>Harga/kg</th><th>Subtotal</th></tr>
    @foreach ($setoran->detail as $d)
    <tr><td>{{ $d->kategori->nama }}<br><span class="muted">{{ $d->kategori->kelompok }}</span></td><td>{{ \App\Support\Format::kg($d->berat) }}</td>
        <td>{{ \App\Support\Format::rp($d->harga_per_kg) }}</td><td>{{ \App\Support\Format::rp($d->subtotal) }}</td></tr>
    @endforeach
    <tr><th>Total</th><th>{{ \App\Support\Format::kg($setoran->total_berat) }}</th><th></th><th>{{ \App\Support\Format::rp($setoran->total_nilai) }}</th></tr>
</table>@if ($setoran->catatan)<p class="muted">Catatan: {{ $setoran->catatan }}</p>@endif</div>
<a class="btn g" href="{{ route('petugas.setoran.index') }}">← Kembali</a>
@endsection
