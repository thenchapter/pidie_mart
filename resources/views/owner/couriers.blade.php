@extends('layouts.app')
@section('title', 'Kurir')
@section('content')
<div class="container mt-4">
 <h1 class="h3 mb-3">Kurir {{ $store['name'] }}</h1>
 <div class="row g-4">
  <div class="col-lg-5"><div class="border rounded p-3">
   <h2 class="h6">Tambah kurir</h2>
   <form method="post" action="{{ route('owner.couriers.store') }}">@csrf
    <div class="mb-2"><label class="form-label small">Nama</label><input name="name" value="{{ old('name') }}" class="form-control form-control-sm" required></div>
    <div class="mb-2"><label class="form-label small">Email (untuk masuk)</label><input type="email" name="email" value="{{ old('email') }}" class="form-control form-control-sm" required></div>
    <div class="mb-2"><label class="form-label small">No. HP</label><input name="phone" value="{{ old('phone') }}" class="form-control form-control-sm" required></div>
    <div class="mb-2"><label class="form-label small">Kendaraan</label><input name="vehicle" value="{{ old('vehicle', 'Motor') }}" class="form-control form-control-sm" required></div>
    <div class="mb-3"><label class="form-label small">Kata sandi awal (min. 8)</label><input type="text" name="password" class="form-control form-control-sm" required></div>
    <button class="btn btn-pm btn-sm">Buat akun kurir</button>
   </form></div></div>
  <div class="col-lg-7">
   <table class="table">
    <thead><tr><th>Nama</th><th>Email</th><th>No. HP</th><th>Kendaraan</th></tr></thead>
    @forelse($rows as $c)<tr><td>{{ $c['user']['name'] }}</td><td>{{ $c['user']['email'] }}</td><td>{{ $c['user']['phone'] }}</td><td>{{ $c['vehicle'] }}</td></tr>
    @empty<tr><td colspan="4" class="text-muted">Belum ada kurir.</td></tr>@endforelse
   </table>
  </div>
 </div>
</div>
@endsection
