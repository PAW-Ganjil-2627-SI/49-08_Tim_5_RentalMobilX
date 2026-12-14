<!doctype html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>@yield('title','RentMobil') | RentMobil</title><link rel="stylesheet" href="{{ asset('assets/css/style.css') }}"></head><body>
<header class="topbar"><a class="brand" href="{{ route('home') }}">Rent<span>Mobil</span></a><nav><a href="{{ route('home') }}">Beranda</a><a href="{{ route('home') }}#paket">Paket Sewa</a><a href="{{ route('paket.index') }}">Kelola Data</a></nav></header>
<main class="container">@if(session('success'))<div class="alert success">{{ session('success') }}</div>@endif @if($errors->any())<div class="alert danger"><strong>Periksa kembali data:</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif @yield('content')</main>
<footer class="footer">© {{ date('Y') }} RentMobil · Solusi perjalanan Anda</footer></body></html>
