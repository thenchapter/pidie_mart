@extends('layouts.app')
@section('title', $product['name'])
@section('content')
@php
    $stok  = (int) ($product['stock'] ?? 0);
    $habis = $stok < 1;
@endphp

<style>
    .pd-wrap{max-width:64rem}
    .pd-card{border:1px solid #d9e8d6;border-radius:1.1rem;overflow:hidden;background:#fff;box-shadow:0 14px 40px -24px #0f3b1755}
    .pd-photo{background:var(--g0);display:grid;place-items:center;min-height:340px;height:100%}
    .pd-photo img{width:100%;height:100%;object-fit:contain;display:block;padding:.75rem}
    .pd-price{color:var(--g7);font-weight:800;font-size:2rem;font-family:'Bricolage Grotesque',sans-serif;letter-spacing:-.02em}
    .pd-chip{display:inline-flex;align-items:center;gap:.4rem;padding:.3rem .85rem;border-radius:2rem;background:var(--g1);color:var(--g9);font-size:.85rem;font-weight:600;text-decoration:none}
    .pd-chip:hover{background:var(--g7);color:#fff}
    .pd-stock{display:inline-flex;align-items:center;gap:.45rem;padding:.4rem .9rem;border-radius:2rem;font-size:.85rem;font-weight:600}
    .pd-stock.ok{background:#d9f2d6;color:#14531b}
    .pd-stock.low{background:#fde7c8;color:#8a3a0a}
    .pd-stock.out{background:#fde2d3;color:#8a3a0a}
    .pd-qty{display:flex;align-items:center;border:1px solid #d9e8d6;border-radius:.7rem;overflow:hidden;background:#fff}
    .pd-qty button{border:0;background:transparent;width:42px;height:46px;font-size:1.2rem;color:var(--g7);font-weight:700}
    .pd-qty button:hover{background:var(--g0)}
    .pd-qty input{border:0;text-align:center;width:56px;height:46px;font-weight:600;box-shadow:none!important}
    .pd-actions{display:flex;gap:.6rem;flex-wrap:wrap;align-items:stretch}
    .pd-actions .btn{min-height:46px;border-radius:.7rem;font-weight:600;display:inline-flex;align-items:center;justify-content:center;gap:.5rem}
    .pd-actions .btn-or{flex:1;min-width:200px}
    .pd-section-title{font-size:1.15rem;font-weight:800;display:flex;align-items:center;gap:.6rem;margin-bottom:1rem}
    .pd-section-title::before{content:"";width:4px;height:1.2rem;border-radius:2px;background:var(--or)}
    .pd-related .pm-prod{transition:transform .15s ease,box-shadow .15s ease}
    .pd-related .pm-prod:hover{transform:translateY(-3px);box-shadow:0 12px 28px -18px #0f3b1766}
</style>

<div class="container pd-wrap py-4">

    {{-- Breadcrumb --}}
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb small mb-0">
            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none">Beranda</a></li>
            @if($category)
                <li class="breadcrumb-item">
                    <a href="{{ route('home', ['kategori' => $category['id']]) }}#produk" class="text-decoration-none">{{ $category['name'] }}</a>
                </li>
            @endif
            <li class="breadcrumb-item active text-truncate" aria-current="page" style="max-width:14rem">{{ $product['name'] }}</li>
        </ol>
    </nav>

    {{-- KARTU PRODUK --}}
    <div class="pd-card mb-4">
        <div class="row g-0">
            <div class="col-md-5 position-relative">
                <div class="pd-photo">
                    @include('partials.tile', ['p' => $product, 'catById' => $catById])
                </div>
                @if($habis)
                    <span class="pd-stock out position-absolute top-0 start-0 m-3">
                        <i class="fa-solid fa-ban"></i> Stok habis
                    </span>
                @endif
            </div>

            <div class="col-md-7">
                <div class="p-4 p-lg-5 h-100 d-flex flex-column">
                    @if($category)
                        <a class="pd-chip align-self-start mb-3"
                           href="{{ route('home', ['kategori' => $category['id']]) }}#produk">
                            <i class="fa-solid fa-tag"></i>{{ $category['name'] }}
                        </a>
                    @endif

                    <h1 class="h2 fw-bold mb-2" style="font-size:1.9rem">{{ $product['name'] }}</h1>
                    <div class="pd-price mb-3">{{ \App\Support\Fmt::rp($product['price']) }}</div>
                    <p class="text-muted mb-4" style="line-height:1.6">
                        {{ $product['description'] ?: 'Produk dari Pidie Mart.' }}
                    </p>

                    <div class="mb-4">
                        @if($habis)
                            <span class="pd-stock out"><i class="fa-solid fa-circle-xmark"></i> Stok habis</span>
                        @elseif($stok <= 5)
                            <span class="pd-stock low"><i class="fa-solid fa-triangle-exclamation"></i> Tersisa {{ $stok }} — hampir habis</span>
                        @else
                            <span class="pd-stock ok"><i class="fa-solid fa-circle-check"></i> Stok tersedia: {{ $stok }}</span>
                        @endif
                    </div>

                    <div class="mt-auto">
                        @if(!$authUser)
                            <div class="pd-actions">
                                <a href="{{ route('login') }}" class="btn btn-pm btn-or">
                                    <i class="fa-solid fa-right-to-bracket"></i> Masuk untuk membeli
                                </a>
                            </div>
                        @elseif($authUser['role'] === 'pembeli' && !$habis)
                            <form method="post" action="{{ route('cart.add') }}" class="pd-actions">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product['id'] }}">
                                <div class="pd-qty">
                                    <button type="button" data-qty-step="-1" aria-label="Kurangi">&minus;</button>
                                    <input type="number" name="qty" value="1" min="1" max="{{ $stok }}"
                                           class="form-control" aria-label="Jumlah" id="qtyInput">
                                    <button type="button" data-qty-step="1" aria-label="Tambah">+</button>
                                </div>
                                <button class="btn btn-or">
                                    <i class="fa-solid fa-cart-plus"></i> Tambah ke keranjang
                                </button>
                            </form>
                        @elseif($authUser['role'] === 'pembeli' && $habis)
                            <div class="pd-actions">
                                <button class="btn btn-secondary btn-or" disabled>
                                    <i class="fa-solid fa-ban"></i> Tidak tersedia
                                </button>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- PRODUK SERUPA --}}
    @if($related)
        <section class="mt-5 pd-related">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h2 class="pd-section-title mb-0">Produk Serupa</h2>
                @if($category)
                    <a href="{{ route('home', ['kategori' => $category['id']]) }}#produk" class="small text-decoration-none fw-semibold">
                        Lihat semua <i class="fa-solid fa-arrow-right ms-1"></i>
                    </a>
                @endif
            </div>
            <div class="row g-3">
                @foreach($related as $p)
                    @include('partials.product', ['p' => $p, 'catById' => $catById])
                @endforeach
            </div>
        </section>
    @endif

</div>

@push('scripts')
<script>
    (function () {
        const input = document.getElementById('qtyInput');
        if (!input) return;
        const min = parseInt(input.min, 10) || 1;
        const max = parseInt(input.max, 10) || 999;
        document.querySelectorAll('[data-qty-step]').forEach(btn => {
            btn.addEventListener('click', () => {
                const step = parseInt(btn.dataset.qtyStep, 10);
                let v = parseInt(input.value, 10) || min;
                v = Math.min(max, Math.max(min, v + step));
                input.value = v;
            });
        });
    })();
</script>
@endpush
@endsection