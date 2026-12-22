@extends('layouts.app')
@section('title', 'Tugas Antar')

@section('content')
@php
    $items   = $items ?? [];
    $summary = $summary ?? ['total'=>0,'ditugaskan'=>0,'diterima'=>0,'diantar'=>0,'selesai'=>0];
@endphp

<style>
    .cr-wrap{ max-width: 1080px; margin: 0 auto; padding: 1rem; }

    .cr-head{
        background: linear-gradient(135deg, var(--g9), var(--g7));
        color: #fff;
        border-radius: 1.25rem;
        padding: 1.5rem;
        margin-bottom: 1rem;
        position: relative;
        overflow: hidden;
        box-shadow: 0 24px 50px -30px #0f3b17aa;
    }
    .cr-head::after{
        content: ""; position: absolute; right: -60px; top: -60px;
        width: 220px; height: 220px; border-radius: 50%;
        background: var(--or); opacity: .25;
    }
    .cr-head h1{
        font-size: clamp(1.3rem, 2.4vw, 1.6rem);
        font-weight: 800; margin: 0 0 .35rem; letter-spacing: -.02em;
        position: relative; z-index: 1;
    }
    .cr-head p{
        margin: 0; color: #cfe3cb; font-size: .85rem;
        position: relative; z-index: 1;
    }

    .cr-stats{ display: grid; grid-template-columns: repeat(5, 1fr); gap: .6rem; margin-bottom: 1rem; }
    @media (max-width: 767.98px){ .cr-stats{ grid-template-columns: repeat(2, 1fr); } }
    .cr-stat{
        background: #fff; border: 1px solid #e2efe0; border-radius: .9rem;
        padding: .75rem .85rem; display: flex; align-items: center; gap: .6rem;
        box-shadow: 0 14px 30px -26px #0f3b17aa;
    }
    .cr-stat .ic{
        width: 36px; height: 36px; border-radius: 10px; display: grid; place-items: center;
        background: var(--g0); color: var(--g7); font-size: .9rem; flex-shrink: 0;
    }
    .cr-stat .val{ font-weight: 800; font-size: 1.05rem; line-height: 1; }
    .cr-stat .lbl{ font-size: .7rem; color: #6b7d6d; font-weight: 600; margin-top: .15rem; }

    .cr-card{
        background: #fff; border: 1px solid #e2efe0; border-radius: 1.1rem;
        padding: 1.1rem 1.25rem; margin-bottom: .9rem;
        box-shadow: 0 18px 40px -34px #0f3b17aa;
        transition: transform .15s ease, box-shadow .15s ease;
    }
    .cr-card:hover{ transform: translateY(-2px); box-shadow: 0 22px 46px -30px #0f3b1799; }

    .cr-top{ display: flex; align-items: center; justify-content: space-between; gap: .5rem; flex-wrap: wrap; margin-bottom: .6rem; }
    .cr-code{ font-size: .78rem; color: #6b7d6d; font-weight: 700; }
    .cr-badge{
        display: inline-flex; align-items: center; gap: .35rem;
        font-size: .68rem; font-weight: 800; text-transform: uppercase;
        padding: .25rem .65rem; border-radius: 999px; letter-spacing: .05em;
    }
    .cr-badge.ditugaskan{ background: #fde7c8; color: #8a3a0a; }
    .cr-badge.diterima{ background: #dbeafe; color: #1e40af; }
    .cr-badge.diantar{ background: #dbeafe; color: #1d4ed8; }
    .cr-badge.selesai{ background: #d9f2d6; color: #14531b; }
    .cr-badge.batal{ background: #fde2d3; color: #8a3a0a; }

    .cr-info{ display: grid; grid-template-columns: 1fr 1fr; gap: .75rem; margin-bottom: .75rem; }
    @media (max-width: 575.98px){ .cr-info{ grid-template-columns: 1fr; } }
    .cr-field{ display: flex; gap: .55rem; align-items: flex-start; font-size: .85rem; }
    .cr-field .ic{
        width: 28px; height: 28px; border-radius: 8px;
        display: grid; place-items: center; background: var(--g0); color: var(--g7);
        font-size: .8rem; flex-shrink: 0;
    }
    .cr-field .lbl{ font-size: .68rem; color: #6b7d6d; font-weight: 700; text-transform: uppercase; letter-spacing: .06em; }
    .cr-field .val{ font-weight: 700; line-height: 1.3; }
    .cr-field .sub{ font-size: .75rem; color: #6b7d6d; }

    /* Peta */
    .cr-map{
        position: relative; border-radius: .9rem; overflow: hidden;
        border: 1px solid #e2efe0; height: 280px; margin-bottom: .75rem;
        box-shadow: inset 0 0 0 1px #ffffff, 0 14px 30px -26px #0f3b17aa;
    }
    .cr-map .map-id{ position: absolute; inset: 0; }
    .cr-map .map-legend{
        position: absolute; left: .65rem; bottom: .65rem;
        background: #ffffffe6; border: 1px solid #e2efe0;
        border-radius: .65rem; padding: .4rem .6rem; font-size: .7rem; z-index: 500;
        display: flex; flex-direction: column; gap: .25rem;
        box-shadow: 0 8px 18px -12px #0f3b17aa;
    }
    .cr-map .map-legend .dot{ display: inline-block; width: 10px; height: 10px; border-radius: 50%; margin-right: .35rem; }
    .cr-map .map-legend .dot.shop{ background: var(--or); }
    .cr-map .map-legend .dot.home{ background: var(--g7); }
    .cr-map .map-btn{
        position: absolute; right: .65rem; bottom: .65rem; z-index: 500;
        background: #fff; border: 1px solid #e2efe0; border-radius: .65rem;
        padding: .4rem .75rem; font-size: .75rem; font-weight: 700;
        color: var(--g7); text-decoration: none;
        box-shadow: 0 8px 18px -12px #0f3b17aa;
        display: inline-flex; align-items: center; gap: .35rem;
    }
    .cr-map .map-btn:hover{ background: var(--g0); }

    .cr-map-info{
        display: flex; flex-wrap: wrap; gap: .5rem .85rem;
        font-size: .78rem; color: #6b7d6d; margin-bottom: .75rem;
    }
    .cr-map-info strong{ color: var(--g9); }

    .cr-note{
        background: var(--g0); border-radius: .75rem;
        padding: .6rem .8rem; font-size: .82rem; color: #4b5b4d; margin-bottom: .75rem;
    }
    .cr-note strong{ color: var(--ink); }

    .cr-foot{
        display: flex; align-items: center; justify-content: space-between;
        gap: .5rem; flex-wrap: wrap;
        border-top: 1px dashed #e2efe0; padding-top: .7rem;
    }
    .cr-total{ font-weight: 800; color: var(--g7); font-size: 1.05rem; }
    .cr-total small{ color: #6b7d6d; font-weight: 600; font-size: .72rem; }

    .cr-actions{ display: flex; gap: .45rem; flex-wrap: wrap; }
    .cr-btn{
        display: inline-flex; align-items: center; justify-content: center; gap: .4rem;
        padding: .5rem 1rem; border-radius: .65rem;
        font-weight: 700; font-size: .82rem; border: 0; cursor: pointer;
        text-decoration: none; transition: transform .15s ease, box-shadow .15s ease;
    }
    .cr-btn.primary{ background: linear-gradient(135deg, var(--g7), var(--g9)); color: #fff; box-shadow: 0 12px 22px -14px #0f3b17aa; }
    .cr-btn.primary:hover{ transform: translateY(-1px); box-shadow: 0 16px 28px -14px #0f3b17dd; }
    .cr-btn.orange{ background: linear-gradient(135deg, var(--or), var(--or-d)); color: #1c1200; box-shadow: 0 12px 22px -14px #d97706cc; }
    .cr-btn.orange:hover{ transform: translateY(-1px); box-shadow: 0 16px 28px -14px #d97706dd; }

    .cr-empty{ text-align: center; padding: 3rem 1rem; background: #fff; border: 1px solid #e2efe0; border-radius: 1.1rem; box-shadow: 0 18px 40px -34px #0f3b17aa; }
    .cr-empty .em{ font-size: 4rem; opacity: .35; margin-bottom: .5rem; }
    .cr-empty h2{ font-size: 1.05rem; font-weight: 800; }
    .cr-empty p{ font-size: .85rem; color: #6b7d6d; }

    @media (max-width: 575.98px){
        .cr-wrap{ padding: .75rem; }
        .cr-head{ padding: 1.1rem; border-radius: 1rem; }
        .cr-card{ padding: .9rem 1rem; }
        .cr-btn{ width: 100%; }
        .cr-map{ height: 240px; }
    }
</style>

<div class="cr-wrap">

    <div class="cr-head">
        <h1><i class="fa-solid fa-truck-fast me-2"></i> Tugas Antar</h1>
        <p>Selamat bertugas, <strong>{{ $authUser['name'] ?? 'Kurir' }}</strong>. Ikuti peta untuk menemukan alamat pembeli.</p>
    </div>

    <div class="cr-stats">
        <div class="cr-stat"><span class="ic"><i class="fa-solid fa-list-check"></i></span><div><div class="val">{{ $summary['total'] }}</div><div class="lbl">Total Tugas</div></div></div>
        <div class="cr-stat"><span class="ic"><i class="fa-solid fa-hourglass-half"></i></span><div><div class="val">{{ $summary['ditugaskan'] }}</div><div class="lbl">Ditugaskan</div></div></div>
        <div class="cr-stat"><span class="ic"><i class="fa-solid fa-hand"></i></span><div><div class="val">{{ $summary['diterima'] }}</div><div class="lbl">Diterima</div></div></div>
        <div class="cr-stat"><span class="ic"><i class="fa-solid fa-motorcycle"></i></span><div><div class="val">{{ $summary['diantar'] }}</div><div class="lbl">Diantar</div></div></div>
        <div class="cr-stat"><span class="ic"><i class="fa-solid fa-circle-check"></i></span><div><div class="val">{{ $summary['selesai'] }}</div><div class="lbl">Selesai</div></div></div>
    </div>

    @forelse($items as $idx => $it)
        @php
            $d = $it['delivery'];
            $o = $it['order'];
            $b = $it['buyer'];
            $s = $it['store'];
            $status = $d['status'] ?? 'ditugaskan';
            $stLabel = [
                'ditugaskan' => 'Ditugaskan',
                'diterima'   => 'Diterima',
                'diantar'    => 'Sedang Diantar',
                'selesai'    => 'Selesai',
            ][$status] ?? ucfirst($status);

            $storeLat = $s['latitude']  ?? ($s['lintang'] ?? null);
            $storeLng = $s['longitude'] ?? ($s['bujur']   ?? null);
            $buyerLat = $o['delivery_lat']  ?? null;
            $buyerLng = $o['delivery_lng'] ?? null;
            $hasMap = $storeLat && $storeLng && $buyerLat && $buyerLng;
        @endphp

        <div class="cr-card">
            <div class="cr-top">
                <div class="cr-code"><i class="fa-solid fa-hashtag me-1"></i> {{ $o['id'] ?? '-' }}</div>
                <span class="cr-badge {{ $status }}">{{ $stLabel }}</span>
            </div>

            <div class="cr-info">
                <div class="cr-field">
                    <span class="ic"><i class="fa-solid fa-user"></i></span>
                    <div>
                        <div class="lbl">Pembeli</div>
                        <div class="val">{{ $b['name'] ?? '-' }}</div>
                        <div class="sub">{{ $o['phone'] ?? $b['phone'] ?? '-' }}</div>
                    </div>
                </div>
                <div class="cr-field">
                    <span class="ic"><i class="fa-solid fa-location-dot"></i></span>
                    <div>
                        <div class="lbl">Alamat Antar</div>
                        <div class="val">{{ $o['delivery_address'] ?? '-' }}</div>
                        <div class="sub">Kec. {{ $o['delivery_kecamatan'] ?? '-' }}</div>
                    </div>
                </div>
                <div class="cr-field">
                    <span class="ic"><i class="fa-solid fa-store"></i></span>
                    <div>
                        <div class="lbl">Toko</div>
                        <div class="val">{{ $s['name'] ?? 'Pidie Mart' }}</div>
                        <div class="sub">{{ $s['kecamatan'] ?? '-' }}</div>
                    </div>
                </div>
                <div class="cr-field">
                    <span class="ic"><i class="fa-solid fa-calendar-days"></i></span>
                    <div>
                        <div class="lbl">Waktu Ditugaskan</div>
                        <div class="val">{{ $d['assigned_at'] ?? '-' }}</div>
                        <div class="sub">Total: {{ \App\Support\Fmt::rp($o['total'] ?? 0) }}</div>
                    </div>
                </div>
            </div>

            {{-- PETA RUTE --}}
            @if($hasMap)
                <div class="cr-map" id="map-{{ $idx }}"
                     data-store-lat="{{ $storeLat }}"
                     data-store-lng="{{ $storeLng }}"
                     data-buyer-lat="{{ $buyerLat }}"
                     data-buyer-lng="{{ $buyerLng }}">
                    <div class="map-id" id="map-canvas-{{ $idx }}"></div>
                    <div class="map-legend">
                        <div><span class="dot shop"></span> Toko</div>
                        <div><span class="dot home"></span> Pembeli</div>
                    </div>
                    <a class="map-btn" target="_blank" rel="noopener"
                       href="https://www.google.com/maps/dir/?api=1&origin={{ $storeLat }},{{ $storeLng }}&destination={{ $buyerLat }},{{ $buyerLng }}&travelmode=driving">
                        <i class="fa-solid fa-diamond-turn-right"></i> Google Maps
                    </a>
                </div>

                <div class="cr-map-info">
                    <span><i class="fa-solid fa-route me-1"></i> Jarak: <strong id="dist-{{ $idx }}">menghitung...</strong></span>
                    <span><i class="fa-solid fa-location-dot me-1"></i> Tujuan: <strong>{{ number_format($buyerLat, 5) }}, {{ number_format($buyerLng, 5) }}</strong></span>
                </div>
            @else
                <div class="cr-note">
                    <i class="fa-solid fa-circle-info me-1"></i>
                    Peta tidak tersedia — alamat belum memiliki titik koordinat.
                </div>
            @endif

            @if(! empty($o['note']))
                <div class="cr-note">
                    <strong>Catatan Pembeli:</strong> {{ $o['note'] }}
                </div>
            @endif

            <div class="cr-foot">
                <div class="cr-total">
                    <small>Total Bayar</small><br>
                    {{ \App\Support\Fmt::rp($o['total'] ?? 0) }}
                </div>

                <div class="cr-actions">
                    @if($status === 'ditugaskan')
                        <form method="post" action="{{ route('courier.action', $d['id']) }}">
                            @csrf
                            <input type="hidden" name="action" value="terima">
                            <button class="cr-btn primary"><i class="fa-solid fa-hand"></i> Terima Tugas</button>
                        </form>
                    @elseif($status === 'diterima')
                        <form method="post" action="{{ route('courier.action', $d['id']) }}">
                            @csrf
                            <input type="hidden" name="action" value="antar">
                            <button class="cr-btn orange"><i class="fa-solid fa-motorcycle"></i> Mulai Antar</button>
                        </form>
                    @elseif($status === 'diantar')
                        <form method="post" action="{{ route('courier.action', $d['id']) }}"
                              onsubmit="return confirm('Tandai pengantaran selesai?')">
                            @csrf
                            <input type="hidden" name="action" value="selesai">
                            <button class="cr-btn primary"><i class="fa-solid fa-circle-check"></i> Selesai</button>
                        </form>
                    @elseif($status === 'selesai')
                        <span class="text-muted small"><i class="fa-solid fa-check-double me-1"></i> Pengantaran selesai</span>
                    @endif
                </div>
            </div>
        </div>
    @empty
        <div class="cr-empty">
            <div class="em">🛵</div>
            <h2>Belum ada tugas antar</h2>
            <p>Anda akan menerima tugas saat admin menugaskan pesanan kepada Anda.</p>
        </div>
    @endforelse

</div>

@push('scripts')
<script>
    (function () {
        if (typeof L === 'undefined') return;

        const shopIcon = L.divIcon({
            className: '',
            html: '<div class="shop-pin" style="width:34px;height:34px"><i class="fa-solid fa-store"></i></div>',
            iconSize: [34, 34],
            iconAnchor: [17, 32],
        });
        const homeIcon = L.divIcon({
            className: '',
            html: '<div class="home-pin"></div>',
            iconSize: [16, 16],
            iconAnchor: [8, 8],
        });

        function distKm(lat1, lng1, lat2, lng2) {
            const R = 6371;
            const dLat = (lat2 - lat1) * Math.PI / 180;
            const dLng = (lng2 - lng1) * Math.PI / 180;
            const a = Math.sin(dLat/2) ** 2 +
                      Math.cos(lat1 * Math.PI / 180) *
                      Math.cos(lat2 * Math.PI / 180) *
                      Math.sin(dLng/2) ** 2;
            return R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
        }

        document.querySelectorAll('.cr-map').forEach(el => {
            const idx = (el.id || '').replace('map-', '');
            const canvas = document.getElementById('map-canvas-' + idx);
            if (!canvas) return;

            const sLat = parseFloat(el.dataset.storeLat);
            const sLng = parseFloat(el.dataset.storeLng);
            const bLat = parseFloat(el.dataset.buyerLat);
            const bLng = parseFloat(el.dataset.buyerLng);
            if (isNaN(sLat) || isNaN(sLng) || isNaN(bLat) || isNaN(bLng)) return;

            const map = L.map(canvas, {
                scrollWheelZoom: false,
                zoomControl: true,
            });

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap',
            }).addTo(map);

            L.marker([sLat, sLng], { icon: shopIcon }).addTo(map).bindPopup('Toko');
            L.marker([bLat, bLng], { icon: homeIcon }).addTo(map).bindPopup('Pembeli');

            const line = L.polyline([[sLat, sLng], [bLat, bLng]], {
                color: '#f28c1b',
                weight: 4,
                dashArray: '6 8',
                opacity: .9,
            }).addTo(map);

            map.fitBounds(line.getBounds(), { padding: [40, 40] });

            const km = distKm(sLat, sLng, bLat, bLng);
            const distEl = document.getElementById('dist-' + idx);
            if (distEl) distEl.textContent = km.toFixed(1) + ' km (garis lurus)';
        });
    })();
</script>
@endpush
@endsection