@extends('admin._layout')
@section('title', 'Pengaturan Toko')

@section('admin-content')
@php $s = $store ?? []; @endphp

<style>
    .st-grid{ display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
    @media (max-width: 767.98px){ .st-grid{ grid-template-columns: 1fr; } }

    .st-card{
        background: #fff; border: 1px solid #e2efe0; border-radius: 1rem;
        padding: 1.25rem; box-shadow: 0 18px 40px -34px #0f3b17aa;
        margin-bottom: 1rem;
    }
    .st-card h2{
        font-size: 1rem; font-weight: 800; margin: 0 0 1rem 0;
        display: flex; align-items: center; gap: .5rem;
    }
    .st-card h2 i{ color: var(--or); }

    .st-field{ margin-bottom: .9rem; }
    .st-field label{
        font-size: .78rem; font-weight: 700; color: #6b7d6d;
        margin-bottom: .25rem; display: block;
    }
    .st-field input, .st-field textarea, .st-field select{
        width: 100%; border: 1px solid #d9e8d6; border-radius: .65rem;
        padding: .6rem .8rem; font-size: .9rem; background: #fbfefb;
        transition: border-color .15s ease, box-shadow .15s ease;
    }
    .st-field input:focus, .st-field textarea:focus, .st-field select:focus{
        border-color: var(--g5); box-shadow: 0 0 0 3px #3d8b4022;
        outline: 0; background: #fff;
    }
    .st-note{ font-size: .72rem; color: #6b7d6d; margin-top: .2rem; }

    .st-btn{
        display: inline-flex; align-items: center; justify-content: center; gap: .5rem;
        min-height: 44px; padding: .6rem 1.4rem; border-radius: .7rem;
        border: 0; font-weight: 800; font-size: .9rem; cursor: pointer;
        background: linear-gradient(135deg, var(--g7), var(--g9));
        color: #fff;
        box-shadow: 0 14px 26px -16px #0f3b17aa;
        transition: transform .15s ease, box-shadow .15s ease;
    }
    .st-btn:hover{ transform: translateY(-1px); box-shadow: 0 18px 30px -16px #0f3b17dd; }
</style>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h1 class="h3 fw-bold mb-0">Pengaturan Toko</h1>
        <div class="text-muted small">Atur informasi toko, jam operasional, dan layanan antar.</div>
    </div>
</div>

<form method="post" action="{{ route('admin.store.update') }}">
    @csrf

    <div class="st-card">
        <h2><i class="fa-solid fa-store"></i> Informasi Toko</h2>

        <div class="st-grid">
            <div class="st-field">
                <label>Nama Toko</label>
                <input type="text" name="name" value="{{ old('name', $s['name'] ?? 'Pidie Mart') }}" required maxlength="150">
            </div>
            <div class="st-field">
                <label>Kecamatan</label>
                <input type="text" name="kecamatan" value="{{ old('kecamatan', $s['kecamatan'] ?? 'Kota Sigli') }}" required maxlength="100">
            </div>
            <div class="st-field" style="grid-column:1 / -1">
                <label>Deskripsi</label>
                <textarea name="description" rows="2" maxlength="500">{{ old('description', $s['description'] ?? '') }}</textarea>
            </div>
            <div class="st-field" style="grid-column:1 / -1">
                <label>Alamat</label>
                <input type="text" name="address" value="{{ old('address', $s['address'] ?? '') }}" required maxlength="255">
            </div>
        </div>
    </div>

    <div class="st-card">
        <h2><i class="fa-solid fa-clock"></i> Jam Operasional</h2>
        <div class="st-grid">
            <div class="st-field">
                <label>Jam Buka</label>
                <input type="time" name="open_time" value="{{ old('open_time', $s['open_time'] ?? '07:00') }}" required>
            </div>
            <div class="st-field">
                <label>Jam Tutup</label>
                <input type="time" name="close_time" value="{{ old('close_time', $s['close_time'] ?? '18:00') }}" required>
            </div>
        </div>
    </div>

    <div class="st-card">
        <h2><i class="fa-solid fa-map-location-dot"></i> Lokasi (Peta)</h2>
        <div class="st-grid">
            <div class="st-field">
                <label>Latitude</label>
                <input type="number" step="0.0000001" name="latitude" value="{{ old('latitude', $s['latitude'] ?? 5.3833) }}" required>
                <div class="st-note">Contoh: 5.3833</div>
            </div>
            <div class="st-field">
                <label>Longitude</label>
                <input type="number" step="0.0000001" name="longitude" value="{{ old('longitude', $s['longitude'] ?? 95.9667) }}" required>
                <div class="st-note">Contoh: 95.9667</div>
            </div>
        </div>
    </div>

    <div class="st-card">
        <h2><i class="fa-solid fa-motorcycle"></i> Layanan Antar</h2>
        <div class="st-grid">
            <div class="st-field">
                <label>Ongkir Dasar (Rp)</label>
                <input type="number" name="delivery_base_fee" value="{{ old('delivery_base_fee', $s['delivery_base_fee'] ?? 5000) }}" min="0" step="500" required>
                <div class="st-note">Ongkir untuk jarak pertama.</div>
            </div>
            <div class="st-field">
                <label>Jarak Dasar (km)</label>
                <input type="number" name="delivery_base_km" value="{{ old('delivery_base_km', $s['delivery_base_km'] ?? 2) }}" min="0" step="0.5" required>
                <div class="st-note">Jarak yang tercakup ongkir dasar.</div>
            </div>
            <div class="st-field">
                <label>Ongkir per km berikutnya (Rp)</label>
                <input type="number" name="delivery_per_km" value="{{ old('delivery_per_km', $s['delivery_per_km'] ?? 2000) }}" min="0" step="500" required>
            </div>
            <div class="st-field">
                <label>Maksimal Jarak Antar (km)</label>
                <input type="number" name="delivery_max_km" value="{{ old('delivery_max_km', $s['delivery_max_km'] ?? 10) }}" min="1" max="100" step="0.5" required>
                <div class="st-note">Pesanan di luar jarak ini tidak bisa diantar.</div>
            </div>
        </div>
    </div>

    <button class="st-btn">
        <i class="fa-solid fa-floppy-disk"></i> Simpan Pengaturan
    </button>
</form>
@endsection