@extends('layouts.app')
@section('judul', $kategori->exists ? 'Edit Kategori Sampah' : 'Tambah Kategori Sampah')
@section('isi')
<h1>{{ $kategori->exists ? 'Edit Kategori Sampah' : 'Tambah Kategori Sampah' }}</h1>
<div class="card">
<form method="post" action="{{ $kategori->exists ? route('petugas.kategori-sampah.update', $kategori) : route('petugas.kategori-sampah.store') }}">
    @csrf @if ($kategori->exists) @method('PUT') @endif
    <label>Nama sampah</label><input name="nama" value="{{ old('nama', $kategori->nama) }}">
    @error('nama')<div class="err">{{ $message }}</div>@enderror
    <div class="row">
        <div><label>Kelompok</label><select name="kelompok">
            @foreach (\App\Models\KategoriSampah::KELOMPOK as $k)<option @selected(old('kelompok', $kategori->kelompok) === $k)>{{ $k }}</option>@endforeach
        </select>@error('kelompok')<div class="err">{{ $message }}</div>@enderror</div>
        <div><label>Harga per kg (Rp)</label><input type="number" name="harga_per_kg" value="{{ old('harga_per_kg', $kategori->harga_per_kg) }}">
            @error('harga_per_kg')<div class="err">{{ $message }}</div>@enderror</div>
    </div>
    <label style="font-weight:400"><input type="checkbox" name="aktif" value="1" style="width:auto" @checked(old('aktif', $kategori->aktif))> Aktif (muncul saat mencatat setoran)</label>
    <p><button class="btn">Simpan</button> <a class="btn g" href="{{ route('petugas.kategori-sampah.index') }}">Batal</a></p>
</form></div>
@endsection
