@extends('admin._layout')
@section('title', 'Kelola Kategori')

@section('admin-content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h1 class="h3 fw-bold mb-0">Kelola Kategori</h1>
        <div class="text-muted small">Tambah dan hapus kategori produk.</div>
    </div>
    <button class="btn btn-pm" data-bs-toggle="modal" data-bs-target="#modalKategori">
        <i class="fa-solid fa-plus me-1"></i> Tambah Kategori
    </button>
</div>

<div class="table-responsive">
    <table class="table table-sm align-middle bg-white rounded shadow-sm">
        <thead class="table-light">
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th style="width:90px">Urutan</th>
                <th style="width:90px" class="text-end">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($categories as $c)
            <tr>
                <td class="small">{{ $c['id'] ?? '-' }}</td>
                <td>{{ $c['name'] ?? $c['nama'] ?? '-' }}</td>
                <td>{{ $c['sort_order'] ?? $c['urutan'] ?? 0 }}</td>
                <td class="text-end">
                    <form method="post" action="{{ route('admin.categories.delete', $c['id']) }}" class="d-inline"
                          onsubmit="return confirm('Hapus kategori ini?')">
                        @csrf
                        <button class="btn btn-sm btn-outline-danger">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="4" class="text-center text-muted py-3">Belum ada kategori.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- Modal Tambah Kategori --}}
<div class="modal fade" id="modalKategori" tabindex="-1">
    <div class="modal-dialog">
        <form method="post" action="{{ route('admin.categories.store') }}" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title">Tambah Kategori</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label small">Nama Kategori</label>
                    <input type="text" name="name" class="form-control" placeholder="Contoh: Sayur & Buah" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small">Urutan</label>
                    <input type="number" name="urutan" class="form-control" value="0" min="0">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button class="btn btn-pm">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection