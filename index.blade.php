@extends('layouts.app')
@section('judul', 'Setoran')
@section('isi')
<div style="display:flex;justify-content:space-between;align-items:center"><h1>Setoran</h1><a class="btn" href="{{ route('petugas.setoran.create') }}">+ Catat setoran</a></div>
<form class="bar2" method="get"><input name="cari" value="{{ $cari }}" placeholder="Cari nama nasabah..."><button class="btn g">Cari</button></form>
<div class="card" style="overflow-x:auto"><table>
    <tr><th>No.</th><th>Nasabah</th><th>Tanggal</th><th>Berat</th><th>Nilai</th><th></th></tr>
    @forelse ($daftar as $s)
    <tr><td>#{{ $s->id }}</td><td><b>{{ $s->user->name }}</b></td><td>{{ $s->tanggal->translatedFormat('d M Y') }}</td>
        <td>{{ \App\Support\Format::kg($s->total_berat) }}<br><span class="muted">{{ $s->detail_count }} jenis</span></td><td>{{ \App\Support\Format::rp($s->total_nilai) }}</td>
        <td><a class="btn g s" href="{{ route('petugas.setoran.show', $s) }}">Rincian</a></td></tr>
    @empty<tr><td colspan="6" class="muted">Belum ada setoran.</td></tr>@endforelse
</table><div class="pg">{{ $daftar->links() }}</div></div>
@endsection
