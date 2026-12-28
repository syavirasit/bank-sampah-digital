<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul', 'Bank Sampah Digital') · Bank Sampah Digital</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
@auth
<nav><div class="wrap" style="flex-wrap:wrap">
    <a class="logo" href="{{ route('dashboard') }}">♻️ Bank Sampah Digital</a>
    <a class="m" href="{{ route('dashboard') }}">Dashboard</a>
    @if (auth()->user()->isPetugas())
        <a class="m" href="{{ route('petugas.jemput.index') }}">Jemput</a>
        <a class="m" href="{{ route('petugas.setoran.index') }}">Setoran</a>
        <a class="m" href="{{ route('petugas.penarikan.index') }}">Penarikan</a>
        <a class="m" href="{{ route('petugas.kategori-sampah.index') }}">Kategori</a>
        <a class="m" href="{{ route('petugas.nasabah.index') }}">Nasabah</a>
    @else
        <a class="m" href="{{ route('setoran.index') }}">Setoran</a>
        <a class="m" href="{{ route('jemput.index') }}">Jemput</a>
        <a class="m" href="{{ route('penarikan.index') }}">Penarikan</a>
    @endif
    <span class="muted">{{ auth()->user()->name }}</span>
    <form class="inline" method="post" action="{{ route('keluar') }}">@csrf<button class="btn g s">Keluar</button></form>
</div></nav>
@endauth
<main class="wrap">
    @if (session('sukses'))<div class="ok">{{ session('sukses') }}</div>@endif
    @if (session('galat'))<div class="gal">{{ session('galat') }}</div>@endif
    @yield('isi')
</main>
</body>
</html>
