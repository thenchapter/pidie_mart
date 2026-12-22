@extends('layouts.app')
@section('title', 'Produk')
@section('content')
@php $catName = collect($cats)->pluck('name', 'id'); @endphp
<div class="container mt-4">
 <h1 class="h3 mb-3">Produk {{ $store['name'] }}</h1>
 <div class="row g-4">
  <div class="col-lg-4">
   <div class="border rounded p-3 mb-3">
    <h2 class="h6">Kategori</h2>
    <form method="post" action="{{ route('owner.categories.store') }}" class="d-flex gap-2">@csrf
     <input name="name" class="form-control form-control-sm" placeholder="mis. Sembako" required>
     <select name="icon" class="form-select form-select-sm" style="max-width:9rem" aria-label="Ikon">@foreach(config('pidiemart.icons') as $ic => $lbl)<option value="{{ $ic }}">{{ $lbl }}</option>@endforeach</select>
     <button class="btn btn-sm btn-pm">Tambah</button></form>
    <div class="mt-2 d-flex flex-wrap gap-1">@foreach($cats as $c)<span class="chip">{{ $c['name'] }}</span>@endforeach</div>
   </div>
   <div class="border rounded p-3">
    <h2 class="h6">Tambah produk</h2>
    @if(!$cats)<p class="small text-muted mb-0">Buat kategori dulu.</p>@else
    <form method="post" action="{{ route('owner.products.store') }}" enctype="multipart/form-data">@csrf
     <div class="mb-2"><label class="form-label small">Nama</label><input name="name" class="form-control form-control-sm" required></div>
     <div class="mb-2"><label class="form-label small">Kategori</label><select name="category_id" class="form-select form-select-sm">@foreach($cats as $c)<option value="{{ $c['id'] }}">{{ $c['name'] }}</option>@endforeach</select></div>
     <div class="row g-2 mb-2"><div class="col"><label class="form-label small">Harga (Rp)</label><input type="number" name="price" min="100" class="form-control form-control-sm" required></div>
      <div class="col"><label class="form-label small">Stok</label><input type="number" name="stock" min="0" class="form-control form-control-sm" required></div></div>
     <div class="mb-2"><label class="form-label small">Deskripsi</label><input name="description" class="form-control form-control-sm"></div>
     <div class="mb-3"><label class="form-label small">Foto (opsional)</label><input type="file" name="photo" accept="image/*" class="form-control form-control-sm"></div>
     <button class="btn btn-pm btn-sm">Simpan produk</button>
    </form>@endif
   </div>
  </div>
  <div class="col-lg-8">
   <div class="table-responsive">
    <table class="table align-middle">
     <thead><tr><th>Produk</th><th style="width:130px">Harga</th><th style="width:90px">Stok</th><th>Aktif</th><th></th></tr></thead>
     <tbody>
     @forelse($products as $p)
      <tr>
       <form method="post" action="{{ route('owner.products.update', $p['id']) }}" id="f{{ $p['id'] }}">@csrf</form>
       <td>{{ $p['name'] }}<div class="small text-muted">{{ $catName[$p['category_id']] ?? '-' }}</div></td>
       <td><input form="f{{ $p['id'] }}" type="number" name="price" value="{{ $p['price'] }}" min="100" class="form-control form-control-sm"></td>
       <td><input form="f{{ $p['id'] }}" type="number" name="stock" value="{{ $p['stock'] }}" min="0" class="form-control form-control-sm"></td>
       <td><input form="f{{ $p['id'] }}" type="checkbox" name="is_active" value="1" class="form-check-input" {{ ($p['is_active']) ? 'checked' : '' }} aria-label="Aktif"></td>
       <td class="text-nowrap">
        <button form="f{{ $p['id'] }}" class="btn btn-sm btn-outline-success">Simpan</button>
        <form method="post" action="{{ route('owner.products.delete', $p['id']) }}" class="d-inline" onsubmit="return confirm('Hapus produk ini?')">@csrf<button class="btn btn-sm btn-outline-danger">Hapus</button></form>
       </td>
      </tr>
     @empty
      <tr><td colspan="5" class="text-muted">Belum ada produk.</td></tr>
     @endforelse
     </tbody>
    </table>
   </div>
  </div>
 </div>
</div>
@endsection
