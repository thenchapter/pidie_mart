@extends('layouts.app')
@section('title', 'Daftar')
@section('content')
<div class="container mt-5" style="max-width:34rem">
 <h1 class="h3 mb-1">Daftar pembeli</h1>
 <p class="text-muted">Buat akun untuk memesan dari Pidie Mart.</p>
 <form method="post" action="{{ route('register.post') }}">
  @csrf
  <div class="row g-3">
   <div class="col-md-6"><label class="form-label">Nama lengkap</label><input name="name" value="{{ old('name') }}" class="form-control" required autofocus></div>
   <div class="col-md-6"><label class="form-label">No. HP</label><input name="phone" value="{{ old('phone') }}" class="form-control" required></div>
   <div class="col-12"><label class="form-label">Email</label><input type="email" name="email" value="{{ old('email') }}" class="form-control" required></div>
   <div class="col-md-6"><label class="form-label">Kata sandi (min. 8 karakter)</label><input type="password" name="password" class="form-control" required></div>
   <div class="col-md-6"><label class="form-label">Ulangi kata sandi</label><input type="password" name="password_confirmation" class="form-control" required></div>
  </div>
  <button class="btn btn-pm mt-4">Daftar</button>
 </form>
 <p class="mt-3 small">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
</div>
@endsection
