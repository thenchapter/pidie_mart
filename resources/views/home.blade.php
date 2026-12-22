@extends('layouts.app')
@section('title', 'Pidie Mart')

@section('content')
@php
    $grouped = collect($products)->groupBy('category_id');
    $totalProduk = count($products);

    $iconMap = [
        'sayur'      => ['fa-carrot',        'green'],
        'buah'       => ['fa-apple-whole',   'orange'],
        'daging'     => ['fa-drumstick-bite','red'],
        'seafood'    => ['fa-fish',          'blue'],
        'sembako'    => ['fa-wheat-awn',     'gold'],
        'makanan'    => ['fa-bowl-food',     'orange'],
        'camilan'    => ['fa-cookie-bite',   'gold'],
        'snack'      => ['fa-cookie-bite',   'gold'],
        'minuman'    => ['fa-mug-hot',       'blue'],
        'rumah'      => ['fa-house',         'green'],
        'kebutuhan'  => ['fa-house',         'green'],
        'kecantikan' => ['fa-spa',           'pink'],
        'kesehatan'  => ['fa-kit-medical',   'red'],
        'fashion'    => ['fa-shirt',         'purple'],
        'elektronik' => ['fa-bolt',          'blue'],
        'lainnya'    => ['fa-ellipsis',      'gray'],
    ];

    $warna = [
        'green'  => 'linear-gradient(135deg,#1b5e20,#0f3b17)',
        'gold'   => 'linear-gradient(135deg,#f28c1b,#d97706)',
        'orange' => 'linear-gradient(135deg,#fb923c,#ea580c)',
        'red'    => 'linear-gradient(135deg,#dc2626,#7f1d1d)',
        'blue'   => 'linear-gradient(135deg,#0284c7,#0c4a6e)',
        'pink'   => 'linear-gradient(135deg,#db2777,#831843)',
        'purple' => 'linear-gradient(135deg,#7c3aed,#4c1d95)',
        'gray'   => 'linear-gradient(135deg,#64748b,#1e293b)',
    ];

    $storeName   = $store['name'] ?? 'Pidie Mart';
    $jamBuka     = $store['open_time'] ?? '07:00';
    $jamTutup    = $store['close_time'] ?? '18:00';
    $kecamatan   = $store['kecamatan'] ?? 'Kabupaten Pidie, Aceh';
    $ongkirMin   = $store['delivery_base_fee'] ?? null;
    $ongkirPerKm = $store['delivery_per_km'] ?? null;
    $kmMaks      = $store['delivery_max_km'] ?? null;

    $now    = now('Asia/Jakarta');
    $buka   = \Carbon\Carbon::parse($jamBuka, 'Asia/Jakarta');
    $tutup  = \Carbon\Carbon::parse($jamTutup, 'Asia/Jakarta');
    $isOpen = $now->between($buka, $tutup);

    $latStore = $store['latitude']  ?? ($store['lintang'] ?? 5.3833);
    $lngStore = $store['longitude'] ?? ($store['bujur']   ?? 95.9667);
    $ongkirDasarPeta = $store['delivery_base_fee'] ?? 0;
    $kmDasarPeta     = $store['delivery_base_km']  ?? 0;
    $ongkirPerKmPeta = $store['delivery_per_km']   ?? 0;
    $kmMaksPeta      = $store['delivery_max_km']   ?? 10;
@endphp

<style>
    html{ scroll-behavior: smooth; }
    body{ overflow-x: hidden; }

    /* TENTANG */
    .about-section{ position: relative; margin: 2.5rem 0 1rem; }
    .about-panel{position:relative;background:radial-gradient(1000px 420px at 0% 0%, #1b5e2033, transparent 60%),radial-gradient(800px 340px at 100% 100%, #f28c1b2e, transparent 60%),linear-gradient(180deg, #ffffff 0%, #f6fbf5 100%);border:1px solid #e2efe0;border-radius:2rem;padding:2.25rem;overflow:hidden;box-shadow:0 40px 90px -55px #0f3b17cc,0 2px 0 #ffffff inset;}
    .about-panel::before{content:"";position:absolute;inset:0;background-image:linear-gradient(#0f3b170a 1px, transparent 1px),linear-gradient(90deg, #0f3b170a 1px, transparent 1px);background-size:36px 36px;mask-image:radial-gradient(circle at 30% 0%, #000 0%, transparent 70%);pointer-events:none;}
    .about-panel::after{content:"";position:absolute;left:2.25rem;right:2.25rem;top:0;height:3px;border-radius:3px;background:linear-gradient(90deg, transparent, #f28c1b, transparent);opacity:.9;}
    .about-grid{position:relative;display:grid;grid-template-columns:1.1fr 1fr;gap:2rem;align-items:center;}
    @media (max-width:899.98px){.about-grid{grid-template-columns:1fr;gap:1.25rem;}}
    .about-eyebrow{display:inline-flex;align-items:center;gap:.45rem;font-size:.68rem;font-weight:800;letter-spacing:.16em;text-transform:uppercase;color:var(--g7);background:#fff;border:1px solid #d9e8d6;padding:.35rem .85rem;border-radius:999px;box-shadow:0 8px 22px -16px #0f3b1777;}
    .about-eyebrow i{color:var(--or);}
    .about-title{font-size:clamp(1.6rem, 3vw, 2.2rem);font-weight:800;letter-spacing:-.025em;margin:.85rem 0 .55rem;line-height:1.08;}
    .about-title span{background:linear-gradient(135deg, var(--g7), var(--or));-webkit-background-clip:text;background-clip:text;color:transparent;}
    .about-desc{color:#4b5b4d;font-size:.95rem;line-height:1.65;max-width:40rem;}
    .about-list{list-style:none;padding:0;margin:1.25rem 0 0;display:grid;gap:.65rem;}
    .about-list li{display:flex;align-items:flex-start;gap:.65rem;font-size:.88rem;color:var(--ink);}
    .about-list li .tick{width:22px;height:22px;border-radius:50%;background:linear-gradient(135deg, var(--g7), var(--g9));color:#fff;display:grid;place-items:center;font-size:.62rem;flex-shrink:0;margin-top:.15rem;box-shadow:0 6px 12px -8px #0f3b17aa;}
    .about-status{display:inline-flex;align-items:center;gap:.45rem;margin-top:1rem;font-size:.78rem;font-weight:800;padding:.35rem .85rem;border-radius:999px;letter-spacing:.02em;}
    .about-status.on{background:#d9f2d6;color:#14531b;box-shadow:0 8px 18px -12px #14531b88;}
    .about-status.off{background:#fde2d3;color:#8a3a0a;box-shadow:0 8px 18px -12px #8a3a0a88;}
    .about-status i{font-size:.55rem;}
    .about-info{display:grid;grid-template-columns:1fr 1fr;gap:.85rem;}
    @media (max-width:575.98px){.about-info{grid-template-columns:1fr;}}
    .info-card{position:relative;background:#fff;border:1px solid #e2efe0;border-radius:1.1rem;padding:1rem 1rem 1rem 1.1rem;box-shadow:0 20px 44px -36px #0f3b17aa;display:flex;align-items:flex-start;gap:.85rem;transition:transform .2s ease,box-shadow .2s ease,border-color .2s ease;overflow:hidden;}
    .info-card::before{content:"";position:absolute;left:0;top:0;bottom:0;width:4px;background:linear-gradient(180deg, var(--g7), var(--g9));opacity:.8;}
    .info-card:hover{transform:translateY(-4px);border-color:var(--g5);box-shadow:0 26px 54px -34px #0f3b1799;}
    .info-card .ic{width:44px;height:44px;border-radius:14px;display:grid;place-items:center;color:#fff;font-size:1rem;background:linear-gradient(135deg, var(--g7), var(--g9));flex-shrink:0;box-shadow:inset 0 0 0 1px #ffffff40,0 10px 20px -12px #0f3b17aa;}
    .info-card .ic.or{background:linear-gradient(135deg, var(--or), var(--or-d));color:#1c1200;box-shadow:inset 0 0 0 1px #ffffff60,0 10px 20px -12px #d97706aa;}
    .info-card .lbl{font-size:.7rem;color:#6b7d6d;font-weight:700;letter-spacing:.08em;text-transform:uppercase;}
    .info-card .val{font-size:1rem;font-weight:800;margin-top:.15rem;line-height:1.25;}
    .info-card .sub{font-size:.75rem;color:#6b7d6d;margin-top:.1rem;}

    /* PETA */
    .map-section{ margin: 2rem 0; }
    .map-panel{position:relative;background:radial-gradient(800px 320px at 0% 0%, #1b5e2026, transparent 60%),linear-gradient(180deg, #ffffff 0%, #f7fbf6 100%);border:1px solid #e2efe0;border-radius:1.5rem;padding:1.25rem;overflow:hidden;box-shadow:0 30px 70px -45px #0f3b1799;}
    .map-head{display:flex;flex-wrap:wrap;justify-content:space-between;align-items:flex-end;gap:.75rem;margin-bottom:1rem;}
    .map-head h2{font-size:clamp(1.1rem, 2vw, 1.4rem);font-weight:800;margin:0;letter-spacing:-.02em;}
    .map-head p{margin:.25rem 0 0;color:#6b7d6d;font-size:.85rem;}
    .map-wrap{display:grid;grid-template-columns:1fr 320px;gap:1rem;align-items:start;}
    @media (max-width:899.98px){.map-wrap{grid-template-columns:1fr;}}
    .map-canvas{position:relative;border-radius:1rem;overflow:hidden;border:1px solid #e2efe0;height:clamp(320px, 46vw, 440px);box-shadow:inset 0 0 0 1px #ffffff,0 18px 40px -30px #0f3b17aa;}
    #heromap{width:100%;height:100%;z-index:0;}
    .map-side{background:#fff;border:1px solid #e2efe0;border-radius:1rem;padding:1rem;box-shadow:0 18px 40px -34px #0f3b17aa;display:flex;flex-direction:column;gap:.75rem;}
    .map-side .ttl{font-size:.85rem;font-weight:800;color:var(--ink);display:flex;align-items:center;gap:.45rem;}
    .map-side .ttl i{color:var(--or);}
    .map-btn{display:inline-flex;align-items:center;justify-content:center;gap:.45rem;width:100%;min-height:44px;padding:.55rem 1rem;border-radius:.7rem;border:0;font-weight:800;font-size:.85rem;cursor:pointer;transition:transform .15s ease,box-shadow .15s ease;}
    .map-btn.primary{background:linear-gradient(135deg, var(--g7), var(--g9));color:#fff;box-shadow:0 12px 22px -14px #0f3b17aa;}
    .map-btn.primary:hover{transform:translateY(-1px);box-shadow:0 16px 26px -14px #0f3b17dd;}
    .map-btn.or{background:linear-gradient(135deg, var(--or), var(--or-d));color:#1c1200;box-shadow:0 12px 22px -14px #d97706cc;}
    .map-btn.or:hover{transform:translateY(-1px);box-shadow:0 16px 26px -14px #d97706dd;}
    .map-btn.or:disabled{opacity:.5;cursor:not-allowed;transform:none;}
    .map-btn.ghost{background:transparent;border:1px solid #d9e8d6;color:var(--ink);}
    .map-btn.ghost:hover{background:var(--g0);}
    .map-result{background:var(--g0);border:1px dashed #cfe3cb;border-radius:.8rem;padding:.75rem .85rem;font-size:.82rem;color:#4b5b4d;line-height:1.5;}
    .map-result strong{color:var(--g9);}
    .map-result .num{font-weight:800;color:var(--g7);}

    /* KATALOG */
    .katalog-shell{ max-width: 1280px; margin: 0 auto; padding: 1rem; }
    .katalog-wrap{display:grid;grid-template-columns:230px 1fr;gap:1rem;align-items:start;}
    @media (min-width:992px){
        .katalog-wrap{height:calc(100vh - 110px);min-height:520px;overflow:hidden;}
        .cat-sidebar{height:100%;overflow-y:auto;overscroll-behavior:contain;position:static;max-height:none;}
        .produk-panel{height:100%;overflow-y:auto;overscroll-behavior:contain;padding-right:.35rem;scrollbar-width:thin;}
        .produk-panel::-webkit-scrollbar{width:8px;}
        .produk-panel::-webkit-scrollbar-thumb{background:#cfe3cb;border-radius:99px;}
        .produk-panel::-webkit-scrollbar-track{background:transparent;}
    }
    @media (max-width:991.98px){.katalog-wrap{grid-template-columns:1fr;}.cat-sidebar.desktop{display:none;}.btn-filter-toggle{display:inline-flex;}}
    @media (min-width:992px){.btn-filter-toggle{display:none;}}
    .cat-sidebar{background:linear-gradient(180deg,#ffffff 0%,#f7fbf6 100%);border:1px solid #e2efe0;border-radius:1rem;padding:.85rem;box-shadow:0 20px 40px -34px #0f3b17aa;}
    .cat-sidebar .head{display:flex;align-items:center;justify-content:space-between;margin-bottom:.5rem;padding-bottom:.5rem;border-bottom:1px dashed #e2efe0;position:sticky;top:0;background:inherit;z-index:2;}
    .cat-sidebar .head h3{font-size:.85rem;font-weight:800;margin:0;display:flex;align-items:center;gap:.4rem;}
    .cat-sidebar .head h3 i{color:var(--or);font-size:.85rem;}
    .cat-sidebar .head .count{font-size:.72rem;}
    .cat-list{display:flex;flex-direction:column;gap:.3rem;scroll-behavior:smooth;}
    .cat-item{display:flex;align-items:center;gap:.55rem;padding:.45rem .5rem;border-radius:.65rem;border:1px solid transparent;background:transparent;color:var(--ink);text-decoration:none;font-weight:600;font-size:.8rem;cursor:pointer;transition:background .15s ease,border-color .15s ease,transform .15s ease;text-align:left;width:100%;}
    .cat-item:hover{background:var(--g0);border-color:#d9e8d6;transform:translateX(2px);}
    .cat-item .ic{width:28px;height:28px;border-radius:8px;display:grid;place-items:center;color:#fff;font-size:.72rem;flex-shrink:0;box-shadow:inset 0 0 0 1px #ffffff40;}
    .cat-item .meta{min-width:0;flex:1;}
    .cat-item .name{display:block;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;line-height:1.2;}
    .cat-item .count{font-size:.66rem;color:#6b7d6d;font-weight:600;}
    .cat-item.active{background:linear-gradient(135deg, var(--g7), var(--g9));color:#fff;border-color:var(--g9);box-shadow:0 12px 22px -16px #0f3b17aa;}
    .cat-item.active .count{color:#d7ecd3;}
    .cat-item.active .ic{background:#ffffff26 !important;box-shadow:inset 0 0 0 1px #ffffff40;}

    .katalog-top{display:flex;align-items:center;gap:.6rem;background:#fff;border:1px solid #e2efe0;border-radius:.85rem;padding:.55rem .7rem;margin-bottom:.85rem;box-shadow:0 16px 36px -30px #0f3b17aa;position:sticky;top:0;z-index:3;}
    .katalog-top .search-wrap{flex:1;display:flex;align-items:center;gap:.45rem;background:var(--g0);border:1px solid #d9e8d6;border-radius:.65rem;padding:.3rem .65rem;}
    .katalog-top .search-wrap i{color:var(--g7);font-size:.85rem;}
    .katalog-top .search-wrap input{border:0;outline:0;background:transparent;width:100%;font-size:.85rem;padding:.2rem 0;}
    .katalog-top .count{font-size:.75rem;color:#6b7d6d;white-space:nowrap;}
    .section-title{display:flex;align-items:center;gap:.55rem;font-size:1.05rem;font-weight:800;letter-spacing:-.01em;margin-bottom:.85rem;}
    .section-title::before{content:"";width:4px;height:1.15rem;border-radius:3px;background:linear-gradient(180deg, var(--or), var(--g7));}

    #productGrid{transition:opacity .2s ease;}
    #productGrid.is-filtering{opacity:.55;}
    #productGrid > [data-cat]{transition:opacity .25s ease,transform .25s ease;animation:pmFadeIn .3s ease both;}
    @keyframes pmFadeIn{from{opacity:0;transform:translateY(6px);}to{opacity:1;transform:translateY(0);}}

    .back-to-top{position:fixed;right:1.25rem;bottom:1.25rem;width:44px;height:44px;border-radius:50%;border:0;background:linear-gradient(135deg, var(--g7), var(--g9));color:#fff;display:grid;place-items:center;box-shadow:0 14px 26px -14px #0f3b17aa;opacity:0;pointer-events:none;transform:translateY(8px);transition:opacity .2s ease,transform .2s ease;z-index:1030;}
    .back-to-top.show{opacity:1;pointer-events:auto;transform:translateY(0);}
    .offcanvas-sidebar .offcanvas-body{padding:.6rem;}
    .offcanvas-sidebar .offcanvas-title{font-size:1rem;}

    @media (max-width:575.98px){
        .about-panel{padding:1.25rem;border-radius:1.35rem;}
        .about-panel::after{left:1.25rem;right:1.25rem;}
        .about-title{margin-top:.6rem;}
        .about-desc{font-size:.88rem;}
        .info-card{padding:.85rem .85rem .85rem .95rem;}
        .info-card .ic{width:38px;height:38px;border-radius:12px;font-size:.9rem;}
        .info-card .val{font-size:.92rem;}
        .map-panel{padding:1rem;}
        .map-canvas{height:300px;}
        .katalog-top{flex-direction:column;align-items:stretch;gap:.45rem;padding:.55rem;}
        .katalog-top .count{text-align:right;}
        .section-title{font-size:.98rem;}
        .section-title::before{height:1rem;}
        .cat-item{padding:.4rem .45rem;font-size:.78rem;}
        .cat-item .ic{width:26px;height:26px;font-size:.68rem;}
        .offcanvas-sidebar{width:82% !important;}
        .katalog-shell{padding:.75rem;}
    }
</style>

{{-- TENTANG --}}
<section id="tentang" class="container about-section">
    <div class="about-panel">
        <div class="about-grid">
            <div>
                <span class="about-eyebrow"><i class="fa-solid fa-circle-info"></i> Tentang Pidie Mart</span>
                <h2 class="about-title">Belanja Kebutuhan Harian <span>Lebih Mudah</span></h2>
                <p class="about-desc">
                    Pidie Mart adalah toko online kebutuhan harian untuk warga Kabupaten Pidie, Aceh.
                    Belanja sembako, sayur, buah, minuman, hingga kebutuhan rumah — semua tersedia
                    dalam satu tempat dan diantar langsung ke depan pintu Anda.
                </p>
                <ul class="about-list">
                    <li><span class="tick"><i class="fa-solid fa-check"></i></span><span>Produk segar langsung dari petani & distributor lokal.</span></li>
                    <li><span class="tick"><i class="fa-solid fa-check"></i></span><span>Antar cepat ke alamat — cukup tunjukkan lokasi di peta.</span></li>
                    <li><span class="tick"><i class="fa-solid fa-check"></i></span><span>Pembayaran mudah: COD atau transfer bank.</span></li>
                </ul>
                <span class="about-status {{ $isOpen ? 'on' : 'off' }}">
                    <i class="fa-solid fa-circle"></i>
                    {{ $isOpen ? 'Toko sedang buka' : 'Toko sedang tutup' }}
                    &middot; {{ $jamBuka }} – {{ $jamTutup }} WIB
                </span>
            </div>
            <div class="about-info">
                <div class="info-card">
                    <span class="ic or"><i class="fa-regular fa-clock"></i></span>
                    <div><div class="lbl">Jam Operasional</div><div class="val">{{ $jamBuka }} – {{ $jamTutup }}</div><div class="sub">Setiap hari · WIB</div></div>
                </div>
                <div class="info-card">
                    <span class="ic"><i class="fa-solid fa-location-dot"></i></span>
                    <div><div class="lbl">Lokasi</div><div class="val">{{ $kecamatan }}</div><div class="sub">Kabupaten Pidie, Aceh</div></div>
                </div>
                <div class="info-card">
                    <span class="ic"><i class="fa-solid fa-motorcycle"></i></span>
                    <div>
                        <div class="lbl">Layanan Antar</div>
                        <div class="val">@if($ongkirMin) Mulai {{ \App\Support\Fmt::rp($ongkirMin) }} @else Tersedia @endif</div>
                        <div class="sub">@if($kmMaks) Maks {{ $kmMaks }} km @else Antar cepat @endif @if($ongkirPerKm) · {{ \App\Support\Fmt::rp($ongkirPerKm) }}/km @endif</div>
                    </div>
                </div>
                <div class="info-card">
                    <span class="ic or"><i class="fa-solid fa-wallet"></i></span>
                    <div><div class="lbl">Pembayaran</div><div class="val">COD / Transfer</div><div class="sub">Tunai di tempat atau bank</div></div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- PETA ANTAR --}}
<section id="peta" class="container map-section">
    <div class="map-panel">
        <div class="map-head">
            <div>
                <h2><i class="fa-solid fa-map-location-dot me-2" style="color:var(--or)"></i> Peta Antar</h2>
                <p>Klik peta untuk menandai lokasi rumah Anda, lalu simpan ke profil untuk menghitung ongkir.</p>
            </div>
            <span class="text-muted small">Maksimal antar {{ $kmMaksPeta }} km</span>
        </div>

        <div class="map-wrap">
            <div class="map-canvas">
                <div id="heromap"></div>
            </div>

            <div class="map-side">
                <div class="ttl"><i class="fa-solid fa-store"></i> {{ $storeName }}</div>
                <div class="small text-muted">{{ $kecamatan }}</div>

                <button type="button" class="map-btn primary" id="btnLokasiSaya">
                    <i class="fa-solid fa-location-crosshairs"></i> Gunakan Lokasi Saya
                </button>

                <button type="button" class="map-btn or" id="btnSimpanLokasi" disabled>
                    <i class="fa-solid fa-floppy-disk"></i> Simpan Lokasi ke Profil
                </button>

                <button type="button" class="map-btn ghost" id="btnResetPeta">
                    <i class="fa-solid fa-rotate-left"></i> Reset Peta
                </button>

                <div class="map-result" id="mapResult">
                    Klik peta atau tekan <strong>Gunakan Lokasi Saya</strong> untuk menandai lokasi rumah.
                </div>
            </div>
        </div>
    </div>
</section>

{{-- KATALOG --}}
<div class="katalog-shell" id="produk">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2 mb-md-3">
        <h2 class="section-title mb-0">Produk</h2>
        <button class="btn btn-pm btn-sm btn-filter-toggle" data-bs-toggle="offcanvas" data-bs-target="#sidebarKategori">
            <i class="fa-solid fa-filter me-1"></i> Kategori
        </button>
    </div>

    <div class="katalog-wrap">
        <aside class="cat-sidebar desktop">
            <div class="head">
                <h3><i class="fa-solid fa-layer-group"></i> Kategori</h3>
                <span class="count text-muted">{{ count($categories) }}</span>
            </div>
            <div class="cat-list" id="catListDesktop">
                <button type="button" class="cat-item filter-cat active" data-cat="all">
                    <span class="ic" style="background:{{ $warna['gold'] }}"><i class="fa-solid fa-layer-group"></i></span>
                    <span class="meta"><span class="name">Semua Produk</span><span class="count">{{ $totalProduk }} produk</span></span>
                </button>
                @foreach($categories as $c)
                    @php
                        $cnt  = isset($grouped[$c['id']]) ? count($grouped[$c['id']]) : 0;
                        $nama = $c['name'] ?? $c['nama'] ?? '-';
                        [$fa, $col] = \App\Support\Fmt::kategoriIkon($nama, $iconMap);
                    @endphp
                    <button type="button" class="cat-item filter-cat" data-cat="{{ $c['id'] }}">
                        <span class="ic" style="background:{{ $warna[$col] }}"><i class="fa-solid {{ $fa }}"></i></span>
                        <span class="meta"><span class="name">{{ $nama }}</span><span class="count">{{ $cnt }} produk</span></span>
                    </button>
                @endforeach
            </div>
        </aside>

        <div class="produk-panel" id="produkPanel">
            <div class="katalog-top">
                <div class="search-wrap">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="search" id="cariProduk" placeholder="Cari nama produk..." autocomplete="off">
                </div>
                <span class="count" id="produkCount">{{ $totalProduk }} produk</span>
            </div>

            <div class="row g-2 g-md-3" id="productGrid">
                @forelse($products as $p)
                    @include('partials.product', ['p' => $p])
                @empty
                    <div class="col-12 text-center text-muted py-5">Belum ada produk.</div>
                @endforelse
            </div>

            <div id="emptyKategori" class="text-center py-5 d-none">
                <div class="display-6 text-muted opacity-25 mb-2">🗂️</div>
                <h3 class="h6 fw-semibold">Produk tidak ditemukan</h3>
                <p class="text-muted small mb-0">Coba kategori lain atau kata kunci berbeda.</p>
            </div>
        </div>
    </div>
</div>

{{-- Offcanvas kategori HP --}}
<div class="offcanvas offcanvas-start offcanvas-sidebar" tabindex="-1" id="sidebarKategori">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title"><i class="fa-solid fa-layer-group me-1"></i> Kategori</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body">
        <div class="cat-list">
            <button type="button" class="cat-item filter-cat active" data-cat="all" data-bs-dismiss="offcanvas">
                <span class="ic" style="background:{{ $warna['gold'] }}"><i class="fa-solid fa-layer-group"></i></span>
                <span class="meta"><span class="name">Semua Produk</span><span class="count">{{ $totalProduk }} produk</span></span>
            </button>
            @foreach($categories as $c)
                @php
                    $cnt  = isset($grouped[$c['id']]) ? count($grouped[$c['id']]) : 0;
                    $nama = $c['name'] ?? $c['nama'] ?? '-';
                    [$fa, $col] = \App\Support\Fmt::kategoriIkon($nama, $iconMap);
                @endphp
                <button type="button" class="cat-item filter-cat" data-cat="{{ $c['id'] }}" data-bs-dismiss="offcanvas">
                    <span class="ic" style="background:{{ $warna[$col] }}"><i class="fa-solid {{ $fa }}"></i></span>
                    <span class="meta"><span class="name">{{ $nama }}</span><span class="count">{{ $cnt }} produk</span></span>
                </button>
            @endforeach
        </div>
    </div>
</div>

<button type="button" class="back-to-top" id="backToTop" aria-label="Kembali ke atas">
    <i class="fa-solid fa-arrow-up"></i>
</button>

@push('scripts')
<script>
    // ====== FILTER PRODUK ======
    (function () {
        const buttons = document.querySelectorAll('.filter-cat');
        const grid    = document.getElementById('productGrid');
        const cards   = document.querySelectorAll('#productGrid > [data-cat]');
        const empty   = document.getElementById('emptyKategori');
        const counter = document.getElementById('produkCount');
        const search  = document.getElementById('cariProduk');
        const topBtn  = document.getElementById('backToTop');
        const panel   = document.getElementById('produkPanel');
        const isDesktop = () => window.matchMedia('(min-width: 992px)').matches;

        function applyFilter() {
            const active = document.querySelector('.filter-cat.active')?.dataset.cat || 'all';
            const q = (search?.value || '').trim().toLowerCase();
            let visible = 0;

            grid?.classList.add('is-filtering');

            cards.forEach(card => {
                const cat  = card.dataset.cat || '';
                const name = (card.dataset.name || card.querySelector('.name')?.textContent || '').toLowerCase();
                const matchCat = active === 'all' || cat === active;
                const matchQ   = q === '' || name.includes(q);
                const show = matchCat && matchQ;
                card.classList.toggle('d-none', !show);
                if (show) visible++;
            });

            if (empty) empty.classList.toggle('d-none', visible > 0);
            if (counter) counter.textContent = visible + ' produk';

            setTimeout(() => grid?.classList.remove('is-filtering'), 160);

            if (isDesktop() && panel) {
                panel.scrollTo({ top: 0, behavior: 'smooth' });
            } else {
                document.getElementById('produk')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        }

        buttons.forEach(btn => {
            btn.addEventListener('click', () => {
                buttons.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                applyFilter();
            });
        });

        search?.addEventListener('input', applyFilter);

        function toggleTopBtn() {
            if (isDesktop()) {
                topBtn?.classList.toggle('show', (panel?.scrollTop || 0) > 300);
            } else {
                topBtn?.classList.toggle('show', window.scrollY > 500);
            }
        }
        panel?.addEventListener('scroll', toggleTopBtn, { passive: true });
        window.addEventListener('scroll', toggleTopBtn, { passive: true });

        topBtn?.addEventListener('click', () => {
            if (isDesktop() && panel) panel.scrollTo({ top: 0, behavior: 'smooth' });
            else window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    })();

    // ====== PETA ANTAR ======
    (function () {
        const mapEl = document.getElementById('heromap');
        if (!mapEl || typeof L === 'undefined') return;

        const storeLat  = {{ $latStore }};
        const storeLng  = {{ $lngStore }};
        const storeName = @json($storeName);

        const ongkirDasar = {{ (float) $ongkirDasarPeta }};
        const kmDasar     = {{ (float) $kmDasarPeta }};
        const ongkirPerKm = {{ (float) $ongkirPerKmPeta }};
        const kmMaks      = {{ (float) $kmMaksPeta }};

        const shopIcon = L.divIcon({
            className: '',
            html: '<div class="shop-pin"><i class="fa-solid fa-store"></i></div>',
            iconSize: [40, 40],
            iconAnchor: [20, 38],
        });
        const homeIcon = L.divIcon({
            className: '',
            html: '<div class="home-pin"></div>',
            iconSize: [16, 16],
            iconAnchor: [8, 8],
        });

        const map = L.map('heromap', {
            center: [storeLat, storeLng],
            zoom: 13,
            scrollWheelZoom: false,
        });

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap',
        }).addTo(map);

        L.marker([storeLat, storeLng], { icon: shopIcon })
            .addTo(map)
            .bindPopup('<strong>' + storeName + '</strong><br>Lokasi toko');

        let homeMarker = null;
        let line = null;
        let lastLat = null;
        let lastLng = null;
        const btnSimpan = document.getElementById('btnSimpanLokasi');

        function distanceKm(lat1, lng1, lat2, lng2) {
            const R = 6371;
            const dLat = (lat2 - lat1) * Math.PI / 180;
            const dLng = (lng2 - lng1) * Math.PI / 180;
            const a = Math.sin(dLat/2) ** 2 +
                      Math.cos(lat1 * Math.PI / 180) *
                      Math.cos(lat2 * Math.PI / 180) *
                      Math.sin(dLng/2) ** 2;
            return R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
        }
        function rupiah(n) { return 'Rp ' + Number(n).toLocaleString('id-ID'); }
        function hitungOngkir(km) {
            if (km <= kmDasar) return ongkirDasar;
            return ongkirDasar + (km - kmDasar) * ongkirPerKm;
        }

        function updateResult(lat, lng) {
            const jarak = distanceKm(storeLat, storeLng, lat, lng);
            const jarakBulat = Math.round(jarak * 10) / 10;
            const resultEl = document.getElementById('mapResult');

            if (jarak > kmMaks) {
                resultEl.innerHTML = `
                    <strong>Di luar jangkauan.</strong><br>
                    Jarak <span class="num">${jarakBulat} km</span> melebihi batas maksimal <strong>${kmMaks} km</strong>.
                `;
                return;
            }

            const ongkir = hitungOngkir(jarakBulat);
            resultEl.innerHTML = `
                <strong>Lokasi ditandai.</strong><br>
                Jarak: <span class="num">${jarakBulat} km</span><br>
                Estimasi ongkir: <span class="num">${rupiah(ongkir)}</span>
            `;

            if (line) map.removeLayer(line);
            line = L.polyline([[storeLat, storeLng], [lat, lng]], {
                color: '#f28c1b', weight: 3, dashArray: '6 6', opacity: .85,
            }).addTo(map);
            map.fitBounds(line.getBounds(), { padding: [40, 40] });
        }

        function setHome(lat, lng) {
            if (homeMarker) map.removeLayer(homeMarker);
            homeMarker = L.marker([lat, lng], { icon: homeIcon, draggable: true }).addTo(map);
            homeMarker.on('dragend', e => {
                const pos = e.target.getLatLng();
                lastLat = pos.lat; lastLng = pos.lng;
                updateResult(pos.lat, pos.lng);
            });
            lastLat = lat; lastLng = lng;
            if (btnSimpan) btnSimpan.disabled = false;
            updateResult(lat, lng);
        }

        map.on('click', e => setHome(e.latlng.lat, e.latlng.lng));

        document.getElementById('btnLokasiSaya')?.addEventListener('click', () => {
            if (! navigator.geolocation) { alert('Browser tidak mendukung geolokasi.'); return; }
            navigator.geolocation.getCurrentPosition(
                pos => setHome(pos.coords.latitude, pos.coords.longitude),
                err => alert('Gagal mengambil lokasi: ' + err.message),
                { enableHighAccuracy: true, timeout: 10000 }
            );
        });

        document.getElementById('btnResetPeta')?.addEventListener('click', () => {
            if (homeMarker) { map.removeLayer(homeMarker); homeMarker = null; }
            if (line)       { map.removeLayer(line); line = null; }
            lastLat = null; lastLng = null;
            if (btnSimpan) btnSimpan.disabled = true;
            map.setView([storeLat, storeLng], 13);
            document.getElementById('mapResult').innerHTML =
                'Klik peta atau tekan <strong>Gunakan Lokasi Saya</strong> untuk menandai lokasi rumah.';
        });

        btnSimpan?.addEventListener('click', () => {
            if (lastLat === null || lastLng === null) return;
            const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

            btnSimpan.disabled = true;
            btnSimpan.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Menyimpan...';

            fetch('{{ route('profile.location') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrf,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ latitude: lastLat, longitude: lastLng }),
            })
            .then(res => res.json())
            .then(data => {
                if (data.ok) {
                    btnSimpan.innerHTML = '<i class="fa-solid fa-check"></i> Tersimpan';
                    setTimeout(() => {
                        btnSimpan.disabled = false;
                        btnSimpan.innerHTML = '<i class="fa-solid fa-floppy-disk"></i> Simpan Lokasi ke Profil';
                    }, 1500);
                } else {
                    alert('Gagal simpan lokasi');
                    btnSimpan.disabled = false;
                    btnSimpan.innerHTML = '<i class="fa-solid fa-floppy-disk"></i> Simpan Lokasi ke Profil';
                }
            })
            .catch(err => {
                alert('Gagal: ' + err.message);
                btnSimpan.disabled = false;
                btnSimpan.innerHTML = '<i class="fa-solid fa-floppy-disk"></i> Simpan Lokasi ke Profil';
            });
        });
    })();
</script>
@endpush
@endsection