<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'Pidie Mart') · Pidie Mart</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600;12..96,800&family=Figtree:wght@400;500;600&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
<link href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" rel="stylesheet">
<style>
:root{
    --g9:#0f3b17;--g7:#1b5e20;--g5:#3d8b40;--g1:#dcefd8;--g0:#f3f9f1;
    --or:#f28c1b;--or-d:#d97706;--ink:#1c2a1e;
    --bs-body-font-family:'Figtree',system-ui,sans-serif;
    --bs-body-color:var(--ink);
    --bs-link-color:var(--g7);
    --bs-link-hover-color:var(--g9);
}
h1,h2,h3,h4,h5,.brand{font-family:'Bricolage Grotesque',sans-serif;font-weight:800;letter-spacing:-.015em}
.pm-nav .nav-link{color:#cfe3cb}.pm-nav .nav-link:hover,.pm-nav .nav-link.active{color:#fff}
.brand{color:#fff;font-size:1.4rem;display:flex;align-items:center;gap:.5rem}
.brand .mark{width:34px;height:34px;border-radius:10px;background:var(--or);color:#1c1200;display:grid;place-items:center;font-size:1rem}
.btn-pm{background:var(--g7);border-color:var(--g7);color:#fff}.btn-pm:hover,.btn-pm:focus{background:var(--g9);border-color:var(--g9);color:#fff}
.btn-or{background:var(--or);border-color:var(--or);color:#1c1200;font-weight:600}.btn-or:hover{background:var(--or-d);border-color:var(--or-d);color:#fff}
.btn:focus-visible,.form-control:focus,.form-select:focus,a:focus-visible{outline:3px solid #f28c1b88;outline-offset:2px;box-shadow:none}

/* NAVBAR PROFESIONAL */
.pm-navbar{position:sticky;top:0;z-index:1040;background:linear-gradient(180deg,#0f3b17 0%,#0c3112 100%);box-shadow:0 10px 30px -22px #000a;transition:box-shadow .25s ease,background .25s ease}
.pm-navbar.scrolled{box-shadow:0 18px 40px -22px #000c;background:linear-gradient(180deg,#0d3413 0%,#0a2a10 100%)}
.pm-navbar .container{display:flex;align-items:center;justify-content:space-between;gap:1rem;min-height:68px}
.pm-brand{display:inline-flex;align-items:center;gap:.65rem;color:#fff;text-decoration:none;font-family:'Bricolage Grotesque',sans-serif;font-weight:800;font-size:1.3rem;letter-spacing:-.015em;position:relative}
.pm-brand:hover{color:#fff}
.pm-brand .mark{position:relative;width:40px;height:40px;border-radius:12px;display:grid;place-items:center;background:linear-gradient(135deg,var(--or),var(--or-d));color:#1c1200;font-size:1.05rem;box-shadow:inset 0 0 0 2px #ffffff33,0 12px 24px -14px #f28c1baa;flex-shrink:0;transition:transform .25s ease}
.pm-brand:hover .mark{transform:scale(1.05) rotate(-3deg)}
.pm-brand .mark::after{content:"";position:absolute;inset:-4px;border-radius:16px;border:1px solid #f28c1b55;opacity:0;transition:opacity .25s ease}
.pm-brand:hover .mark::after{opacity:1}
.pm-brand .brand-text{display:flex;flex-direction:column;line-height:1.05}
.pm-brand .brand-text small{font-family:'Figtree',sans-serif;font-weight:500;font-size:.68rem;color:#8fb68a;letter-spacing:.12em;text-transform:uppercase;margin-top:.15rem}

.pm-menu{display:flex;align-items:center;gap:.25rem;margin:0 auto;padding:0;list-style:none}
.pm-menu .nav-link{position:relative;color:#cfe3cb;font-size:.88rem;font-weight:600;padding:.55rem .9rem;border-radius:.65rem;transition:color .18s ease,background .18s ease}
.pm-menu .nav-link:hover{color:#fff;background:#ffffff14}
.pm-menu .nav-link::after{content:"";position:absolute;left:50%;bottom:.25rem;transform:translateX(-50%) scaleX(0);width:22px;height:2px;border-radius:99px;background:var(--or);transition:transform .22s ease;transform-origin:center}
.pm-menu .nav-link:hover::after,.pm-menu .nav-link.active::after{transform:translateX(-50%) scaleX(1)}
.pm-menu .nav-link.active{color:#fff}

.pm-right{display:flex;align-items:center;gap:.6rem}
.pm-user{display:inline-flex;align-items:center;gap:.5rem;padding:.3rem .75rem .3rem .35rem;border-radius:999px;background:#ffffff12;border:1px solid #ffffff1c;color:#eaf5e6;font-size:.8rem;font-weight:600;line-height:1;max-width:180px}
.pm-user .avatar{width:26px;height:26px;border-radius:50%;background:linear-gradient(135deg,var(--or),var(--or-d));color:#1c1200;display:grid;place-items:center;font-size:.7rem;font-weight:800;flex-shrink:0}
.pm-user .nm{white-space:nowrap;overflow:hidden;text-overflow:ellipsis}

.pm-btn-cart{display:inline-flex;align-items:center;gap:.45rem;padding:.5rem .85rem;border-radius:.7rem;background:linear-gradient(135deg,var(--or),var(--or-d));color:#1c1200;font-weight:800;font-size:.82rem;text-decoration:none;box-shadow:0 12px 24px -14px #d97706cc;transition:transform .18s ease,box-shadow .18s ease;position:relative}
.pm-btn-cart:hover{color:#1c1200;transform:translateY(-1px);box-shadow:0 16px 28px -14px #d97706dd}
.pm-btn-cart .badge{position:absolute;top:-6px;right:-6px;min-width:18px;height:18px;padding:0 .35rem;border-radius:99px;background:#dc2626;color:#fff;font-size:.65rem;font-weight:800;display:grid;place-items:center;border:2px solid #0f3b17}

.pm-btn-outline{display:inline-flex;align-items:center;gap:.4rem;padding:.45rem .85rem;border-radius:.65rem;border:1px solid #ffffff33;background:transparent;color:#eaf5e6;font-size:.8rem;font-weight:700;text-decoration:none;transition:background .18s ease,border-color .18s ease,color .18s ease}
.pm-btn-outline:hover{background:#ffffff14;border-color:#ffffff55;color:#fff}
.pm-btn-outline.is-logout{border-color:transparent;padding:.45rem .6rem;color:#cfe3cb}
.pm-btn-outline.is-logout:hover{background:#ffffff1a;color:#fff}

.pm-navbar .navbar-toggler{border:1px solid #ffffff33;border-radius:.65rem;padding:.35rem .55rem;background:#ffffff10}
.pm-navbar .navbar-toggler:focus{box-shadow:none}
.pm-navbar .navbar-toggler-icon{background-image:url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='%23eaf5e6' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e")}

@media (max-width:991.98px){
    .pm-navbar .navbar-collapse{margin-top:.75rem;padding:.75rem;border-radius:1rem;background:#0a2a10;border:1px solid #ffffff14;box-shadow:0 24px 44px -26px #000d}
    .pm-menu{flex-direction:column;align-items:stretch;margin:.25rem 0 .75rem;gap:.25rem}
    .pm-menu .nav-link{display:flex;align-items:center;justify-content:space-between;padding:.7rem .85rem;border-radius:.6rem;font-size:.95rem}
    .pm-menu .nav-link::after{display:none}
    .pm-menu .nav-link.active,.pm-menu .nav-link:hover{background:#ffffff12}
    .pm-right{flex-direction:column;align-items:stretch;gap:.5rem;border-top:1px solid #ffffff14;padding-top:.75rem}
    .pm-user{max-width:none}
    .pm-btn-cart{justify-content:center}
    .pm-btn-outline{justify-content:center}
}

.admin-menu{display:flex;flex-wrap:wrap;gap:.5rem;margin-bottom:1.5rem}
.admin-menu a{display:inline-flex;align-items:center;gap:.5rem;padding:.5rem 1rem;border-radius:.6rem;font-size:.9rem;font-weight:600;text-decoration:none;border:1px solid #d9e8d6;background:#fff;color:var(--ink);transition:background .15s ease,border-color .15s ease,transform .15s ease}
.admin-menu a:hover{border-color:var(--g5);background:var(--g0);transform:translateY(-1px)}
.admin-menu a.active{background:var(--g7);border-color:var(--g7);color:#fff}

.hero{background:var(--g9);color:#fff;position:relative;overflow:hidden}
.hero::after{content:"";position:absolute;right:-120px;top:-140px;width:420px;height:420px;border-radius:50%;background:var(--g7);opacity:.55;pointer-events:none}
.hero .container{position:relative;z-index:1}
.hero h1{font-size:clamp(2.3rem,5.6vw,3.9rem);line-height:1.02}
.hero .lead{color:#c3dcbf;max-width:32rem;font-size:1.1rem}
.status{display:inline-flex;align-items:center;gap:.5rem;padding:.3rem .8rem;border-radius:2rem;font-size:.9rem;font-weight:600}
.status i{font-size:.55rem}
.status.on{background:#d9f2d6;color:#14531b}.status.off{background:#fde2d3;color:#8a3a0a}
.pm-search{background:#fff;border-radius:.8rem;padding:.4rem;display:flex;gap:.4rem;max-width:32rem}
.pm-search input{border:0;box-shadow:none}
.mapcard{background:#fff;border-radius:1rem;padding:.5rem;box-shadow:0 18px 50px -20px #000a}
#heromap{height:clamp(300px,46vw,400px);border-radius:.7rem;z-index:0}
.mapres{display:flex;gap:.75rem;align-items:center;justify-content:space-between;flex-wrap:wrap;padding:.7rem .6rem .3rem;color:var(--ink);font-size:.95rem}
.mapres strong{color:var(--g7)}
.shop-pin{width:40px;height:40px;border-radius:50% 50% 50% 8%;transform:rotate(-45deg);background:var(--or);display:grid;place-items:center;box-shadow:0 4px 10px #0006;border:3px solid #fff}
.shop-pin i{transform:rotate(45deg);color:#1c1200;font-size:1rem}
.home-pin{width:16px;height:16px;border-radius:50%;background:var(--g7);border:3px solid #fff;box-shadow:0 0 0 2px var(--g7)}

.cat-row{display:flex;gap:.75rem;overflow-x:auto;padding-bottom:.5rem;scroll-snap-type:x proximity}
.cat-tile{flex:0 0 auto;scroll-snap-align:start;width:112px;text-align:center;text-decoration:none;color:var(--ink);padding:.8rem .4rem;border-radius:.9rem;border:1px solid #d9e8d6;background:#fff}
.cat-tile .ic{width:48px;height:48px;border-radius:14px;margin:0 auto .4rem;display:grid;place-items:center;font-size:1.3rem}
.cat-tile small{color:#6b7d6d}
.cat-tile:hover{border-color:var(--g5)}
.cat-tile.active{background:var(--g7);border-color:var(--g7);color:#fff}.cat-tile.active small{color:#cfe3cb}
.tone-0{background:#dcefd8;color:#1b5e20}.tone-1{background:#fde7c8;color:#a85a00}.tone-2{background:#e9f3d8;color:#41701f}.tone-3{background:#fff0d4;color:#c2700a}

.pm-prod{border:1px solid #d9e8d6;border-radius:1rem;overflow:hidden;background:#fff;height:100%;display:flex;flex-direction:column;transition:transform .18s ease,box-shadow .18s ease,border-color .18s ease;box-shadow:0 8px 22px -20px #0f3b1755}
.pm-prod:hover{border-color:var(--g5);transform:translateY(-3px);box-shadow:0 16px 34px -22px #0f3b1777}
.pm-thumb{position:relative;width:100%;aspect-ratio:4/3;background:linear-gradient(180deg,#f3f9f1,#e8f3e5);display:grid;place-items:center;overflow:hidden}
.pm-thumb img{width:100%;height:100%;object-fit:contain;padding:.45rem;display:block}
.pm-tile{height:100%;width:100%;display:grid;place-items:center;font-size:2.8rem;background:linear-gradient(180deg,#f3f9f1,#e8f3e5)}
.pm-img{height:132px;width:100%;object-fit:contain;background:var(--g0);padding:.4rem;display:block}
.pm-price{color:var(--g7);font-weight:700;font-size:1.1rem}
.pm-prod a.name{color:var(--ink);text-decoration:none;font-weight:600}
.pm-prod a.name:hover{color:var(--g7)}
.pm-prod .stretched::after{content:"";position:absolute;inset:0}
.pm-prod form{position:relative;z-index:2}

.steps{counter-reset:s;display:grid;gap:1rem;grid-template-columns:repeat(auto-fit,minmax(220px,1fr))}
.steps li{list-style:none;counter-increment:s;background:var(--g0);border-radius:.9rem;padding:1.1rem 1.1rem 1.1rem 3.6rem;position:relative}
.steps li::before{content:counter(s);position:absolute;left:1rem;top:1rem;width:2rem;height:2rem;border-radius:50%;background:var(--g7);color:#fff;display:grid;place-items:center;font-weight:700}

.pm-footer{background:var(--g9);color:#b5d1b1}
.badge-open{background:#d9f2d6;color:#14531b}.badge-closed{background:#fde2d3;color:#8a3a0a}
.table>:not(caption)>*>*{vertical-align:middle}
.chip{display:inline-block;padding:.25rem .8rem;border-radius:2rem;background:var(--g1);color:var(--g9);font-size:.9rem}
@media (prefers-reduced-motion:reduce){*{transition:none!important;scroll-behavior:auto!important}}

/* ============================================================
   RESPONSIVE GLOBAL — RAPI DI HP
   ============================================================ */
@media (max-width: 575.98px) {
    .container { padding-left: 12px; padding-right: 12px; }
    .container.py-4 { padding-top: 1rem !important; padding-bottom: 1rem !important; }
    .container.py-3 { padding-top: .75rem !important; padding-bottom: .75rem !important; }

    h1 { font-size: 1.4rem !important; }
    h2 { font-size: 1.15rem !important; }
    h3 { font-size: 1.05rem !important; }
    .h4 { font-size: 1.15rem !important; }
    .h5 { font-size: 1rem !important; }

    .btn { min-height: 42px; font-size: .85rem; }
    .btn-sm { min-height: 36px; padding: .35rem .75rem; }

    .card-body { padding: 1rem; }
    .form-control, .form-select { font-size: .9rem; }

    .table > :not(caption) > * > * {
        padding: .5rem .4rem;
        font-size: .82rem;
    }

    .modal-dialog { margin: .5rem; }
    .modal-body { padding: 1rem; }
    .modal-header, .modal-footer { padding: .75rem 1rem; }

    .alert { font-size: .82rem; padding: .65rem .85rem; }

    .admin-menu {
        overflow-x: auto;
        flex-wrap: nowrap;
        padding-bottom: .35rem;
        -webkit-overflow-scrolling: touch;
        scrollbar-width: thin;
    }
    .admin-menu a {
        flex: 0 0 auto;
        font-size: .78rem;
        padding: .45rem .75rem;
        white-space: nowrap;
    }

    .pm-footer { padding: 1rem 0; font-size: .78rem; }
    .pm-footer .container { flex-direction: column; gap: .25rem; }

    .pm-navbar .container { min-height: 60px; }
    .pm-brand { font-size: 1.1rem; }
    .pm-brand .mark { width: 36px; height: 36px; border-radius: 10px; }
    .pm-brand .brand-text small { font-size: .6rem; }

    section, .py-5 { padding-top: 1.5rem !important; padding-bottom: 1.5rem !important; }

    .row.g-3 { --bs-gutter-x: .6rem; --bs-gutter-y: .6rem; }

    .d-flex.flex-wrap .btn { flex: 1 1 auto; }

    .ct-qty button, .ct-qty input { height: 32px; }
    .pd-qty button, .pd-qty input { height: 42px; }
}
</style>
</head>
<body class="d-flex flex-column min-vh-100">

{{-- ================= INTRO SPEKTAKULER (sekali per sesi) ================= --}}
<div id="pmIntro" class="d-none" aria-hidden="true">
    <div class="ring"></div>
    <div class="ring r2"></div>
    <div class="ring r3"></div>

    <span class="spark" style="left:12%; top:20%; animation-delay:.1s"></span>
    <span class="spark" style="left:82%; top:24%; animation-delay:.5s"></span>
    <span class="spark" style="left:22%; top:78%; animation-delay:.9s"></span>
    <span class="spark" style="left:76%; top:72%; animation-delay:1.2s"></span>
    <span class="spark" style="left:50%; top:12%; animation-delay:1.6s"></span>

    <div class="logo-wrap">
        <div class="mark"><i class="fa-solid fa-basket-shopping"></i></div>
        <div class="brand-name" id="pmIntroName"></div>
        <div class="tagline">Belanja Dekat, Antar Sampai Rumah</div>
        <div class="progress"><i></i></div>
    </div>
</div>

{{-- ================= NAVBAR ================= --}}
<nav class="navbar navbar-expand-lg pm-navbar navbar-dark">
    <div class="container">

        <a class="pm-brand" href="{{ route('home') }}">
            <span class="mark"><i class="fa-solid fa-basket-shopping"></i></span>
            <span class="brand-text">
                Pidie Mart
                <small>Belanja Harian</small>
            </span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#pmNav" aria-label="Menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="pmNav">
            <ul class="pm-menu me-auto">
                @if(!$authUser || $authUser['role']==='pembeli')
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}#produk">Belanja</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#peta">Peta antar</a></li>
                @endif

                @if($authUser && $authUser['role']==='pembeli')
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('orders*') ? 'active' : '' }}" href="{{ route('orders') }}">Pesanan saya</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('profile*') ? 'active' : '' }}" href="{{ route('profile') }}">Profil saya</a></li>
                @elseif($authUser && $authUser['role']==='pemilik')
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('owner.dashboard') ? 'active' : '' }}" href="{{ route('owner.dashboard') }}">Pesanan</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('owner.products') ? 'active' : '' }}" href="{{ route('owner.products') }}">Produk</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('owner.couriers') ? 'active' : '' }}" href="{{ route('owner.couriers') }}">Kurir</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('owner.profile') ? 'active' : '' }}" href="{{ route('owner.profile') }}">Profil toko</a></li>
                @elseif($authUser && $authUser['role']==='kurir')
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('courier.index') ? 'active' : '' }}" href="{{ route('courier.index') }}">Tugas antar</a></li>
                @endif
            </ul>

            <div class="pm-right">
                @if($authUser && $authUser['role']==='pembeli')
                    <a class="pm-btn-cart" href="{{ route('cart') }}">
                        <i class="fa-solid fa-basket-shopping"></i> Keranjang
                        @if(!empty($cartCount))
                            <span class="badge">{{ $cartCount }}</span>
                        @endif
                    </a>
                @endif

                @if($authUser)
                    <span class="pm-user d-none d-lg-inline-flex">
                        <span class="avatar">{{ strtoupper(mb_substr($authUser['name'] ?? 'U', 0, 1)) }}</span>
                        <span class="nm">{{ $authUser['name'] }}</span>
                    </span>
                    <form method="post" action="{{ route('logout') }}" class="d-inline">
                        @csrf
                        <button class="pm-btn-outline is-logout" title="Keluar">
                            <i class="fa-solid fa-arrow-right-from-bracket"></i>
                            <span class="d-lg-none">Keluar</span>
                        </button>
                    </form>
                @else
                    <a class="pm-btn-outline" href="{{ route('login') }}">
                        <i class="fa-solid fa-right-to-bracket"></i> Masuk
                    </a>
                    <a class="pm-btn-cart" href="{{ route('register') }}">
                        <i class="fa-solid fa-user-plus"></i> Daftar
                    </a>
                @endif
            </div>
        </div>

    </div>
</nav>

<main class="flex-grow-1">
    @if(session('ok') || session('error') || $errors->any())
        <div class="container mt-3">
            @if(session('ok'))<div class="alert alert-success mb-2">{{ session('ok') }}</div>@endif
            @if(session('error'))<div class="alert alert-danger mb-2">{{ session('error') }}</div>@endif
            @if($errors->any())<div class="alert alert-danger mb-2"><ul class="mb-0 ps-3">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif
        </div>
    @endif

    @if($authUser && $authUser['role']==='admin')
        <div class="container mt-3">
            <div class="admin-menu">
                <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i class="fa-solid fa-gauge"></i> Dashboard</a>
                <a href="{{ route('admin.users') }}" class="{{ request()->routeIs('admin.users') ? 'active' : '' }}"><i class="fa-solid fa-users"></i> User</a>
                <a href="{{ route('admin.categories') }}" class="{{ request()->routeIs('admin.categories') ? 'active' : '' }}"><i class="fa-solid fa-tags"></i> Kategori</a>
                <a href="{{ route('admin.products') }}" class="{{ request()->routeIs('admin.products') ? 'active' : '' }}"><i class="fa-solid fa-box"></i> Produk</a>
                <a href="{{ route('admin.orders') }}" class="{{ request()->routeIs('admin.orders') ? 'active' : '' }}"><i class="fa-solid fa-receipt"></i> Pesanan</a>
                <a href="{{ route('admin.couriers') }}" class="{{ request()->routeIs('admin.couriers*') ? 'active' : '' }}"><i class="fa-solid fa-motorcycle"></i> Kurir</a>
                <a href="{{ route('admin.store') }}" class="{{ request()->routeIs('admin.store') ? 'active' : '' }}"><i class="fa-solid fa-store"></i> Toko</a>
            </div>
        </div>
    @endif

    @yield('content')
</main>

<footer class="pm-footer mt-5 py-4">
    <div class="container d-flex flex-wrap justify-content-between gap-2 small">
        <div><strong class="text-white">Pidie Mart</strong> · Belanja Dekat, Antar Sampai Rumah!</div>
        <div>Toko kebutuhan harian untuk warga Kabupaten Pidie, Aceh</div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
    (function () {
        const nav = document.querySelector('.pm-navbar');
        if (!nav) return;
        const onScroll = () => nav.classList.toggle('scrolled', window.scrollY > 12);
        onScroll();
        window.addEventListener('scroll', onScroll, { passive: true });
    })();

    (function () {
        const intro = document.getElementById('pmIntro');
        if (!intro) return;

        if (sessionStorage.getItem('pmIntroShown')) {
            intro.remove();
            return;
        }

        intro.classList.remove('d-none');
        sessionStorage.setItem('pmIntroShown', '1');

        const nameEl = document.getElementById('pmIntroName');
        const text = 'Pidie Mart';
        if (nameEl) {
            [...text].forEach((ch, i) => {
                const span = document.createElement('span');
                span.textContent = ch === ' ' ? '\u00A0' : ch;
                span.style.animationDelay = (0.25 + i * 0.06) + 's';
                nameEl.appendChild(span);
            });
        }

        setTimeout(() => {
            intro.classList.add('hide');
            setTimeout(() => intro.remove(), 1000);
        }, 3200);
    })();
</script>

@stack('scripts')
</body>
</html>