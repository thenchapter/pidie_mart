@extends('layouts.app')
@section('title', 'Profil Saya')

@section('content')
@php
    $u = $user ?? [];
    $initial = strtoupper(mb_substr($u['name'] ?? 'U', 0, 1));
    $kecList = $kecamatanList ?? config('pidiemart.kecamatan', []);
    $orders  = $orders ?? [];
    $stores  = $stores ?? [];
    $jmlPesanan = $totalPesanan ?? count($orders);

    // ringkasan status
    $statusCount = collect($orders)->groupBy('status')->map->count();
    $statusList = [
        'menunggu_konfirmasi' => ['Menunggu Konfirmasi', 'fa-hourglass-half', 'warning'],
        'diproses'            => ['Diproses',            'fa-box-open',       'info'],
        'dikirim'             => ['Dikirim',             'fa-truck-fast',     'primary'],
        'selesai'             => ['Selesai',             'fa-circle-check',   'success'],
        'batal'               => ['Dibatalkan',          'fa-circle-xmark',   'danger'],
    ];
@endphp

<style>
    .pf-wrap{ max-width: 1080px; margin: 0 auto; padding: 1rem; }

    /* HERO */
    .pf-hero{
        position: relative;
        background: linear-gradient(135deg, #1b5e20, #0f3b17);
        color: #fff;
        border-radius: 1.25rem;
        padding: 1.5rem;
        margin-bottom: 1rem;
        overflow: hidden;
        box-shadow: 0 24px 50px -30px #0f3b17aa;
        display: flex; align-items: center; gap: 1.25rem;
    }
    .pf-hero::before{
        content: ""; position: absolute; right: -80px; top: -80px;
        width: 260px; height: 260px; border-radius: 50%;
        background: var(--or); opacity: .22;
    }
    .pf-avatar{
        width: 84px; height: 84px; border-radius: 50%;
        background: linear-gradient(135deg, var(--or), var(--or-d));
        color: #1c1200; display: grid; place-items: center;
        font-size: 2.2rem; font-weight: 800;
        box-shadow: inset 0 0 0 3px #ffffff55, 0 12px 26px -14px #000a;
        flex-shrink: 0;
        border: 3px solid #ffffff33;
    }
    .pf-hero .meta{ min-width: 0; flex: 1; position: relative; z-index: 1; }
    .pf-hero .name{ font-size: 1.4rem; font-weight: 800; line-height: 1.1; }
    .pf-hero .email{ font-size: .9rem; color: #cfe3cb; }
    .pf-hero .tags{ margin-top: .5rem; display: flex; flex-wrap: wrap; gap: .4rem; }
    .pf-tag{
        font-size: .7rem; font-weight: 700; letter-spacing: .06em;
        padding: .25rem .65rem; border-radius: 999px;
        background: #ffffff1f; color: #fff;
        display: inline-flex; align-items: center; gap: .35rem;
    }
    .pf-tag i{ color: var(--or); }

    .pf-stats{
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: .75rem;
        margin-bottom: 1rem;
    }
    .pf-stat{
        background: #fff;
        border: 1px solid #e2efe0;
        border-radius: .9rem;
        padding: .85rem 1rem;
        display: flex; align-items: center; gap: .75rem;
        box-shadow: 0 14px 30px -26px #0f3b17aa;
    }
    .pf-stat .ic{
        width: 40px; height: 40px; border-radius: 12px;
        display: grid; place-items: center;
        color: #fff; font-size: 1rem;
        background: linear-gradient(135deg, var(--g7), var(--g9));
        flex-shrink: 0;
    }
    .pf-stat .ic.or{ background: linear-gradient(135deg, var(--or), var(--or-d)); color: #1c1200; }
    .pf-stat .val{ font-weight: 800; font-size: 1rem; line-height: 1.1; }
    .pf-stat .lbl{ font-size: .72rem; color: #6b7d6d; }

    .pf-grid{
        display: grid;
        grid-template-columns: 280px 1fr;
        gap: 1rem;
        align-items: start;
    }
    @media (max-width: 899.98px){
        .pf-grid{ grid-template-columns: 1fr; }
    }

    .pf-menu{
        background: #fff;
        border: 1px solid #e2efe0;
        border-radius: 1rem;
        padding: .6rem;
        box-shadow: 0 18px 40px -34px #0f3b17aa;
        position: sticky; top: .75rem;
    }
    .pf-menu .item{
        display: flex; align-items: center; gap: .75rem;
        padding: .75rem .8rem;
        border-radius: .7rem;
        color: var(--ink);
        text-decoration: none;
        font-size: .88rem;
        font-weight: 600;
        cursor: pointer;
        border: 0; background: transparent; width: 100%;
        text-align: left;
        transition: background .15s ease;
    }
    .pf-menu .item:hover{ background: var(--g0); }
    .pf-menu .item .ic{
        width: 32px; height: 32px; border-radius: 9px;
        display: grid; place-items: center;
        background: var(--g0); color: var(--g7);
        font-size: .85rem; flex-shrink: 0;
    }
    .pf-menu .item.active{
        background: linear-gradient(135deg, var(--g7), var(--g9));
        color: #fff;
    }
    .pf-menu .item.active .ic{
        background: #ffffff26; color: #fff;
    }
    .pf-menu .item .badge-mini{
        margin-left: auto;
        font-size: .68rem;
        font-weight: 700;
        padding: .12rem .5rem;
        border-radius: 999px;
        background: var(--g0);
        color: var(--g9);
    }
    .pf-menu .item.active .badge-mini{ background: #ffffff26; color: #fff; }

    .pf-panel{
        background: #fff;
        border: 1px solid #e2efe0;
        border-radius: 1rem;
        padding: 1.25rem;
        box-shadow: 0 18px 40px -34px #0f3b17aa;
        min-height: 320px;
    }
    .pf-panel h2{
        font-size: 1.05rem; font-weight: 800; margin: 0 0 1rem 0;
        display: flex; align-items: center; gap: .5rem;
    }
    .pf-panel h2 i{ color: var(--or); }

    .pf-field{ margin-bottom: .9rem; }
    .pf-field label{
        font-size: .78rem; font-weight: 700;
        color: #6b7d6d; margin-bottom: .25rem; display: block;
    }
    .pf-field label .text-danger{ color: #dc2626; }
    .pf-field input, .pf-field textarea, .pf-field select{
        width: 100%;
        border: 1px solid #d9e8d6;
        border-radius: .65rem;
        padding: .6rem .8rem;
        font-size: .9rem;
        background: #fbfefb;
        transition: border-color .15s ease, box-shadow .15s ease;
    }
    .pf-field input:focus, .pf-field textarea:focus, .pf-field select:focus{
        border-color: var(--g5);
        box-shadow: 0 0 0 3px #3d8b4022;
        outline: 0; background: #fff;
    }
    .pf-field input:disabled{ background: #f1f5f1; color: #6b7d6d; }
    .pf-note{ font-size: .75rem; color: #6b7d6d; margin-top: .2rem; }

    .pf-btn{
        display: inline-flex; align-items: center; justify-content: center; gap: .45rem;
        min-height: 44px; padding: .6rem 1.2rem;
        border-radius: .7rem; font-weight: 700; font-size: .88rem;
        border: 0; cursor: pointer;
    }
    .pf-btn.pm{ background: var(--g7); color: #fff; }
    .pf-btn.pm:hover{ background: var(--g9); }
    .pf-btn.or{ background: var(--or); color: #1c1200; }
    .pf-btn.or:hover{ background: var(--or-d); color: #fff; }

    .pf-tab{ display: none; }
    .pf-tab.active{ display: block; }

    /* PESANAN */
    .ord-card{
        border: 1px solid #e2efe0;
        border-radius: 1rem;
        padding: 1rem;
        margin-bottom: .85rem;
        background: #fff;
        transition: box-shadow .15s ease, border-color .15s ease;
    }
    .ord-card:hover{
        border-color: var(--g5);
        box-shadow: 0 14px 30px -22px #0f3b1766;
    }
    .ord-head{
        display: flex; justify-content: space-between; align-items: center;
        gap: .5rem; flex-wrap: wrap;
        margin-bottom: .5rem;
    }
    .ord-code{ font-size: .8rem; color: #6b7d6d; font-weight: 700; }
    .ord-status{
        font-size: .7rem; font-weight: 800; letter-spacing: .05em;
        padding: .25rem .65rem; border-radius: 999px; text-transform: uppercase;
        display: inline-flex; align-items: center; gap: .35rem;
    }
    .ord-status.warning{ background: #fde7c8; color: #8a3a0a; }
    .ord-status.info{ background: #dbeafe; color: #1e40af; }
    .ord-status.primary{ background: #dbeafe; color: #1d4ed8; }
    .ord-status.success{ background: #d9f2d6; color: #14531b; }
    .ord-status.danger{ background: #fde2d3; color: #8a3a0a; }

    .ord-store{ font-weight: 700; font-size: .92rem; }
    .ord-date{ font-size: .72rem; color: #6b7d6d; }

    .ord-items{
        display: flex; flex-direction: column; gap: .4rem;
        margin: .6rem 0;
    }
    .ord-item{
        display: flex; align-items: center; gap: .6rem;
        font-size: .85rem;
    }
    .ord-item .pic{
        width: 40px; height: 40px; border-radius: 8px;
        background: var(--g0); overflow: hidden; flex-shrink: 0;
        display: grid; place-items: center;
    }
    .ord-item .pic img{ width: 100%; height: 100%; object-fit: cover; }
    .ord-item .nm{ flex: 1; min-width: 0; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .ord-item .qty{ color: #6b7d6d; font-size: .78rem; }

    .ord-foot{
        display: flex; justify-content: space-between; align-items: center;
        gap: .5rem; flex-wrap: wrap;
        border-top: 1px dashed #e2efe0;
        padding-top: .65rem;
        margin-top: .35rem;
    }
    .ord-total{ font-weight: 800; color: var(--g7); font-size: 1rem; }
    .ord-total small{ font-weight: 500; color: #6b7d6d; font-size: .72rem; }

    .ord-action{
        font-size: .82rem; font-weight: 700;
        padding: .45rem 1rem; border-radius: .6rem;
        text-decoration: none;
        background: var(--g7); color: #fff;
    }
    .ord-action:hover{ background: var(--g9); color: #fff; }

    .ord-empty{
        text-align: center; padding: 2.5rem 1rem;
    }
    .ord-empty .em{ font-size: 3rem; opacity: .35; margin-bottom: .5rem; }
    .ord-empty h3{ font-size: 1rem; font-weight: 800; }
    .ord-empty p{ font-size: .85rem; color: #6b7d6d; }

    .ord-status-bar{
        display: flex; gap: .4rem; flex-wrap: wrap; margin-bottom: 1rem;
    }
    .ord-status-chip{
        font-size: .72rem; font-weight: 700; padding: .3rem .65rem;
        border-radius: 999px; border: 1px solid #e2efe0; background: #fff;
        display: inline-flex; align-items: center; gap: .35rem;
        color: var(--ink);
    }
    .ord-status-chip b{ color: var(--g7); }

    @media (max-width: 575.98px){
        .pf-wrap{ padding: .75rem; }
        .pf-hero{ padding: 1.1rem; border-radius: 1rem; gap: .9rem; }
        .pf-avatar{ width: 64px; height: 64px; font-size: 1.6rem; }
        .pf-hero .name{ font-size: 1.15rem; }
        .pf-stats{ grid-template-columns: 1fr; gap: .5rem; }
        .pf-stat{ padding: .65rem .75rem; }
        .pf-panel{ padding: 1rem; }
        .pf-menu{ position: static; }
        .ord-item .pic{ width: 34px; height: 34px; }
    }
</style>

<div class="pf-wrap">

    {{-- HEADER --}}
    <div class="pf-hero">
        <div class="pf-avatar">{{ $initial }}</div>
        <div class="meta">
            <div class="name">{{ $u['name'] ?? 'Pengguna' }}</div>
            <div class="email">{{ $u['email'] ?? '-' }}</div>
            <div class="tags">
                <span class="pf-tag"><i class="fa-solid fa-user"></i> {{ ucfirst($u['role'] ?? 'pembeli') }}</span>
                <span class="pf-tag"><i class="fa-solid fa-phone"></i> {{ $u['phone'] ?? '-' }}</span>
                <span class="pf-tag"><i class="fa-solid fa-location-dot"></i> {{ $u['kecamatan'] ?? 'Pidie' }}</span>
            </div>
        </div>
    </div>

    {{-- STATS --}}
    <div class="pf-stats">
        <div class="pf-stat">
            <span class="ic"><i class="fa-solid fa-bag-shopping"></i></span>
            <div>
                <div class="val">Pembeli</div>
                <div class="lbl">Peran akun</div>
            </div>
        </div>
        <div class="pf-stat">
            <span class="ic or"><i class="fa-solid fa-location-dot"></i></span>
            <div>
                <div class="val">{{ $u['kecamatan'] ?? '-' }}</div>
                <div class="lbl">Kecamatan</div>
            </div>
        </div>
        <div class="pf-stat">
            <span class="ic"><i class="fa-solid fa-receipt"></i></span>
            <div>
                <div class="val">{{ $jmlPesanan }}</div>
                <div class="lbl">Total pesanan</div>
            </div>
        </div>
    </div>

    <div class="pf-grid">

        {{-- MENU KIRI --}}
        <aside class="pf-menu">
            <button class="item" data-tab="pesanan">
                <span class="ic"><i class="fa-solid fa-bag-shopping"></i></span>
                Pesanan Saya
                @if($jmlPesanan > 0)
                    <span class="badge-mini">{{ $jmlPesanan }}</span>
                @endif
            </button>

            <button class="item active" data-tab="akun">
                <span class="ic"><i class="fa-solid fa-user-pen"></i></span> Data Akun
            </button>
            <button class="item" data-tab="password">
                <span class="ic"><i class="fa-solid fa-lock"></i></span> Ubah Kata Sandi
            </button>
            <button class="item" data-tab="info">
                <span class="ic"><i class="fa-solid fa-circle-info"></i></span> Info Akun
            </button>
        </aside>

        {{-- PANEL --}}
        <div class="pf-panel">

            {{-- TAB: PESANAN SAYA --}}
            <div class="pf-tab" id="tab-pesanan">
                <h2><i class="fa-solid fa-bag-shopping"></i> Pesanan Saya</h2>

                @if($jmlPesanan > 0)
                    <div class="ord-status-bar">
                        @foreach($statusList as $key => [$label, $icon, $cls])
                            @php $cnt = $statusCount[$key] ?? 0; @endphp
                            @if($cnt > 0)
                                <span class="ord-status-chip">
                                    <i class="fa-solid {{ $icon }}"></i>
                                    {{ $label }} <b>{{ $cnt }}</b>
                                </span>
                            @endif
                        @endforeach
                    </div>
                @endif

                @forelse($orders as $o)
                    @php
                        $items = collect($db->where('order_items', ['order_id' => $o['id']])) ?? collect();
                        $store = $stores[$o['store_id']] ?? null;
                        [$label, $icon, $cls] = $statusList[$o['status']] ?? ['Status', 'fa-circle', 'warning'];
                    @endphp
                    <div class="ord-card">
                        <div class="ord-head">
                            <div>
                                <div class="ord-store">{{ $store['name'] ?? 'Pidie Mart' }}</div>
                                <div class="ord-date">{{ $o['created_at'] ?? '-' }}</div>
                            </div>
                            <span class="ord-status {{ $cls }}">
                                <i class="fa-solid {{ $icon }}"></i> {{ $label }}
                            </span>
                        </div>

                        <div class="ord-items">
                            @foreach($items->take(2) as $it)
                                <div class="ord-item">
                                    <div class="pic">
                                        @if(!empty($it['photo']))
                                            <img src="{{ $it['photo'] }}" alt="">
                                        @else
                                            <i class="fa-solid fa-box text-muted"></i>
                                        @endif
                                    </div>
                                    <div class="nm">{{ $it['name'] ?? '-' }}</div>
                                    <div class="qty">x{{ $it['qty'] ?? 1 }}</div>
                                </div>
                            @endforeach
                            @if($items->count() > 2)
                                <div class="small text-muted">+{{ $items->count() - 2 }} produk lainnya</div>
                            @endif
                        </div>

                        <div class="ord-foot">
                            <div class="ord-total">
                                <small>Total</small><br>
                                {{ \App\Support\Fmt::rp($o['total'] ?? 0) }}
                            </div>
                            <a href="{{ route('orders.show', $o['id']) }}" class="ord-action">
                                Lihat Detail
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="ord-empty">
                        <div class="em">🛍️</div>
                        <h3>Belum ada pesanan</h3>
                        <p>Mulai belanja dan pesanan Anda akan tampil di sini.</p>
                        <a href="{{ route('home') }}#produk" class="pf-btn pm mt-2">
                            <i class="fa-solid fa-basket-shopping"></i> Mulai Belanja
                        </a>
                    </div>
                @endforelse
            </div>

            {{-- TAB: DATA AKUN --}}
            <div class="pf-tab active" id="tab-akun">
                <h2><i class="fa-solid fa-user-pen"></i> Data Akun</h2>
                <form method="post" action="{{ route('profile.update') }}">
                    @csrf

                    <div class="pf-field">
                        <label>Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" name="name"
                               value="{{ old('name', $u['name'] ?? '') }}"
                               required minlength="3" maxlength="100"
                               placeholder="Contoh: Budi Santoso">
                        <div class="pf-note">Hanya huruf, spasi, titik, dan tanda hubung.</div>
                    </div>

                    <div class="pf-field">
                        <label>Email</label>
                        <input type="email" value="{{ $u['email'] ?? '' }}" disabled>
                        <div class="pf-note">Email tidak dapat diubah.</div>
                    </div>

                    <div class="pf-field">
                        <label>No. HP <span class="text-danger">*</span></label>
                        <input type="tel" name="phone"
                               value="{{ old('phone', $u['phone'] ?? '') }}"
                               required
                               placeholder="081234567890">
                        <div class="pf-note">Contoh: 081234567890 atau +6281234567890.</div>
                    </div>

                    <div class="pf-field">
                        <label>Alamat Lengkap <span class="text-danger">*</span></label>
                        <textarea name="alamat" rows="3" required minlength="10" maxlength="255"
                                  placeholder="Nama jalan, nomor rumah, RT/RW, patokan">{{ old('alamat', $u['alamat'] ?? '') }}</textarea>
                    </div>

                    <div class="pf-field">
                        <label>Kecamatan <span class="text-danger">*</span></label>
                        <select name="kecamatan" required>
                            <option value="">-- Pilih Kecamatan --</option>
                            @foreach($kecList as $kec)
                                <option value="{{ $kec }}" {{ old('kecamatan', $u['kecamatan'] ?? '') === $kec ? 'selected' : '' }}>
                                    {{ $kec }}
                                </option>
                            @endforeach
                        </select>
                        <div class="pf-note">Pilih kecamatan tempat Anda tinggal.</div>
                    </div>

                    <button class="pf-btn pm w-100">
                        <i class="fa-solid fa-floppy-disk"></i> Simpan Perubahan
                    </button>
                </form>
            </div>

            {{-- TAB: PASSWORD --}}
            <div class="pf-tab" id="tab-password">
                <h2><i class="fa-solid fa-lock"></i> Ubah Kata Sandi</h2>
                <form method="post" action="{{ route('password.update') }}">
                    @csrf

                    <div class="pf-field">
                        <label>Kata Sandi Lama <span class="text-danger">*</span></label>
                        <input type="password" name="current_password" required autocomplete="current-password">
                    </div>

                    <div class="pf-field">
                        <label>Kata Sandi Baru <span class="text-danger">*</span></label>
                        <input type="password" name="password" required minlength="8" autocomplete="new-password">
                        <div class="pf-note">Minimal 8 karakter.</div>
                    </div>

                    <div class="pf-field">
                        <label>Ulangi Kata Sandi Baru <span class="text-danger">*</span></label>
                        <input type="password" name="password_confirmation" required minlength="8" autocomplete="new-password">
                    </div>

                    <button class="pf-btn or w-100">
                        <i class="fa-solid fa-key"></i> Ubah Kata Sandi
                    </button>
                </form>
            </div>

            {{-- TAB: INFO --}}
            <div class="pf-tab" id="tab-info">
                <h2><i class="fa-solid fa-circle-info"></i> Info Akun</h2>
                <div class="pf-note mb-3">
                    Terdaftar sejak: <strong>{{ $u['created_at'] ?? '-' }}</strong><br>
                    Terakhir diperbarui: <strong>{{ $u['updated_at'] ?? '-' }}</strong>
                </div>
                <div class="pf-note">
                    Akun ini digunakan untuk berbelanja di Pidie Mart. Pastikan data kontak selalu terbaru agar kurir mudah menghubungi Anda.
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    (function () {
        const buttons = document.querySelectorAll('.pf-menu .item[data-tab]');
        const tabs    = document.querySelectorAll('.pf-tab');

        buttons.forEach(btn => {
            btn.addEventListener('click', () => {
                buttons.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');

                const target = btn.dataset.tab;
                tabs.forEach(t => t.classList.remove('active'));
                document.getElementById('tab-' + target)?.classList.add('active');
            });
        });
    })();
</script>
@endpush
@endsection