@extends('layouts.app')
@section('title', 'Pesanan '.$order['id'])
@section('content')
@php
 $s = $order['status'];
 $btn = fn($a,$label,$cls='btn-pm') => '<form method="post" action="'.route('owner.order.action',$order['id']).'" class="d-inline">'.csrf_field().'<input type="hidden" name="action" value="'.$a.'"><button class="btn '.$cls.'">'.e($label).'</button></form>';
@endphp
<div class="container mt-4" style="max-width:52rem">
 <a href="{{ route('owner.dashboard') }}" class="small">← Semua pesanan</a>
 <h1 class="h3 mt-2">Pesanan #{{ $order['id'] }} <span class="badge text-bg-{{ \App\Support\Fmt::color($s) }} fs-6 align-middle">{{ \App\Support\Fmt::label($s) }}</span></h1>
 <p class="text-muted">{{ $buyer['name'] }} · {{ $buyer['phone'] }} · {{ $order['created_at'] }}</p>

 <table class="table table-sm">
  @foreach($items as $i)<tr><td>{{ $i['qty'] }} × {{ $i['product_name'] }}</td><td class="text-end">{{ \App\Support\Fmt::rp($i['subtotal']) }}</td></tr>@endforeach
  <tr><td>Ongkos kirim</td><td class="text-end">{{ \App\Support\Fmt::rp($order['delivery_fee']) }}</td></tr>
  <tr class="fw-bold"><td>Total</td><td class="text-end">{{ \App\Support\Fmt::rp($order['total']) }}</td></tr>
 </table>
 @if($order['note'])<p class="small">Catatan pembeli: {{ $order['note'] }}</p>@endif

 <div class="row g-3 mb-3">
  <div class="col-md-6"><div class="border rounded p-3 h-100"><h2 class="h6">{{ $order['delivery_type'] === 'antar' ? 'Antar ke' : 'Ambil sendiri' }}</h2>
   @if($address)<div class="small">{{ $address['recipient'] }} ({{ $address['phone'] }})<br>{{ $address['full_address'] }}, {{ $address['kecamatan'] }}</div>@else<div class="small">Pembeli mengambil di toko.</div>@endif</div></div>
  <div class="col-md-6"><div class="border rounded p-3 h-100"><h2 class="h6">Pembayaran</h2>
   <div class="small">{{ $payment['method'] === 'cod' ? 'COD' : 'Transfer bank' }} · <span class="badge text-bg-{{ \App\Support\Fmt::color($payment['status']) }}">{{ \App\Support\Fmt::label($payment['status']) }}</span></div>
   @if($payment['proof_file'])<a class="small d-block mt-1" target="_blank" href="{{ \App\Support\Fmt::img($payment['proof_file']) }}">Lihat bukti transfer</a>@endif
   @if($payment['method'] === 'transfer' && $payment['status'] === 'menunggu_verifikasi')
    <form method="post" action="{{ route('owner.payment.verify', $payment['id']) }}" class="mt-2">@csrf<button class="btn btn-sm btn-pm">Konfirmasi lunas</button></form>
   @endif</div></div>
 </div>

 <div class="d-flex flex-wrap gap-2 mb-4">
  @if($s === 'menunggu_konfirmasi') {!! $btn('terima', 'Terima pesanan') !!} {!! $btn('tolak', 'Tolak', 'btn-outline-danger') !!} @endif
  @if($s === 'diterima') {!! $btn('proses', 'Mulai diproses') !!} @endif
  @if($s === 'diproses') {!! $btn('siap', 'Tandai siap') !!} @endif
  @if($s === 'siap' && $order['delivery_type'] === 'ambil') {!! $btn('selesai', 'Sudah diambil pembeli') !!} @endif
 </div>

 @if($order['delivery_type'] === 'antar' && in_array($s, ['diterima','diproses','siap']))
  <div class="border rounded p-3">
   <h2 class="h6">Kurir</h2>
   @if($delivery)<p class="small mb-2">Status pengantaran: {{ \App\Support\Fmt::label($delivery['status']) }}</p>@endif
   @if($couriers)
    <form method="post" action="{{ route('owner.order.assign', $order['id']) }}" class="d-flex gap-2">@csrf
     <select name="courier_id" class="form-select" style="max-width:18rem">@foreach($couriers as $c)<option value="{{ $c['id'] }}">{{ $c['name'] }} ({{ $c['vehicle'] }})</option>@endforeach</select>
     <button class="btn btn-or">{{ $delivery ? 'Ganti kurir' : 'Tugaskan kurir' }}</button>
    </form>
   @else
    <p class="small mb-0">Belum ada kurir. <a href="{{ route('owner.couriers') }}">Tambah kurir</a> dulu.</p>
   @endif
  </div>
 @endif
</div>
@endsection
