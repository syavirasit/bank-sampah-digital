@extends('layouts.app')
@section('judul', 'Daftar')
@section('isi')
<div class="auth card">
    <h1>Daftar Nasabah</h1>
    <p class="muted">Setelah mendaftar, kamu langsung masuk ke akunmu.</p>
    <form method="post" action="{{ route('daftar.simpan') }}">@csrf
        @foreach ([['name','Nama lengkap','text'],['email','Email','email'],['telepon','Nomor telepon (opsional)','text'],['alamat','Alamat (opsional)','text'],['password','Kata sandi (min. 8 karakter)','password'],['password_confirmation','Ulangi kata sandi','password']] as [$n,$l,$t])
            <label>{{ $l }}</label><input type="{{ $t }}" name="{{ $n }}" value="{{ $t === 'password' ? '' : old($n) }}">
            @error($n)<div class="err">{{ $message }}</div>@enderror
        @endforeach
        <button class="btn" style="width:100%;margin-top:14px">Daftar</button>
    </form>
    <p class="muted" style="text-align:center">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
</div>
@endsection
