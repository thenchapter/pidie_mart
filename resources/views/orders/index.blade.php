@extends('layouts.app')
@section('title', 'Pesanan saya')
@section('content')
<div class="container mt-4">
 <h1 class="h3 mb-3">Riwayat pesanan</h1>
 @forelse($orders as $o)
  <a href="{{ route('orders.show', $o['id']) }}" class="d-flex justify-content-between align-items-center border rounded p-3 mb-2 text-decoration-none text-reset">
   <div>
    <div class="fw-semibold">{{ $stores[$o['store_id']]['name'] ?? 'Pidie Mart' }} <span class="text-muted small">#{{ $o['id'] }}</span></div>
    <div class="small text-muted">{{ $o['created_at'] }} · {{ $o['delivery_type'] === 'antar' ? 'Diantar' : 'Ambil sendiri' }}</div>
   </div>
   <div class="text-end"><div class="fw-semibold">{{ \App\Support\Fmt::rp($o['total']) }}</div><span class="badge text-bg-{{ \App\Support\Fmt::color($o['status']) }}">{{ \App\Support\Fmt::label($o['status']) }}</span></div>
  </a>
 @empty
  <div class="alert alert-light border">Belum ada pesanan. <a href="{{ route('home') }}">Mulai belanja</a>.</div>
 @endforelse
</div>
@endsection
