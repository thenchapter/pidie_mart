@extends('layouts.app')
@section('title', 'Profil toko')
@section('content')
<div class="container mt-4" style="max-width:46rem">
 <h1 class="h3 mb-3">Profil toko</h1>
 <form method="post" action="{{ route('owner.profile.update') }}" enctype="multipart/form-data">
  @csrf
  <div class="row g-3">
   <div class="col-12"><label class="form-label">Nama toko</label><input name="name" value="{{ old('name', $store['name']) }}" class="form-control" required></div>
   <div class="col-12"><label class="form-label">Deskripsi</label><textarea name="description" rows="2" class="form-control">{{ old('description', $store['description']) }}</textarea></div>
   <div class="col-md-8"><label class="form-label">Alamat</label><input name="address" value="{{ old('address', $store['address']) }}" class="form-control" required></div>
   <div class="col-md-4"><label class="form-label">Kecamatan</label><select name="kecamatan" class="form-select">@foreach(config('pidiemart.kecamatan') as $k)<option {{ (old('kecamatan', $store['kecamatan'])===$k) ? 'selected' : '' }}>{{ $k }}</option>@endforeach</select></div>
   <div class="col-12"><label class="form-label">Lokasi toko di peta</label>@include('partials.mappicker', ['id' => 'storemap', 'lat' => old('latitude', $store['latitude']), 'lng' => old('longitude', $store['longitude'])])</div>
   <div class="col-md-4"><label class="form-label">Jam buka</label><input type="time" name="open_time" value="{{ old('open_time', $store['open_time']) }}" class="form-control" required></div>
   <div class="col-md-4"><label class="form-label">Jam tutup</label><input type="time" name="close_time" value="{{ old('close_time', $store['close_time']) }}" class="form-control" required></div>
   <div class="col-md-4 d-flex align-items-end"><div class="form-check"><input type="checkbox" class="form-check-input" id="om" name="is_open_manual" value="1" {{ (old('is_open_manual', $store['is_open_manual'])) ? 'checked' : '' }}><label class="form-check-label" for="om">Terima pesanan (matikan untuk tutup mendadak)</label></div></div>
   <div class="col-12"><h2 class="h6 mt-2">Tarif antar (berdasarkan jarak)</h2></div>
   <div class="col-6 col-md-3"><label class="form-label small">Tarif dasar (Rp)</label><input type="number" name="delivery_base_fee" value="{{ old('delivery_base_fee', $store['delivery_base_fee']) }}" class="form-control" required></div>
   <div class="col-6 col-md-3"><label class="form-label small">Jarak tarif dasar (km)</label><input type="number" step="0.1" name="delivery_base_km" value="{{ old('delivery_base_km', $store['delivery_base_km']) }}" class="form-control" required></div>
   <div class="col-6 col-md-3"><label class="form-label small">Tambahan per km (Rp)</label><input type="number" name="delivery_per_km" value="{{ old('delivery_per_km', $store['delivery_per_km']) }}" class="form-control" required></div>
   <div class="col-6 col-md-3"><label class="form-label small">Jarak maksimal (km)</label><input type="number" step="0.1" name="delivery_max_km" value="{{ old('delivery_max_km', $store['delivery_max_km']) }}" class="form-control" required></div>
   <div class="col-12"><label class="form-label">Rekening untuk transfer</label><input name="bank_account_info" value="{{ old('bank_account_info', $store['bank_account_info']) }}" placeholder="Bank, nomor, atas nama" class="form-control"></div>
   <div class="col-12"><label class="form-label">Foto toko</label><input type="file" name="photo" accept="image/*" class="form-control">@if($store['photo'])<img src="{{ \App\Support\Fmt::img($store['photo']) }}" alt="" class="mt-2 rounded" style="height:80px">@endif</div>
  </div>
  <button class="btn btn-pm mt-4">Simpan profil</button>
 </form>
</div>
@endsection
