@extends('layouts.app')
@section('title', 'Masuk')
@section('content')
<div class="container mt-5" style="max-width:26rem">
 <h1 class="h3 mb-3">Masuk ke Pidie Mart</h1>
 <form method="post" action="{{ route('login.post') }}">
  @csrf
  <div class="mb-3"><label class="form-label" for="email">Email</label><input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control" required autofocus></div>
  <div class="mb-3"><label class="form-label" for="password">Kata sandi</label><input id="password" type="password" name="password" class="form-control" required></div>
  <button class="btn btn-pm w-100">Masuk</button>
 </form>
 <p class="mt-3 small">Belum punya akun? <a href="{{ route('register') }}">Daftar sebagai pembeli</a>. Akun kurir dibuat oleh pemilik toko.</p>
</div>
@endsection
