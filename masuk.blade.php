@extends('layouts.app')
@section('judul', 'Masuk')
@section('isi')
<div class="auth card">
    <h1>♻️ Bank Sampah Digital</h1>
    <p class="muted">Pilah sampahmu, setor, dan kumpulkan saldo. Masuk untuk melanjutkan.</p>
    <form method="post" action="{{ route('masuk') }}">@csrf
        <label>Email</label><input type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" autofocus>
        @error('email')<div class="err">{{ $message }}</div>@enderror
        <label>Kata sandi</label><input type="password" name="password" placeholder="Kata sandi">
        @error('password')<div class="err">{{ $message }}</div>@enderror
        <label style="font-weight:400"><input type="checkbox" name="ingat" value="1" style="width:auto"> Ingat saya</label>
        <button class="btn" style="width:100%;margin-top:14px">Masuk</button>
    </form>
    <p class="muted" style="text-align:center">Belum punya akun? <a href="{{ route('daftar') }}">Daftar sebagai nasabah</a></p>
</div>
@endsection
