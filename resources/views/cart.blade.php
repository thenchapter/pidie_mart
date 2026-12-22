@extends('layouts.app')
@section('title', 'Keranjang')

@section('content')
@php
    $lines = $lines ?? [];
    $store = $store ?? null;
    $subtotal = $subtotal ?? 0;
@endphp

<style>
    .ct-wrap{ max-width: 1080px; margin: 0 auto; padding: 1rem; }
    .ct-card{
        background:#fff; border:1px solid #e2efe0; border-radius:1rem;
        box-shadow:0 18px 40px -34px #0f3b17aa;
        overflow:hidden;
    }
    .ct-head{
        display:flex; align-items:center; justify-content:space-between;
        padding:1rem 1.25rem; border-bottom:1px solid #e2efe0;
    }
    .ct-head h1{
        font-size:1.05rem; font-weight:800; margin:0;
        display:flex; align-items:center; gap:.5rem;
    }
    .ct-head h1 i{ color:var(--or); }

    .ct-item{
        display:flex; align-items:center; gap:.9rem;
        padding:1rem 1.25rem;
        border-bottom:1px dashed #e2efe0;
    }
    .ct-item:last-child{ border-bottom:0; }
    .ct-check{
        width:22px; height:22px; flex-shrink:0;
        accent-color: var(--g7);
        cursor:pointer;
    }
    .ct-pic{
        width:72px; height:72px; border-radius:12px;
        background:var(--g0); overflow:hidden; flex-shrink:0;
        display:grid; place-items:center;
    }
    .ct-pic img{ width:100%; height:100%; object-fit:contain; padding:.35rem; }
    .ct-info{ flex:1; min-width:0; }
    .ct-name{
        font-weight:700; font-size:.95rem;
        white-space:nowrap; overflow:hidden; text-overflow:ellipsis;
    }
    .ct-meta{ font-size:.78rem; color:#6b7d6d; margin-top:.15rem; }
    .ct-price{ font-weight:800; color:var(--g7); margin-top:.25rem; }

    .ct-qty{
        display:flex; align-items:center;
        border:1px solid #d9e8d6; border-radius:.6rem;
        overflow:hidden; background:#fbfefb;
    }
    .ct-qty button{
        border:0; background:transparent; width:32px; height:34px;
        font-size:1rem; color:var(--g7); font-weight:700;
    }
    .ct-qty button:hover{ background:var(--g0); }
    .ct-qty input{
        border:0; text-align:center; width:38px; height:34px;
        font-weight:600; font-size:.85rem;
        background:transparent; box-shadow:none!important;
    }

    .ct-remove{
        border:0; background:transparent; color:#dc2626;
        width:36px; height:36px; border-radius:50%;
        display:grid; place-items:center;
    }
    .ct-remove:hover{ background:#fde2d3; }

    .ct-footer{
        display:flex; flex-wrap:wrap; gap:.75rem; align-items:center; justify-content:space-between;
        padding:1rem 1.25rem; border-top:1px solid #e2efe0;
        background:#f7fbf6;
    }
    .ct-total{ font-size:.9rem; color:#6b7d6d; }
    .ct-total b{ color:var(--g7); font-size:1.15rem; display:block; }

    .ct-actions{ display:flex; gap:.5rem; flex-wrap:wrap; }
    .ct-btn{
        display:inline-flex; align-items:center; justify-content:center; gap:.45rem;
        min-height:44px; padding:.6rem 1.2rem; border-radius:.7rem;
        font-weight:700; font-size:.88rem; border:0; cursor:pointer;
        text-decoration:none;
    }
    .ct-btn.pm{ background:var(--g7); color:#fff; }
    .ct-btn.pm:hover{ background:var(--g9); }
    .ct-btn.danger{ background:transparent; border:1px solid #fecaca; color:#dc2626; }
    .ct-btn.danger:hover{ background:#fde2d3; }

    .ct-empty{ text-align:center; padding:3rem 1rem; }
    .ct-empty .em{ font-size:4rem; opacity:.35; margin-bottom:.5rem; }
    .ct-empty h2{ font-size:1.05rem; font-weight:800; }
    .ct-empty p{ font-size:.85rem; color:#6b7d6d; }

    @media (max-width:575.98px){
        .ct-wrap{ padding:.75rem; }
        .ct-item{ flex-wrap:wrap; }
        .ct-pic{ width:60px; height:60px; }
        .ct-qty button, .ct-qty input{ height:32px; }
        .ct-footer{ flex-direction:column; align-items:stretch; }
        .ct-actions{ flex-direction:column; }
        .ct-btn{ width:100%; }
    }
</style>

<div class="ct-wrap">
    <h1 class="h4 fw-bold mb-3">
        <span class="border-start border-4 border-success ps-2 d-inline-block">Keranjang</span>
    </h1>

    @if(empty($lines))
        <div class="ct-card ct-empty">
            <div class="em">🛒</div>
            <h2>Keranjang masih kosong</h2>
            <p>Mulai belanja dan tambahkan produk ke keranjang.</p>
            <a href="{{ route('home') }}#produk" class="ct-btn pm mt-2">
                <i class="fa-solid fa-basket-shopping"></i> Mulai Belanja
            </a>
        </div>
    @else
        {{-- FORM CHECKOUT (hanya membungkus checkbox + tombol, tidak ada form bersarang) --}}
        <form method="get" action="{{ route('checkout') }}" id="formCheckout">
            <div class="ct-card">
                <div class="ct-head">
                    <h1><i class="fa-solid fa-store"></i> {{ $store['name'] ?? 'Pidie Mart' }}</h1>
                    <span class="text-muted small">{{ count($lines) }} produk</span>
                </div>

                @foreach($lines as $l)
                    @php
                        $item    = $l['item'];
                        $p       = $l['product'];
                        $photo   = $p['photo'] ?? null;
                        $isUrl   = $photo && \Illuminate\Support\Str::startsWith($photo, ['http://','https://']);
                        $src     = $photo ? ($isUrl ? $photo : asset($photo)) : null;
                    @endphp
                    <div class="ct-item" data-qty="{{ $item['qty'] }}" data-price="{{ $p['price'] }}">
                        <input type="checkbox" name="selected[]" value="{{ $item['id'] }}"
                               class="ct-check item-check" checked>

                        <div class="ct-pic">
                            @if($src)
                                <img src="{{ $src }}" alt="{{ $p['name'] }}">
                            @else
                                <span>📦</span>
                            @endif
                        </div>

                        <div class="ct-info">
                            <div class="ct-name">{{ $p['name'] }}</div>
                            <div class="ct-meta">Stok: {{ $p['stock'] }}</div>
                            <div class="ct-price">{{ \App\Support\Fmt::rp($p['price']) }}</div>
                        </div>

                        {{-- Qty control pakai form attribute (tidak bersarang) --}}
                        <div class="ct-qty">
                            <button type="button" data-step="-1" data-id="{{ $item['id'] }}">−</button>
                            <input type="number" value="{{ $item['qty'] }}" min="1" max="{{ $p['stock'] }}"
                                   class="qty-input" readonly>
                            <button type="button" data-step="1" data-id="{{ $item['id'] }}">+</button>
                        </div>

                        {{-- Tombol hapus pakai form attribute juga --}}
                        <button type="submit" form="formHapus-{{ $item['id'] }}"
                                class="ct-remove" title="Hapus"
                                onclick="return confirm('Hapus produk ini dari keranjang?')">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                    </div>
                @endforeach
            </div>

            <div class="ct-footer mt-3">
                <div class="ct-total">
                    <span class="text-muted small">Total terpilih</span>
                    <b id="totalSelected">{{ \App\Support\Fmt::rp($subtotal) }}</b>
                </div>
                <div class="ct-actions">
                    <button type="button" class="ct-btn danger" id="btnHapusTerpilih">
                        <i class="fa-solid fa-trash"></i> Hapus Terpilih
                    </button>
                    <button type="submit" class="ct-btn pm" id="btnCheckout">
                        <i class="fa-solid fa-credit-card"></i> Checkout Terpilih
                    </button>
                </div>
            </div>
        </form>

        {{-- Form terpisah (di luar formCheckout) untuk update qty & hapus --}}
        @foreach($lines as $l)
            @php $item = $l['item']; $p = $l['product']; @endphp

            <form id="formUpdate-{{ $item['id'] }}" method="post"
                  action="{{ route('cart.update', $item['id']) }}" class="d-none">
                @csrf
                <input type="hidden" name="qty" value="{{ $item['qty'] }}" id="qtyHidden-{{ $item['id'] }}">
            </form>

            <form id="formHapus-{{ $item['id'] }}" method="post"
                  action="{{ route('cart.remove', $item['id']) }}" class="d-none">
                @csrf
            </form>
        @endforeach

        <form id="formRemoveSelected" method="post" action="{{ route('cart.remove.selected') }}" class="d-none">
            @csrf
            <div id="removeSelectedInputs"></div>
        </form>
    @endif
</div>

@push('scripts')
<script>
    (function () {
        const checks = document.querySelectorAll('.item-check');
        const totalEl = document.getElementById('totalSelected');

        function rp(n) {
            return 'Rp ' + Number(n).toLocaleString('id-ID');
        }

        function hitungTotal() {
            let total = 0;
            document.querySelectorAll('.ct-item').forEach(row => {
                const chk = row.querySelector('.item-check');
                const qty = parseInt(row.querySelector('.qty-input').value, 10) || 0;
                const price = parseInt(row.dataset.price || '0', 10);
                if (chk.checked) total += price * qty;
            });
            if (totalEl) totalEl.textContent = rp(total);
        }

        checks.forEach(chk => chk.addEventListener('change', hitungTotal));

        // Tombol + / - qty → submit formUpdate
        document.querySelectorAll('.ct-qty button').forEach(btn => {
            btn.addEventListener('click', () => {
                const id = btn.dataset.id;
                const row = btn.closest('.ct-item');
                const input = row.querySelector('.qty-input');
                const max = parseInt(input.max, 10) || 99;
                let v = parseInt(input.value, 10) || 1;
                v += parseInt(btn.dataset.step, 10);
                v = Math.min(max, Math.max(1, v));
                input.value = v;

                const hidden = document.getElementById('qtyHidden-' + id);
                if (hidden) hidden.value = v;

                document.getElementById('formUpdate-' + id)?.submit();
            });
        });

        // Hapus terpilih
        document.getElementById('btnHapusTerpilih')?.addEventListener('click', () => {
            const selected = [...document.querySelectorAll('.item-check:checked')].map(c => c.value);
            if (!selected.length) {
                alert('Pilih minimal satu produk untuk dihapus.');
                return;
            }
            if (!confirm('Hapus ' + selected.length + ' produk terpilih dari keranjang?')) return;

            const container = document.getElementById('removeSelectedInputs');
            container.innerHTML = '';
            selected.forEach(id => {
                const inp = document.createElement('input');
                inp.type = 'hidden';
                inp.name = 'selected[]';
                inp.value = id;
                container.appendChild(inp);
            });
            document.getElementById('formRemoveSelected').submit();
        });

        // Validasi checkout
        document.getElementById('formCheckout')?.addEventListener('submit', function (e) {
            const selected = [...document.querySelectorAll('.item-check:checked')].map(c => c.value);
            if (!selected.length) {
                e.preventDefault();
                alert('Pilih minimal satu produk untuk checkout.');
            }
        });

        hitungTotal();
    })();
</script>
@endpush
@endsection