@extends('layouts.app')
@section('title', 'Checkout')

@section('content')
@php
    $u = $alamatUser ?? [];
    $nama    = $u['recipient'] ?? '-';
    $phone   = $u['phone'] ?? '-';
    $alamat  = $u['full_address'] ?? '';
    $kec     = $u['kecamatan'] ?? '';
    $koordinat = ! empty($u['latitude']) && ! empty($u['longitude']);
    $alamatKosong = empty($alamat) || empty($kec);
    $diLuar = $diLuarJangkauan ?? false;
    $totalProduk = $subtotal;
    $totalBayar = $subtotal + ($ongkir ?? 0);
@endphp

<style>
    .ck-wrap{ max-width: 1080px; margin: 0 auto; padding: 1rem; }
    .ck-grid{ display: grid; grid-template-columns: 1fr 380px; gap: 1rem; align-items: start; }
    @media (max-width: 899.98px){ .ck-grid{ grid-template-columns: 1fr; } }

    .ck-card{
        background: #fff; border: 1px solid #e2efe0; border-radius: 1rem;
        padding: 1.25rem; box-shadow: 0 18px 40px -34px #0f3b17aa; margin-bottom: 1rem;
    }
    .ck-card h2{
        font-size: 1rem; font-weight: 800; margin: 0 0 1rem 0;
        display: flex; align-items: center; gap: .5rem;
    }
    .ck-card h2 i{ color: var(--or); }

    .ck-addr{
        border: 1px dashed #d9e8d6; background: #f7fbf6;
        border-radius: .9rem; padding: 1rem;
    }
    .ck-addr .name{ font-weight: 800; }
    .ck-addr .phone{ color: #6b7d6d; font-size: .85rem; margin-left: .5rem; }
    .ck-addr .line{ margin-top: .35rem; font-size: .9rem; line-height: 1.45; }
    .ck-addr .note{ margin-top: .5rem; font-size: .75rem; color: #6b7d6d; }
    .ck-addr .actions{ margin-top: .75rem; display: flex; gap: .5rem; }

    .ck-item{
        display: flex; align-items: center; gap: .75rem;
        padding: .65rem 0; border-bottom: 1px dashed #e2efe0;
    }
    .ck-item:last-child{ border-bottom: 0; }
    .ck-item .pic{
        width: 52px; height: 52px; border-radius: 10px;
        background: var(--g0); overflow: hidden; flex-shrink: 0;
        display: grid; place-items: center;
    }
    .ck-item .pic img{ width: 100%; height: 100%; object-fit: contain; padding: .25rem; }
    .ck-item .nm{ font-weight: 700; font-size: .9rem; }
    .ck-item .meta{ font-size: .75rem; color: #6b7d6d; }
    .ck-item .pr{ margin-left: auto; font-weight: 800; color: var(--g7); }

    .ck-opt{
        display: flex; align-items: center; gap: .6rem;
        padding: .75rem .9rem; border: 1px solid #e2efe0;
        border-radius: .8rem; margin-bottom: .55rem; cursor: pointer;
        transition: border-color .15s ease, background .15s ease;
    }
    .ck-opt:hover{ border-color: var(--g5); background: var(--g0); }
    .ck-opt input{ margin: 0; }
    .ck-opt .lbl{ font-weight: 700; font-size: .9rem; }
    .ck-opt .desc{ font-size: .75rem; color: #6b7d6d; }

    .ck-sum{ font-size: .9rem; }
    .ck-sum .row{
        display: flex; justify-content: space-between; align-items: center;
        padding: .35rem 0;
    }
    .ck-sum .row.total{
        border-top: 1px dashed #e2efe0; margin-top: .5rem; padding-top: .75rem;
        font-weight: 800; font-size: 1.05rem; color: var(--g7);
    }
    .ck-sum .row .lbl{ color: #6b7d6d; }

    .ck-btn{
        display: inline-flex; align-items: center; justify-content: center; gap: .5rem;
        min-height: 48px; width: 100%; border-radius: .75rem;
        font-weight: 800; font-size: .95rem; border: 0; cursor: pointer;
        background: var(--or); color: #1c1200; margin-top: .75rem;
    }
    .ck-btn:hover{ background: var(--or-d); color: #fff; }
    .ck-btn:disabled{ opacity: .5; cursor: not-allowed; }

    .ck-alert{
        display: flex; align-items: flex-start; gap: .5rem;
        padding: .75rem .9rem; border-radius: .75rem;
        background: #fde7c8; color: #8a3a0a;
        font-size: .85rem; font-weight: 600; margin-bottom: 1rem;
    }
    .ck-alert a{ color: #8a3a0a; text-decoration: underline; }

    @media (max-width: 575.98px){
        .ck-wrap{ padding: .75rem; }
        .ck-card{ padding: 1rem; }
    }
</style>

<div class="ck-wrap">
    <h1 class="h4 fw-bold mb-3">
        <span class="border-start border-4 border-success ps-2 d-inline-block">Checkout</span>
    </h1>

    {{-- Alamat belum lengkap --}}
    @if($alamatKosong)
        <div class="ck-alert">
            <i class="fa-solid fa-triangle-exclamation"></i>
            <div>
                Alamat pengiriman belum lengkap di profil.
                <a href="{{ route('profile') }}" class="fw-bold">Lengkapi profil</a>
            </div>
        </div>
    @endif

    {{-- Di luar jangkauan --}}
    @if($diLuar)
        <div class="ck-alert">
            <i class="fa-solid fa-triangle-exclamation"></i>
            <div>
                Lokasi Anda <strong>di luar jangkauan antar</strong>
                (jarak <strong>{{ number_format($jarakKm ?? 0, 1) }} km</strong>,
                maks {{ $store['delivery_max_km'] ?? 10 }} km).
                Ubah lokasi di
                <a href="{{ route('home') }}#peta" class="fw-bold">peta antar</a>
                atau pilih <strong>Ambil di toko</strong>.
            </div>
        </div>
    @endif

    <form method="post" action="{{ route('checkout.post') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $token ?? '' }}">
        <input type="hidden" name="selected_ids" value="{{ implode(',', $selectedIds ?? []) }}">

        <div class="ck-grid">

            {{-- KOLOM KIRI --}}
            <div>
                {{-- ALAMAT --}}
                <div class="ck-card">
                    <h2><i class="fa-solid fa-location-dot"></i> Alamat Pengiriman</h2>
                    <div class="ck-addr">
                        <div>
                            <span class="name">{{ $nama }}</span>
                            <span class="phone">{{ $phone }}</span>
                        </div>
                        <div class="line">
                            {{ $alamat }}
                            @if($kec) , Kec. {{ $kec }} @endif
                        </div>
                        <div class="note">
                            @if($koordinat)
                                <i class="fa-solid fa-check text-success"></i>
                                Lokasi tertandai
                                @if($jarakKm)
                                    · Jarak {{ number_format($jarakKm, 1) }} km dari toko
                                @endif
                            @else
                                <i class="fa-solid fa-circle-info"></i>
                                Lokasi belum ditandai — ongkir tidak bisa dihitung.
                            @endif
                        </div>
                        <div class="actions">
                            <a href="{{ route('profile') }}" class="btn btn-sm btn-outline-secondary">
                                <i class="fa-solid fa-pen me-1"></i> Ubah di Profil
                            </a>
                            <a href="{{ route('home') }}#peta" class="btn btn-sm btn-outline-success">
                                <i class="fa-solid fa-map-location-dot me-1"></i> Peta Antar
                            </a>
                        </div>
                    </div>
                </div>

                {{-- DAFTAR PRODUK --}}
                <div class="ck-card">
                    <h2><i class="fa-solid fa-basket-shopping"></i> Produk Dipesan</h2>
                    @foreach($lines as $l)
                        @php
                            $p = $l['product'];
                            $photo = $p['photo'] ?? null;
                            $isUrl = $photo && \Illuminate\Support\Str::startsWith($photo, ['http://', 'https://']);
                            $src = $photo ? ($isUrl ? $photo : asset($photo)) : null;
                        @endphp
                        <div class="ck-item">
                            <div class="pic">
                                @if($src)
                                    <img src="{{ $src }}" alt="{{ $p['name'] }}">
                                @else
                                    <span>📦</span>
                                @endif
                            </div>
                            <div>
                                <div class="nm">{{ $p['name'] }}</div>
                                <div class="meta">
                                    {{ \App\Support\Fmt::rp($p['price']) }} × {{ $l['item']['qty'] }}
                                </div>
                            </div>
                            <div class="pr">
                                {{ \App\Support\Fmt::rp($p['price'] * $l['item']['qty']) }}
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- PENGIRIMAN --}}
                <div class="ck-card">
                    <h2><i class="fa-solid fa-truck-fast"></i> Metode Pengiriman</h2>
                    <label class="ck-opt">
                        <input type="radio" name="delivery_type" value="antar" checked>
                        <div>
                            <div class="lbl">Antar ke alamat</div>
                            <div class="desc">Kurir mengantar ke alamat di atas.</div>
                        </div>
                    </label>
                    <label class="ck-opt">
                        <input type="radio" name="delivery_type" value="ambil">
                        <div>
                            <div class="lbl">Ambil di toko</div>
                            <div class="desc">Ambil sendiri ke Pidie Mart, tanpa ongkir.</div>
                        </div>
                    </label>
                </div>

                {{-- PEMBAYARAN --}}
                <div class="ck-card">
                    <h2><i class="fa-solid fa-wallet"></i> Metode Pembayaran</h2>
                    <label class="ck-opt">
                        <input type="radio" name="payment_method" value="cod" checked>
                        <div>
                            <div class="lbl">Bayar di tempat (COD)</div>
                            <div class="desc">Bayar tunai saat pesanan diterima.</div>
                        </div>
                    </label>
                    <label class="ck-opt">
                        <input type="radio" name="payment_method" value="transfer">
                        <div>
                            <div class="lbl">Transfer bank</div>
                            <div class="desc">Upload bukti transfer setelah checkout.</div>
                        </div>
                    </label>
                </div>

                {{-- CATATAN --}}
                <div class="ck-card">
                    <h2><i class="fa-solid fa-note-sticky"></i> Catatan (opsional)</h2>
                    <textarea name="note" class="form-control" rows="2"
                              placeholder="Contoh: Tolong titip ke satpam">{{ old('note') }}</textarea>
                </div>
            </div>

            {{-- KOLOM KANAN — RINGKASAN --}}
            <div>
                <div class="ck-card">
                    <h2><i class="fa-solid fa-receipt"></i> Ringkasan Pesanan</h2>
                    <div class="ck-sum">
                        <div class="row">
                            <span class="lbl">Total produk</span>
                            <span>{{ \App\Support\Fmt::rp($totalProduk) }}</span>
                        </div>
                        <div class="row">
                            <span class="lbl">Ongkir</span>
                            <span>
                                @if($diLuar)
                                    <span class="text-danger fw-bold">Di luar jangkauan</span>
                                @else
                                    {{ \App\Support\Fmt::rp($ongkir ?? 0) }}
                                @endif
                            </span>
                        </div>
                        <div class="row total">
                            <span>Total bayar</span>
                            <span>{{ \App\Support\Fmt::rp($totalBayar) }}</span>
                        </div>
                    </div>

                    <button class="ck-btn" @if($alamatKosong || $diLuar) disabled @endif>
                        <i class="fa-solid fa-paper-plane"></i> Buat Pesanan
                    </button>

                    @if($alamatKosong)
                        <div class="small text-muted text-center mt-2">
                            Lengkapi alamat di profil terlebih dahulu.
                        </div>
                    @elseif($diLuar)
                        <div class="small text-muted text-center mt-2">
                            Lokasi di luar jangkauan. Pilih <strong>Ambil di toko</strong> atau ubah lokasi.
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </form>
</div>
@endsection