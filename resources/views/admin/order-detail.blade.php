@extends('admin._layout')
@section('title', 'Detail Pesanan')

@section('admin-content')
@php
    use App\Support\Fmt;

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
    [$label, $cls, $icon] = $statusList[$order['status']] ?? ['Status', 'secondary', 'fa-circle'];
@endphp

<style>
    .od-wrap{ max-width: 1080px; margin: 0 auto; padding: 1rem; }
    .od-grid{ display: grid; grid-template-columns: 1fr 380px; gap: 1rem; align-items: start; }
    @media (max-width: 899.98px){ .od-grid{ grid-template-columns: 1fr; } }

    .od-card{
        background: #fff; border: 1px solid #e2efe0; border-radius: 1rem;
        padding: 1.25rem; box-shadow: 0 18px 40px -34px #0f3b17aa;
        margin-bottom: 1rem;
    }
    .od-card h2{
        font-size: 1rem; font-weight: 800; margin: 0 0 1rem 0;
        display: flex; align-items: center; gap: .5rem;
    }
    .od-card h2 i{ color: var(--or); }

    .od-status{
        display: inline-flex; align-items: center; gap: .35rem;
        padding: .3rem .7rem; border-radius: 999px;
        font-size: .72rem; font-weight: 800; text-transform: uppercase;
        letter-spacing: .05em;
    }
    .od-status.warning{ background: #fde7c8; color: #8a3a0a; }
    .od-status.info{ background: #dbeafe; color: #1e40af; }
    .od-status.primary{ background: #dbeafe; color: #1d4ed8; }
    .od-status.success{ background: #d9f2d6; color: #14531b; }
    .od-status.danger{ background: #fde2d3; color: #8a3a0a; }
    .od-status.secondary{ background: #e5e7eb; color: #374151; }

    .od-info{ display: grid; grid-template-columns: 1fr 1fr; gap: .75rem; font-size: .88rem; }
    @media (max-width: 575.98px){ .od-info{ grid-template-columns: 1fr; } }
    .od-info .lbl{ font-size: .68rem; color: #6b7d6d; text-transform: uppercase; letter-spacing: .06em; font-weight: 700; }
    .od-info .val{ font-weight: 700; line-height: 1.3; }

    .od-item{
        display: flex; align-items: center; gap: .6rem;
        padding: .5rem 0; border-bottom: 1px dashed #e2efe0;
        font-size: .85rem;
    }
    .od-item:last-child{ border-bottom: 0; }
    .od-item .nm{ flex: 1; font-weight: 600; }
    .od-item .qty{ color: #6b7d6d; }
    .od-item .pr{ font-weight: 800; color: var(--g7); }

    .od-total{
        display: flex; justify-content: space-between;
        padding-top: .65rem; margin-top: .35rem;
        border-top: 1px solid #e2efe0;
        font-weight: 800; color: var(--g7); font-size: 1.05rem;
    }
    .od-total small{ font-weight: 500; color: #6b7d6d; font-size: .72rem; }

    .od-btn{
        display: inline-flex; align-items: center; justify-content: center; gap: .45rem;
        min-height: 44px; padding: .55rem 1.1rem;
        border-radius: .7rem; font-weight: 800; font-size: .85rem;
        border: 0; cursor: pointer; text-decoration: none;
        transition: transform .15s ease, box-shadow .15s ease;
    }
    .od-btn.primary{ background: linear-gradient(135deg, var(--g7), var(--g9)); color: #fff; box-shadow: 0 12px 22px -14px #0f3b17aa; }
    .od-btn.primary:hover{ transform: translateY(-1px); }
    .od-btn.orange{ background: linear-gradient(135deg, var(--or), var(--or-d)); color: #1c1200; box-shadow: 0 12px 22px -14px #d97706cc; }
    .od-btn.ghost{ background: transparent; border: 1px solid #d9e8d6; color: var(--ink); }
    .od-btn.ghost:hover{ background: var(--g0); }
    .od-btn.danger{ background: transparent; border: 1px solid #fecaca; color: #dc2626; }
    .od-btn.danger:hover{ background: #fde2d3; }

    .od-field{ margin-bottom: .8rem; }
    .od-field label{
        font-size: .78rem; font-weight: 700; color: #6b7d6d;
        margin-bottom: .25rem; display: block;
    }
    .od-field select{
        width: 100%; border: 1px solid #d9e8d6; border-radius: .65rem;
        padding: .6rem .8rem; font-size: .9rem; background: #fbfefb;
    }
    .od-field select:focus{ border-color: var(--g5); box-shadow: 0 0 0 3px #3d8b4022; outline: 0; background: #fff; }

    .od-note{
        background: var(--g0); border-radius: .75rem;
        padding: .6rem .8rem; font-size: .82rem; color: #4b5b4d;
    }
    .od-note strong{ color: var(--ink); }

    .od-proof{
        display: block; max-width: 220px; border-radius: .5rem;
        border: 1px solid #e2efe0; margin-top: .5rem;
    }

    @media (max-width: 575.98px){
        .od-wrap{ padding: .75rem; }
        .od-card{ padding: 1rem; }
        .od-btn{ width: 100%; }
    }
</style>

<div class="od-wrap">

    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <div>
            <div class="small text-muted mb-1">
                <a href="{{ route('admin.orders') }}" class="text-decoration-none">
                    <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke daftar pesanan
                </a>
            </div>
            <h1 class="h4 fw-bold mb-0">
                Pesanan <span class="text-muted">#{{ $order['id'] }}</span>
            </h1>
            <div class="small text-muted">{{ $order['created_at'] ?? '-' }}</div>
        </div>
        <span class="od-status {{ $cls }}">
            <i class="fa-solid {{ $icon }}"></i> {{ $label }}
        </span>
    </div>

    <div class="od-grid">

        {{-- KIRI --}}
        <div>
            <div class="od-card">
                <h2><i class="fa-solid fa-user"></i> Informasi Pembeli</h2>
                <div class="od-info">
                    <div><div class="lbl">Nama</div><div class="val">{{ $buyer['name'] ?? '-' }}</div></div>
                    <div><div class="lbl">No. HP</div><div class="val">{{ $order['phone'] ?? $buyer['phone'] ?? '-' }}</div></div>
                    <div><div class="lbl">Email</div><div class="val">{{ $buyer['email'] ?? '-' }}</div></div>
                    <div><div class="lbl">Tipe Pengiriman</div><div class="val">{{ ucfirst($order['delivery_type'] ?? '-') }}</div></div>
                </div>
                @if($order['delivery_type'] === 'antar')
                    <hr>
                    <div class="od-info" style="grid-template-columns:1fr">
                        <div>
                            <div class="lbl">Alamat Antar</div>
                            <div class="val">
                                {{ $order['delivery_address'] ?? '-' }}
                                @if(!empty($order['delivery_kecamatan']))
                                    <br>Kec. {{ $order['delivery_kecamatan'] }}
                                @endif
                            </div>
                        </div>
                    </div>
                @endif
                @if(!empty($order['note']))
                    <div class="od-note mt-2">
                        <strong>Catatan Pembeli:</strong> {{ $order['note'] }}
                    </div>
                @endif
            </div>

            <div class="od-card">
                <h2><i class="fa-solid fa-basket-shopping"></i> Produk Dipesan</h2>
                @foreach($items as $it)
                    <div class="od-item">
                        <div class="nm">{{ $it['product_name'] ?? '-' }}</div>
                        <div class="qty">x{{ $it['qty'] ?? 1 }}</div>
                        <div class="pr">{{ Fmt::rp($it['subtotal'] ?? 0) }}</div>
                    </div>
                @endforeach
                <div class="od-total">
                    <small>Total Bayar</small>
                    <span>{{ Fmt::rp($order['total'] ?? 0) }}</span>
                </div>
            </div>

            <div class="od-card">
                <h2><i class="fa-solid fa-wallet"></i> Pembayaran</h2>
                @if($payment)
                    <div class="od-info">
                        <div><div class="lbl">Metode</div><div class="val">{{ strtoupper($payment['method'] ?? '-') }}</div></div>
                        <div><div class="lbl">Jumlah</div><div class="val">{{ Fmt::rp($payment['amount'] ?? 0) }}</div></div>
                        <div><div class="lbl">Status</div><div class="val">{{ ucfirst(str_replace('_', ' ', $payment['status'] ?? '-')) }}</div></div>
                    </div>
                    @if(!empty($payment['proof_file']))
                        <img src="{{ asset('storage/' . $payment['proof_file']) }}" class="od-proof" alt="Bukti transfer">
                    @endif
                    @if(($payment['status'] ?? '') === 'menunggu_verifikasi')
                        <div class="d-flex flex-wrap gap-2 mt-3">
                            <form method="post" action="{{ route('admin.payment.verify', $payment['id']) }}">
                                @csrf
                                <input type="hidden" name="action" value="lunas">
                                <button class="od-btn primary">
                                    <i class="fa-solid fa-check"></i> Verifikasi Lunas
                                </button>
                            </form>
                            <form method="post" action="{{ route('admin.payment.verify', $payment['id']) }}">
                                @csrf
                                <input type="hidden" name="action" value="tolak">
                                <button class="od-btn danger">
                                    <i class="fa-solid fa-xmark"></i> Tolak
                                </button>
                            </form>
                        </div>
                    @endif
                @else
                    <div class="text-muted small">Belum ada data pembayaran.</div>
                @endif
            </div>
        </div>

        {{-- KANAN --}}
        <div>
            <div class="od-card">
                <h2><i class="fa-solid fa-gears"></i> Proses Pesanan</h2>

                @if($order['status'] === 'menunggu_konfirmasi')
                    <div class="d-grid gap-2">
                        <form method="post" action="{{ route('admin.order.action', $order['id']) }}">
                            @csrf
                            <input type="hidden" name="action" value="terima">
                            <button class="od-btn primary w-100">
                                <i class="fa-solid fa-hand"></i> Terima Pesanan
                            </button>
                        </form>
                        <form method="post" action="{{ route('admin.order.action', $order['id']) }}"
                              onsubmit="return confirm('Tolak pesanan ini?')">
                            @csrf
                            <input type="hidden" name="action" value="tolak">
                            <button class="od-btn danger w-100">
                                <i class="fa-solid fa-xmark"></i> Tolak Pesanan
                            </button>
                        </form>
                    </div>
                @elseif($order['status'] === 'diterima')
                    <form method="post" action="{{ route('admin.order.action', $order['id']) }}">
                        @csrf
                        <input type="hidden" name="action" value="proses">
                        <button class="od-btn orange w-100">
                            <i class="fa-solid fa-box-open"></i> Proses Pesanan
                        </button>
                    </form>
                @elseif($order['status'] === 'diproses')
                    <form method="post" action="{{ route('admin.order.action', $order['id']) }}">
                        @csrf
                        <input type="hidden" name="action" value="siap">
                        <button class="od-btn primary w-100">
                            <i class="fa-solid fa-box"></i> Tandai Siap
                        </button>
                    </form>
                @elseif($order['status'] === 'siap')
                    @if($order['delivery_type'] === 'ambil')
                        <form method="post" action="{{ route('admin.order.action', $order['id']) }}"
                              onsubmit="return confirm('Selesaikan pesanan ini?')">
                            @csrf
                            <input type="hidden" name="action" value="selesai">
                            <button class="od-btn primary w-100">
                                <i class="fa-solid fa-circle-check"></i> Selesai
                            </button>
                        </form>
                    @else
                        <div class="text-muted small mb-2">
                            Pesanan siap diantar. Tugaskan kurir di panel kanan.
                        </div>
                    @endif
                @elseif($order['status'] === 'diantar')
                    <div class="od-note">
                        <i class="fa-solid fa-truck-fast me-1"></i> Sedang diantar oleh kurir.
                    </div>
                @elseif($order['status'] === 'selesai')
                    <div class="od-note">
                        <i class="fa-solid fa-circle-check text-success me-1"></i> Pesanan selesai.
                    </div>
                @else
                    <div class="od-note">
                        Status pesanan: <strong>{{ ucfirst(str_replace('_', ' ', $order['status'])) }}</strong>.
                    </div>
                @endif
            </div>

            <div class="od-card">
                <h2><i class="fa-solid fa-motorcycle"></i> Kurir</h2>

                @if($courier)
                    <div class="od-info">
                        <div><div class="lbl">Nama</div><div class="val">{{ $courier['user']['name'] ?? $courier['user_name'] ?? '-' }}</div></div>
                        <div><div class="lbl">No. HP</div><div class="val">{{ $courier['phone'] ?? '-' }}</div></div>
                    </div>
                @else
                    <div class="text-muted small mb-2">Belum ada kurir ditugaskan.</div>
                @endif

                @if($order['delivery_type'] === 'antar' && in_array($order['status'], ['diterima','diproses','siap'], true))
                    <form method="post" action="{{ route('admin.order.assign', $order['id']) }}">
                        @csrf
                        <div class="od-field">
                            <label>Pilih Kurir</label>
                            <select name="courier_id" required>
                                <option value="">-- Pilih Kurir --</option>
                                @foreach($couriers as $c)
                                    <option value="{{ $c['id'] }}" {{ ($courier['id'] ?? '') === $c['id'] ? 'selected' : '' }}>
                                        {{ $c['user_name'] ?? '-' }} · {{ $c['phone'] ?? '-' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <button class="od-btn primary w-100">
                            <i class="fa-solid fa-paper-plane"></i> Tugaskan Kurir
                        </button>
                    </form>
                @endif
            </div>

            <div class="od-card">
                <h2><i class="fa-solid fa-store"></i> Toko</h2>
                <div class="od-info">
                    <div><div class="lbl">Nama</div><div class="val">{{ $store['name'] ?? 'Pidie Mart' }}</div></div>
                    <div><div class="lbl">Kecamatan</div><div class="val">{{ $store['kecamatan'] ?? '-' }}</div></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection