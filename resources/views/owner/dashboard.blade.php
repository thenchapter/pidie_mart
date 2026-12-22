@extends('layouts.app')
@section('title', 'Pesanan masuk')
@section('content')
<div class="container mt-4">
 <h1 class="h3 mb-1">{{ $store['name'] }}</h1>
 <p class="text-muted">Pesanan masuk dan laporan penjualan</p>
 <div class="row g-3 mb-4">
  @foreach([['Perlu konfirmasi', $stats['baru']], ['Sedang berjalan', $stats['berjalan']], ['Selesai', $stats['selesai']], ['Omzet (selesai)', \App\Support\Fmt::rp($stats['omzet'])]] as [$l, $v])
   <div class="col-6 col-md-3"><div class="border rounded p-3 h-100"><div class="small text-muted">{{ $l }}</div><div class="h4 mb-0">{{ $v }}</div></div></div>
  @endforeach
 </div>

 <h2 class="h5">Pesanan</h2>
 <div class="table-responsive">
  <table class="table table-hover">
   <thead><tr><th>Pesanan</th><th>Pembeli</th><th>Cara</th><th class="text-end">Total</th><th>Status</th><th></th></tr></thead>
   <tbody>
   @forelse($orders as $o)
    <tr>
     <td>#{{ $o['id'] }}<div class="small text-muted">{{ $o['created_at'] }}</div></td>
     <td>{{ $buyers[$o['buyer_id']]['name'] ?? '-' }}</td>
     <td>{{ $o['delivery_type'] === 'antar' ? 'Antar' : 'Ambil' }}</td>
     <td class="text-end">{{ \App\Support\Fmt::rp($o['total']) }}</td>
     <td><span class="badge text-bg-{{ \App\Support\Fmt::color($o['status']) }}">{{ \App\Support\Fmt::label($o['status']) }}</span></td>
     <td><a class="btn btn-sm btn-pm" href="{{ route('owner.order', $o['id']) }}">Buka</a></td>
    </tr>
   @empty
    <tr><td colspan="6" class="text-muted">Belum ada pesanan masuk.</td></tr>
   @endforelse
   </tbody>
  </table>
 </div>

 <h2 class="h5 mt-4">Penjualan per produk</h2>
 <table class="table table-sm" style="max-width:36rem">
  <thead><tr><th>Produk</th><th class="text-end">Terjual</th><th class="text-end">Pendapatan</th></tr></thead>
  @forelse($sales as $name => $s)<tr><td>{{ $name }}</td><td class="text-end">{{ $s['qty'] }}</td><td class="text-end">{{ \App\Support\Fmt::rp($s['total']) }}</td></tr>
  @empty<tr><td colspan="3" class="text-muted">Belum ada penjualan selesai.</td></tr>@endforelse
 </table>
</div>
@endsection
