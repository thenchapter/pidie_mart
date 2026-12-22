@extends('admin._layout')
@section('title', 'Kelola Kurir')

@section('admin-content')
@php
    $couriers = $couriers ?? [];
    $availableUsers = $availableUsers ?? [];
    $totalAktif   = collect($couriers)->where('is_active', true)->count();
    $totalNonaktif = count($couriers) - $totalAktif;
@endphp

<style>
    .kr-wrap{ display: flex; flex-direction: column; gap: 1rem; }

    .kr-stats{
        display: grid; grid-template-columns: repeat(3, 1fr); gap: .75rem;
    }
    @media (max-width: 767.98px){ .kr-stats{ grid-template-columns: 1fr; } }
    .kr-stat{
        background: #fff; border: 1px solid #e2efe0; border-radius: 1rem;
        padding: .85rem 1rem; display: flex; align-items: center; gap: .7rem;
        box-shadow: 0 14px 30px -26px #0f3b17aa;
    }
    .kr-stat .ic{
        width: 40px; height: 40px; border-radius: 12px;
        display: grid; place-items: center; color: #fff;
        background: linear-gradient(135deg, var(--g7), var(--g9));
        font-size: 1rem; flex-shrink: 0;
    }
    .kr-stat .ic.or{ background: linear-gradient(135deg, var(--or), var(--or-d)); color: #1c1200; }
    .kr-stat .ic.gray{ background: linear-gradient(135deg, #64748b, #1e293b); }
    .kr-stat .val{ font-weight: 800; font-size: 1.15rem; line-height: 1; }
    .kr-stat .lbl{ font-size: .72rem; color: #6b7d6d; margin-top: .15rem; }

    .kr-card{
        background: #fff; border: 1px solid #e2efe0; border-radius: 1rem;
        padding: 1.25rem; box-shadow: 0 18px 40px -34px #0f3b17aa;
    }
    .kr-card h2{
        font-size: 1rem; font-weight: 800; margin: 0 0 1rem 0;
        display: flex; align-items: center; gap: .5rem;
    }
    .kr-card h2 i{ color: var(--or); }

    .kr-table{
        width: 100%; border-collapse: collapse; font-size: .85rem;
    }
    .kr-table th{
        text-align: left; font-size: .68rem; text-transform: uppercase;
        letter-spacing: .06em; color: #6b7d6d; font-weight: 700;
        padding: .5rem .4rem; border-bottom: 1px solid #e2efe0;
    }
    .kr-table td{
        padding: .7rem .4rem; border-bottom: 1px dashed #e2efe0; vertical-align: middle;
    }
    .kr-table tr:last-child td{ border-bottom: 0; }
    .kr-table .nm{ font-weight: 700; }
    .kr-table .sub{ font-size: .75rem; color: #6b7d6d; }
    .kr-badge{
        display: inline-flex; align-items: center; gap: .3rem;
        padding: .2rem .6rem; border-radius: 999px;
        font-size: .68rem; font-weight: 800; text-transform: uppercase;
    }
    .kr-badge.on{ background: #d9f2d6; color: #14531b; }
    .kr-badge.off{ background: #fde2d3; color: #8a3a0a; }

    .kr-btn{
        display: inline-flex; align-items: center; justify-content: center; gap: .4rem;
        padding: .45rem .85rem; border-radius: .6rem;
        font-weight: 700; font-size: .78rem; border: 0; cursor: pointer;
        text-decoration: none;
        transition: transform .15s ease, box-shadow .15s ease;
    }
    .kr-btn.primary{ background: linear-gradient(135deg, var(--g7), var(--g9)); color: #fff; box-shadow: 0 12px 22px -14px #0f3b17aa; }
    .kr-btn.primary:hover{ transform: translateY(-1px); }
    .kr-btn.orange{ background: linear-gradient(135deg, var(--or), var(--or-d)); color: #1c1200; box-shadow: 0 12px 22px -14px #d97706cc; }
    .kr-btn.ghost{ background: transparent; border: 1px solid #d9e8d6; color: var(--ink); }
    .kr-btn.ghost:hover{ background: var(--g0); }
    .kr-btn.danger{ background: transparent; border: 1px solid #fecaca; color: #dc2626; }
    .kr-btn.danger:hover{ background: #fde2d3; }
    .kr-btn.sm{ padding: .35rem .65rem; font-size: .72rem; }

    .kr-form{ display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
    @media (max-width: 767.98px){ .kr-form{ grid-template-columns: 1fr; } }
    .kr-field{ margin-bottom: .8rem; }
    .kr-field label{
        font-size: .78rem; font-weight: 700; color: #6b7d6d;
        margin-bottom: .25rem; display: block;
    }
    .kr-field input, .kr-field select{
        width: 100%; border: 1px solid #d9e8d6; border-radius: .65rem;
        padding: .6rem .8rem; font-size: .9rem; background: #fbfefb;
    }
    .kr-field input:focus, .kr-field select:focus{
        border-color: var(--g5); box-shadow: 0 0 0 3px #3d8b4022;
        outline: 0; background: #fff;
    }
    .kr-note{ font-size: .72rem; color: #6b7d6d; margin-top: .2rem; }

    .kr-empty{
        text-align: center; padding: 2rem 1rem; color: #6b7d6d;
    }
    .kr-empty .em{ font-size: 3rem; opacity: .35; margin-bottom: .5rem; }

    @media (max-width: 575.98px){
        .kr-table thead{ display: none; }
        .kr-table tr{
            display: block; border: 1px solid #e2efe0; border-radius: .75rem;
            margin-bottom: .75rem; padding: .75rem;
        }
        .kr-table td{
            display: flex; justify-content: space-between; align-items: center;
            border-bottom: 0; padding: .35rem 0;
        }
        .kr-table td::before{
            content: attr(data-label);
            font-size: .68rem; color: #6b7d6d;
            text-transform: uppercase; font-weight: 700;
            margin-right: .5rem;
        }
    }
</style>

<div class="kr-wrap">

    {{-- RINGKASAN --}}
    <div class="kr-stats">
        <div class="kr-stat">
            <span class="ic"><i class="fa-solid fa-motorcycle"></i></span>
            <div><div class="val">{{ count($couriers) }}</div><div class="lbl">Total Kurir</div></div>
        </div>
        <div class="kr-stat">
            <span class="ic or"><i class="fa-solid fa-circle-check"></i></span>
            <div><div class="val">{{ $totalAktif }}</div><div class="lbl">Aktif</div></div>
        </div>
        <div class="kr-stat">
            <span class="ic gray"><i class="fa-solid fa-circle-xmark"></i></span>
            <div><div class="val">{{ $totalNonaktif }}</div><div class="lbl">Nonaktif</div></div>
        </div>
    </div>

    {{-- DAFTAR KURIR --}}
    <div class="kr-card">
        <h2><i class="fa-solid fa-list"></i> Daftar Kurir</h2>

        @if(empty($couriers))
            <div class="kr-empty">
                <div class="em">🛵</div>
                <h3 class="h6 fw-bold">Belum ada kurir</h3>
                <p class="small mb-0">Tambahkan kurir baru lewat form di bawah.</p>
            </div>
        @else
            <div class="table-responsive">
                <table class="kr-table">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>No. HP</th>
                            <th>Status</th>
                            <th style="text-align:right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($couriers as $c)
                            <tr>
                                <td data-label="Nama">
                                    <div class="nm">{{ $c['user_name'] }}</div>
                                    <div class="sub">{{ $c['id'] }}</div>
                                </td>
                                <td data-label="Email" class="sub">{{ $c['email'] }}</td>
                                <td data-label="No. HP">{{ $c['phone'] }}</td>
                                <td data-label="Status">
                                    @if($c['is_active'] ?? true)
                                        <span class="kr-badge on"><i class="fa-solid fa-circle-check"></i> Aktif</span>
                                    @else
                                        <span class="kr-badge off"><i class="fa-solid fa-circle-xmark"></i> Nonaktif</span>
                                    @endif
                                </td>
                                <td data-label="Aksi" style="text-align:right">
                                    <form method="post" action="{{ route('admin.couriers.toggle', $c['id']) }}" class="d-inline">
                                        @csrf
                                        <button class="kr-btn ghost sm" title="Toggle aktif/nonaktif">
                                            <i class="fa-solid fa-power-off"></i>
                                        </button>
                                    </form>
                                    <form method="post" action="{{ route('admin.couriers.delete', $c['id']) }}" class="d-inline"
                                          onsubmit="return confirm('Hapus kurir ini? Akun user-nya akan dinonaktifkan.')">
                                        @csrf
                                        <button class="kr-btn danger sm" title="Hapus">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    {{-- TAMBAH KURIR BARU --}}
    <div class="kr-card">
        <h2><i class="fa-solid fa-user-plus"></i> Tambah Kurir Baru</h2>
        <form method="post" action="{{ route('admin.couriers.store') }}">
            @csrf
            <div class="kr-form">
                <div class="kr-field">
                    <label>Nama Lengkap *</label>
                    <input type="text" name="name" value="{{ old('name') }}" required minlength="3" maxlength="100" placeholder="Contoh: Andi Kurir">
                </div>
                <div class="kr-field">
                    <label>Email *</label>
                    <input type="email" name="email" value="{{ old('email') }}" required maxlength="150" placeholder="kurir@pidiemart.test">
                </div>
                <div class="kr-field">
                    <label>No. HP *</label>
                    <input type="tel" name="phone" value="{{ old('phone') }}" required placeholder="081234567890">
                    <div class="kr-note">Contoh: 081234567890 atau +6281234567890.</div>
                </div>
                <div class="kr-field">
                    <label>Kata Sandi *</label>
                    <input type="password" name="password" required minlength="8" placeholder="Minimal 8 karakter">
                    <div class="kr-note">Untuk login kurir di /masuk.</div>
                </div>
            </div>
            <button class="kr-btn primary">
                <i class="fa-solid fa-plus"></i> Tambah Kurir
            </button>
        </form>
    </div>

    {{-- DAFTARKAN USER KURIR YANG SUDAH ADA --}}
    @if(! empty($availableUsers))
        <div class="kr-card">
            <h2><i class="fa-solid fa-user-check"></i> Daftarkan User Kurir yang Sudah Ada</h2>
            <p class="small text-muted">
                Ada {{ count($availableUsers) }} user dengan role <strong>kurir</strong> yang belum terdaftar sebagai kurir toko.
            </p>
            <form method="post" action="{{ route('admin.couriers.add-existing') }}">
                @csrf
                <div class="kr-field">
                    <label>Pilih User</label>
                    <select name="user_id" required>
                        <option value="">-- Pilih User --</option>
                        @foreach($availableUsers as $u)
                            <option value="{{ $u['id'] }}">{{ $u['name'] }} · {{ $u['email'] }}</option>
                        @endforeach
                    </select>
                </div>
                <button class="kr-btn orange">
                    <i class="fa-solid fa-check"></i> Daftarkan sebagai Kurir
                </button>
            </form>
        </div>
    @endif

</div>
@endsection