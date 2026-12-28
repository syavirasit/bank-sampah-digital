@extends('layouts.app')
@section('judul', 'Catat Setoran')
@section('isi')
<h1>Catat Setoran</h1>
<div class="card">
<form method="post" action="{{ route('petugas.setoran.store') }}">@csrf
    @if ($jemput)<input type="hidden" name="permintaan_jemput_id" value="{{ $jemput->id }}"><div class="ok">Dari permintaan jemput {{ $jemput->user->name }} ({{ $jemput->tanggal_jemput->translatedFormat('d M Y') }}).</div>@endif
    <div class="row">
        <div><label>Nasabah</label><select name="user_id"><option value="">-- Pilih nasabah --</option>
            @foreach ($nasabah as $n)<option value="{{ $n->id }}" @selected(old('user_id', $jemput?->user_id) == $n->id)>{{ $n->name }} ({{ $n->email }})</option>@endforeach
        </select>@error('user_id')<div class="err">{{ $message }}</div>@enderror</div>
        <div><label>Tanggal</label><input type="date" name="tanggal" value="{{ old('tanggal', today()->toDateString()) }}" max="{{ today()->toDateString() }}">
            @error('tanggal')<div class="err">{{ $message }}</div>@enderror</div>
    </div>
    <label>Rincian sampah (hasil timbangan)</label>
    <div class="rows" id="rows">
        @foreach (old('items', [[], [], []]) as $i => $item)
        <div class="r">
            <select name="items[{{ $i }}][kategori_sampah_id]"><option value="">-- Jenis sampah --</option>
                @foreach ($kategoriList->groupBy('kelompok') as $kel => $list)
                <optgroup label="{{ $kel }}">@foreach ($list as $k)<option value="{{ $k->id }}" @selected(($item['kategori_sampah_id'] ?? null) == $k->id)>{{ $k->nama }} · {{ \App\Support\Format::rp($k->harga_per_kg) }}/kg</option>@endforeach</optgroup>
                @endforeach
            </select>
            <input type="number" step="0.1" name="items[{{ $i }}][berat]" placeholder="Berat (kg)" value="{{ $item['berat'] ?? '' }}">
        </div>
        @endforeach
    </div>
    @error('items')<div class="err">{{ $message }}</div>@enderror
    @foreach ($errors->get('items.*') as $pesan)<div class="err">{{ $pesan[0] }}</div>@endforeach
    <button type="button" class="btn g s" onclick="tambahBaris()">+ Tambah baris</button>
    <label>Catatan (opsional)</label><textarea name="catatan">{{ old('catatan') }}</textarea>
    <p><button class="btn">Simpan setoran</button> <a class="btn g" href="{{ route('petugas.setoran.index') }}">Batal</a></p>
</form></div>
<script>
function tambahBaris(){
    const w=document.getElementById('rows'), n=w.children.length, b=w.children[0].cloneNode(true);
    b.querySelectorAll('select,input').forEach(e=>{e.name=e.name.replace(/\[\d+\]/,'['+n+']');e.value='';});
    w.appendChild(b);
}
</script>
@endsection
