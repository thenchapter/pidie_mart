@php
    $photo = $p['photo'] ?? null;
    $name  = $p['name'] ?? $p['nama'] ?? '-';
    $price = $p['price'] ?? 0;
    $stock = $p['stock'] ?? 0;
    $isUrl = $photo && \Illuminate\Support\Str::startsWith($photo, ['http://', 'https://']);
    $src   = $photo ? ($isUrl ? $photo : asset($photo)) : null;
@endphp

<div class="col-6 col-md-4 col-lg-3"
     data-cat="{{ $p['category_id'] ?? '' }}"
     data-name="{{ strtolower($name) }}">
    <div class="pm-prod position-relative h-100">
        <a href="{{ route('product.show', $p['id']) }}" class="d-block text-decoration-none">
            <div class="pm-thumb">
                @if($src)
                    <img src="{{ $src }}" alt="{{ $name }}"
                         onerror="this.onerror=null; this.style.display='none'; this.nextElementSibling.style.display='grid';">
                    <div class="pm-tile" style="display:none">📦</div>
                @else
                    <div class="pm-tile">📦</div>
                @endif
            </div>
        </a>

        <div class="p-3 d-flex flex-column flex-grow-1">
            <a href="{{ route('product.show', $p['id']) }}" class="name stretched">{{ $name }}</a>
            <div class="pm-price mt-1">{{ \App\Support\Fmt::rp($price) }}</div>
            <div class="small text-muted mb-2">Stok: {{ $stock }}</div>

            @if(($authUser ?? null) && $authUser['role'] === 'pembeli' && $stock > 0)
                <form method="post" action="{{ route('cart.add') }}" class="d-flex gap-2 mt-auto">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $p['id'] }}">
                    <input type="hidden" name="qty" value="1">
                    <button class="btn btn-or btn-sm w-100">
                        <i class="fa-solid fa-cart-plus me-1"></i> Keranjang
                    </button>
                </form>
            @endif
        </div>
    </div>
</div>