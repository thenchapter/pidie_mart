@extends('admin._layout')
@section('title', 'Dashboard Admin')

@section('admin-content')
<h1 class="h3 fw-bold mb-3">Dashboard Admin</h1>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-3 p-3">
            <div class="small text-muted">Total User</div>
            <div class="fs-3 fw-bold">{{ $jumlahUser }}</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-3 p-3">
            <div class="small text-muted">Total Produk</div>
            <div class="fs-3 fw-bold">{{ $jumlahProduk }}</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-3 p-3">
            <div class="small text-muted">Total Pesanan</div>
            <div class="fs-3 fw-bold">{{ $jumlahPesanan }}</div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-3 p-3 mb-4">
    <div class="d-flex align-items-center gap-2">
        <i class="fa-solid fa-store text-success fs-5"></i>
        <div>
            <div class="small text-muted">Toko Aktif</div>
            <div class="fw-bold">Pidie Mart</div>
        </div>
    </div>
</div>

<form method="post" action="{{ route('admin.kirim.sheets') }}" class="mb-4">
    @csrf
    <button class="btn btn-or">
        <i class="fa-solid fa-cloud-arrow-up me-1"></i> Kirim Semua Data ke Google Sheets
    </button>
</form>

<h2 class="h5 fw-bold mb-2">Daftar User Terbaru</h2>
<div class="table-responsive">
    <table class="table table-sm align-middle bg-white rounded shadow-sm">
        <thead class="table-light">
            <tr>
                <th>Nama</th>
                <th>Email</th>
                <th>Role</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $u)
            <tr>
                <td>{{ $u['name'] ?? '-' }}</td>
                <td class="small">{{ $u['email'] ?? '-' }}</td>
                <td><span class="badge bg-secondary">{{ $u['role'] ?? '-' }}</span></td>
                <td>
                    @if($u['is_active'] ?? true)
                        <span class="badge bg-success">Aktif</span>
                    @else
                        <span class="badge bg-danger">Nonaktif</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr><td colspan="4" class="text-center text-muted py-3">Belum ada user.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection