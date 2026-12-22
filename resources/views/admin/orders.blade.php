@extends('admin._layout')
@section('title', 'Kelola Pesanan')

@section('admin-content')
@php
    $statusList = [
        'menunggu_konfirmasi' => ['Menunggu Konfirmasi', 'warning',  'fa-hourglass-half'],
        'diterima'            => ['Diterima',            'info',     'fa-hand'],
        'diproses'            => ['Diproses',            'info',     'fa-box-open'],
        'siap'                => ['Siap Diambil',        'primary',  'fa-box'],
        'diantar'             => ['Sedang Diantar',      'primary',  'fa-truck-fast'],
        'selesai'             => ['Selesai',             'success',  'fa-circle-check'],
        'ditolak'             => ['Ditolak',             'danger',   'fa-circle-xmark'],
        'dibatalkan'          => ['Dibatalkan',          'secondary','fa-circle-xmark'],
    ];

    $statusCount = collect($orders)->groupBy('status')->map->count();
    $stores = $stores ?? collect();
    $users  = $users ?? collect();
@endphp

<style>
    .ao-wrap{ display: flex; flex-direction: column; gap: 1rem; }

    .ao-stats{
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: .75rem;
    }
    @media (max-width: 767.98px){ .ao-stats{ grid-template-columns: repeat(2, 1fr); } }
    .ao-stat{
        background: #fff; border: 1px solid #e2efe0; border-radius: 1rem;
        padding: .85rem 1rem; display: flex; align-items: center; gap: .7rem;
        box-shadow: 0 14px 30px -26px #0f3b17aa;
    }
    .ao-stat .ic{
        width: 40px; height: 40px; border-radius: 12px;
        display: grid; place-items: center; color: #fff;
        background: linear-gradient(135deg, var(--g7), var(--g9));
        font-size: 1rem; flex-shrink: 0;
    }
    .ao-stat .ic.or{ background: linear-gradient(135deg, var(--or), var(--or-d)); color: #1c1200; }
    .ao-stat .val{ font-weight: 800; font-size: 1.15rem; line-height: 1; }
    .ao-stat .lbl{ font-size: .72rem; color: #6b7d6d; margin-top: .15rem; }

    .ao-filter{ display: flex; flex-wrap: wrap; gap: .4rem; }
    .ao-filter a{
        display: inline-flex; align-items: center; gap: .35rem;
        padding: .45rem .8rem; border-radius: 999px;
        background: #fff; border: 1px solid #e2efe0;
        font-size: .78rem; font-weight: 700;
        color: var(--ink); text-decoration: none;
    }
    .ao-filter a:hover{ border-color: var(--g5); background: var(--g0); }
    .ao-filter a.active{ background: var(--g7); border-color: var(--g7); color: #fff; }
    .ao-filter a .num{
        background: #ffffff40; padding: .05rem .45rem; border-radius: 99px;
        font-size: .7rem;
    }
    .ao-filter a:not(.active) .num{ background: var(--g0); color: var(--g9); }

    .ao-card{
        background: #fff; border: 1px solid #e2efe0; border-radius: 1rem;
        padding: 1rem; box-shadow: 0 18px 40px -34px #0f3b17aa;
        margin-bottom: .85rem;
        transition: box-shadow .15s ease, border-color .15s ease;
    }
    .ao-card:hover{ border-color: var(--g5); box-shadow: 0 22px 46px -30px #0f3b1799; }

    .ao-head{
        display: flex; flex-wrap: wrap; justify-content: space-between;
        align-items: center; gap: .5rem; margin-bottom: .5rem;
    }
    .ao-code{ font-size: .78rem; color: #6b7d6d; font-weight: 700; }
    .ao-date{ font-size: .72rem; color: #6b7d6d; }

    .ao-status{
        display: inline-flex; align-items: center; gap: .35rem;
        padding: .25rem .65rem; border-radius: 999px;
        font-size: .68rem; font-weight: 800; text-transform: uppercase;
        letter-spacing: .05em;
    }
    .ao-status.warning{ background: #fde7c8; color: #8a3a0a; }
    .ao-status.info{ background: #dbeafe; color: #1e40af; }
    .ao-status.primary{ background: #dbeafe; color: #1d4ed8; }
    .ao-status.success{ background: #d9f2d6; color: #14531b; }
    .ao-status.danger{ background: #fde2d3; color: #8a3a0a; }
    .ao-status.secondary{ background: #e5e7eb; color: #374151; }

    .ao-info{
        display: grid; grid-template-columns: repeat(4, 1fr); gap: .75rem;
        font-size: .85rem; margin-bottom: .65rem;
    }
    @media (max-width: 767.98px){ .ao-info{ grid-template-columns: 1fr 1fr; } }
    .ao-info .lbl{ font-size: .68rem; color: #6b7d6d; text-transform: uppercase; letter-spacing: .06em; font-weight: 700; }
    .ao-info .val{ font-weight: 700; line-height: 1.25; }

    .ao-items{
        border-top: 1px dashed #e2efe0;
        padding-top: .65rem; margin-bottom: .65rem;
        font-size: .82rem;
    }
    .ao-item{
        display: flex; justify-content: space-between; gap: .5rem;
        padding: .25rem 0;
    }
    .ao-item .nm{ color: var(--ink); }
    .ao-item .nm b{ color: var(--g7); }
    .ao-item .pr{ color: #6b7d6d; }

    .ao-total{
        display: flex; justify-content: space-between; align-items: center;
        border-top: 1px dashed #e2efe0;
        padding-top: .65rem;
        margin-bottom: .65rem;
        font-weight: 800; color: var(--g7); font-size: 1rem;
    }
    .ao-total small{ font-weight: 500; color: #6b7d6d; font-size: .72rem; }

    .ao-actions{
        display: flex; gap: .45rem; flex-wrap: wrap;
        align-items: center; justify-content: flex-end;
    }
    .ao-btn{
        display: inline-flex; align-items: center; justify-content: center; gap: .4rem;
        padding: .5rem 1rem; border-radius: .65rem;
        font-weight: 700; font-size: .82rem; border: 0; cursor: pointer;
        text-decoration: none;
        transition: transform .15s ease, box-shadow .15s ease;
    }
    .ao-btn.primary{ background: linear-gradient(135deg, var(--g7), var(--g9)); color: #fff; box-shadow: 0 12px 22px -14px #0f3b17aa; }
    .ao-btn.primary:hover{ transform: translateY(-1px); box-shadow: 0 16px 28px -14px #0f3b17dd; }
    .ao-btn.orange{ background: linear-gradient(135deg, var(--or), var(--or-d)); color: #1c1200; box-shadow: 0 12px 22px -14px #d97706cc; }
    .ao-btn.orange:hover{ transform: translateY(-1px); box-shadow: 0 16px 28px -14px #d97706dd; }
    .ao-btn.ghost{ background: transparent; border: 1px solid #d9e8d6; color: var(--ink); }
    .ao-btn.ghost:hover{ background: var(--g0); }
    .ao-btn.danger{ background: transparent; border: 1px solid #fecaca; color: #dc2626; }
    .ao-btn.danger:hover{ background: #fde2d3; }

    .ao-empty{
        text-align: center; padding: 3rem 1rem;
        background: #fff; border: 1px solid #e2efe0; border-radius: 1rem;
    }
    .ao-empty .em{ font-size: 3.5rem; opacity: .35; margin-bottom: .5rem; }
    .ao-empty h3{ font-size: 1rem; font-weight: 800; }
    .ao-empty p{ font-size: .85rem; color: #6b7d6d; }

    @media (max-width: 575.98px){
        .ao-actions .ao-btn{ width: 100%; }
        .ao-total{ font-size: .95rem; }
    }
</style>

<div class="ao-wrap">

    {{-- RINGKASAN --}}
    <div class="ao-stats">
        <div class="ao-stat">
            <span class="ic"><i class="fa-solid fa-receipt"></i></span>
            <div><div class="val">{{ count($orders) }}</div><div class="lbl">Total Pesanan</div></div>
        </div>
        <div class="ao-stat">
            <span class="ic or"><i class="fa-solid fa-hourglass-half"></i></span>
            <div><div class="val">{{ $statusCount['menunggu_konfirmasi'] ?? 0 }}</div><div class="lbl">Menunggu Konfirmasi</div></div>
        </div>
        <div class="ao-stat">
            <span class="ic"><i class="fa-solid fa-box-open"></i></span>
            <div><div class="val">{{ ($statusCount['diterima'] ?? 0) + ($statusCount['diproses'] ?? 0) + ($statusCount['siap'] ?? 0) }}</div><div class="lbl">Sedang Diproses</div></div>
        </div>
        <div class="ao-stat">
            <span class="ic"><i class="fa-solid fa-circle-check"></i></span>
            <div><div class="val">{{ $statusCount['selesai'] ?? 0 }}</div><div class="lbl">Selesai</div></div>
        </div>
    </div>

    {{-- FILTER STATUS --}}
    <div class="ao-filter">
        <a href="{{ route('admin.orders') }}" class="{{ request('status') ? '' : 'active' }}">
            Semua <span class="num">{{ count($orders) }}</span>
        </a>
        @foreach($statusList as $key => [$label, $cls, $icon])
            @php $c = $statusCount[$key] ?? 0; @endphp
            @if($c > 0)
                <a href="{{ route('admin.orders', ['status' => $key]) }}"
                   class="{{ request('status') === $key ? 'active' : '' }}">
                    {{ $label }} <span class="num">{{ $c }}</span>
                </a>
            @endif
        @endforeach
    </div>

    {{-- DAFTAR PESANAN --}}
    @php
        $filter = request('status');
        $filtered = $filter
            ? collect($orders)->where('status', $filter)->values()->all()
            : $orders;
    @endphp

    @forelse($filtered as $o)
        @php
            $buyer = $users[$o['buyer_id']] ?? null;
            $store = $stores[$o['store_id']] ?? null;
            $items = isset($o['items']) ? collect($o['items']) : collect();
            [$label, $cls, $icon] = $statusList[$o['status']] ?? ['Status', 'secondary', 'fa-circle'];
        @endphp

        <div class="ao-card">
            <div class="ao-head">
                <div>
                    <div class="ao-code"><i class="fa-solid fa-hashtag me-1"></i> {{ $o['id'] }}</div>
                    <div class="ao-date">{{ $o['created_at'] ?? '-' }}</div>
                </div>
                <span class="ao-status {{ $cls }}">
                    <i class="fa-solid {{ $icon }}"></i> {{ $label }}
                </span>
            </div>

            <div class="ao-info">
                <div>
                    <div class="lbl">Pembeli</div>
                    <div class="val">{{ $buyer['name'] ?? '-' }}</div>
                </div>
                <div>
                    <div class="lbl">No HP</div>
                    <div class="val">{{ $o['phone'] ?? $buyer['phone'] ?? '-' }}</div>
                </div>
                <div>
                    <div class="lbl">Tipe</div>
                    <div class="val">{{ ucfirst($o['delivery_type'] ?? '-') }}</div>
                </div>
                <div>
                    <div class="lbl">Toko</div>
                    <div class="val">{{ $store['name'] ?? 'Pidie Mart' }}</div>
                </div>
            </div>

            @if(($o['delivery_type'] ?? '') === 'antar' && ! empty($o['delivery_address']))
                <div class="ao-info" style="grid-template-columns:1fr">
                    <div>
                        <div class="lbl">Alamat Antar</div>
                        <div class="val">
                            {{ $o['delivery_address'] }}
                            @if(!empty($o['delivery_kecamatan'])) · Kec. {{ $o['delivery_kecamatan'] }} @endif
                        </div>
                    </div>
                </div>
            @endif

            <div class="ao-items">
                @forelse($items as $it)
                    <div class="ao-item">
                        <span class="nm">{{ $it['product_name'] ?? '-' }} <b>x{{ $it['qty'] ?? 1 }}</b></span>
                        <span class="pr">{{ \App\Support\Fmt::rp($it['subtotal'] ?? 0) }}</span>
                    </div>
                @empty
                    <div class="text-muted small">Tidak ada rincian produk.</div>
                @endforelse
            </div>

            <div class="ao-total">
                <small>Total Bayar</small>
                <span>{{ \App\Support\Fmt::rp($o['total'] ?? 0) }}</span>
            </div>

            <div class="ao-actions">
                <a href="{{ route('admin.order.detail', $o['id']) }}" class="ao-btn ghost">
                    <i class="fa-solid fa-eye"></i> Detail &amp; Proses
                </a>

                @if(($o['status'] ?? '') === 'menunggu_konfirmasi')
                    <form method="post" action="{{ route('admin.order.action', $o['id']) }}" class="d-inline">
                        @csrf
                        <input type="hidden" name="action" value="terima">
                        <button class="ao-btn primary">
                            <i class="fa-solid fa-hand"></i> Terima
                        </button>
                    </form>
                    <form method="post" action="{{ route('admin.order.action', $o['id']) }}" class="d-inline"
                          onsubmit="return confirm('Tolak pesanan ini?')">
                        @csrf
                        <input type="hidden" name="action" value="tolak">
                        <button class="ao-btn danger">
                            <i class="fa-solid fa-xmark"></i> Tolak
                        </button>
                    </form>
                @elseif(($o['status'] ?? '') === 'diterima')
                    <form method="post" action="{{ route('admin.order.action', $o['id']) }}" class="d-inline">
                        @csrf
                        <input type="hidden" name="action" value="proses">
                        <button class="ao-btn orange">
                            <i class="fa-solid fa-box-open"></i> Proses
                        </button>
                    </form>
                @elseif(($o['status'] ?? '') === 'diproses')
                    <form method="post" action="{{ route('admin.order.action', $o['id']) }}" class="d-inline">
                        @csrf
                        <input type="hidden" name="action" value="siap">
                        <button class="ao-btn primary">
                            <i class="fa-solid fa-box"></i> Tandai Siap
                        </button>
                    </form>
                @elseif(($o['status'] ?? '') === 'siap' && ($o['delivery_type'] ?? '') === 'ambil')
                    <form method="post" action="{{ route('admin.order.action', $o['id']) }}" class="d-inline"
                          onsubmit="return confirm('Selesaikan pesanan ini?')">
                        @csrf
                        <input type="hidden" name="action" value="selesai">
                        <button class="ao-btn primary">
                            <i class="fa-solid fa-circle-check"></i> Selesai
                        </button>
                    </form>
                @endif

                <form method="post" action="{{ route('admin.orders.delete', $o['id']) }}" class="d-inline"
                      onsubmit="return confirm('Hapus pesanan ini?')">
                    @csrf
                    <button class="ao-btn danger" title="Hapus">
                        <i class="fa-solid fa-trash"></i>
                    </button>
                </form>
            </div>
        </div>
    @empty
        <div class="ao-empty">
            <div class="em">🧾</div>
            <h3>Belum ada pesanan</h3>
            <p>Pesanan yang masuk dari pembeli akan tampil di sini.</p>
        </div>
    @endforelse
</div>
@endsection