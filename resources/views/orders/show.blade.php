@extends('layouts.app')
@section('title', 'Pesanan '.$order['id'])
@section('content')
<div class="container mt-4" style="max-width:48rem">
 <a href="{{ route('orders') }}" class="small">← Semua pesanan</a>
 <h1 class="h3 mt-2">Pesanan #{{ $order['id'] }} <span class="badge text-bg-{{ \App\Support\Fmt::color($order['status']) }} fs-6 align-middle">{{ \App\Support\Fmt::label($order['status']) }}</span></h1>
 <p class="text-muted">{{ $store['name'] }} · {{ $order['created_at'] }}</p>

 <table class="table table-sm">
  @foreach($items as $i)<tr><td>{{ $i['qty'] }} × {{ $i['product_name'] }}</td><td class="text-end">{{ \App\Support\Fmt::rp($i['subtotal']) }}</td></tr>@endforeach
  <tr><td>Ongkos kirim</td><td class="text-end">{{ \App\Support\Fmt::rp($order['delivery_fee']) }}</td></tr>
  <tr class="fw-bold"><td>Total</td><td class="text-end">{{ \App\Support\Fmt::rp($order['total']) }}</td></tr>
 </table>

 <div class="row g-3">
  <div class="col-md-6"><div class="border rounded p-3 h-100">
   <h2 class="h6">{{ $order['delivery_type'] === 'antar' ? 'Alamat pengantaran' : 'Ambil di toko' }}</h2>
   @if($address)<div class="small">{{ $address['recipient'] }} ({{ $address['phone'] }})<br>{{ $address['full_address'] }}, {{ $address['kecamatan'] }}</div>
   @else<div class="small">{{ $store['address'] }}, {{ $store['kecamatan'] }}</div>@endif
   @if($courier)<div class="small mt-2"><i class="fa-solid fa-motorcycle"></i> Kurir: {{ $courier['name'] }} ({{ $courier['phone'] }}) · {{ \App\Support\Fmt::label($delivery['status']) }}</div>@endif
  </div></div>
  <div class="col-md-6"><div class="border rounded p-3 h-100">
   <h2 class="h6">Pembayaran</h2>
   <div class="small">{{ $payment['method'] === 'cod' ? 'Bayar di tempat (COD)' : 'Transfer bank' }} · <span class="badge text-bg-{{ \App\Support\Fmt::color($payment['status']) }}">{{ \App\Support\Fmt::label($payment['status']) }}</span></div>
   @if($payment['method'] === 'transfer' && $payment['status'] === 'belum_bayar' && !in_array($order['status'], ['ditolak','dibatalkan']))
    <div class="small mt-2">Transfer ke: <strong>{{ $store['bank_account_info'] ?: '-' }}</strong></div>
    <form method="post" action="{{ route('orders.proof', $order['id']) }}" enctype="multipart/form-data" class="mt-2">@csrf
     <input type="file" name="proof" accept="image/*" class="form-control form-control-sm mb-2" required>
     <button class="btn btn-sm btn-pm">Kirim bukti transfer</button>
    </form>
   @endif
  </div></div>
 </div>
 @if($order['note'])<p class="small mt-3">Catatan: {{ $order['note'] }}</p>@endif
</div>
@endsection
