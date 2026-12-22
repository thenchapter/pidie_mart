@extends('admin._layout')
@section('title', 'Kelola Produk')

@section('admin-content')
@php
    $grouped = collect($products)->groupBy('category_id');
    $totalProduk = count($products);
    $kategoriAktif = collect($kategori)->filter(fn($k, $id) => isset($grouped[$id]));
@endphp

<style>
    .pm-toolbar{background:#fff;border:1px solid #d9e8d6;border-radius:1rem;padding:1rem;box-shadow:0 8px 24px -18px #0f3b1755}
    .pm-search-wrap{display:flex;align-items:center;gap:.5rem;background:var(--g0);border:1px solid #d9e8d6;border-radius:.75rem;padding:.35rem .75rem;transition:border-color .15s ease,box-shadow .15s ease}
    .pm-search-wrap:focus-within{border-color:var(--g5);box-shadow:0 0 0 3px #3d8b4022;background:#fff}
    .pm-search-wrap i{color:var(--g7);font-size:.95rem}
    .pm-search-wrap input{border:0;outline:0;background:transparent;width:100%;font-size:.95rem;padding:.35rem 0}
    .pm-cat-scroll{display:flex;gap:.5rem;overflow-x:auto;padding-bottom:.25rem;scrollbar-width:thin}
    .pm-cat-scroll::-webkit-scrollbar{height:6px}
    .pm-cat-scroll::-webkit-scrollbar-thumb{background:#cfe3cb;border-radius:99px}
    .pm-cat-btn{flex:0 0 auto;display:inline-flex;align-items:center;gap:.4rem;padding:.45rem .85rem;border-radius:99px;border:1px solid #d9e8d6;background:#fff;color:var(--ink);font-size:.85rem;font-weight:600;white-space:nowrap;transition:all .15s ease}
    .pm-cat-btn:hover{border-color:var(--g5);background:var(--g0)}
    .pm-cat-btn .count{background:var(--g0);color:var(--g9);font-size:.7rem;padding:.1rem .45rem;border-radius:99px}
    .pm-cat-btn.active{background:var(--g7);border-color:var(--g7);color:#fff}
    .pm-cat-btn.active .count{background:#ffffff26;color:#fff}
    @media (min-width: 768px){ .pm-toolbar{padding:1.25rem} }
</style>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h1 class="h3 fw-bold mb-0">Kelola Produk</h1>
        <div class="text-muted small">Dikelompokkan per kategori, dengan pencarian & filter.</div>
    </div>
    <button class="btn btn-pm" data-bs-toggle="modal" data-bs-target="#modalProduk">
        <i class="fa-solid fa-plus me-1"></i> Tambah Produk
    </button>
</div>

<div class="pm-toolbar mb-4">
    <div class="row g-3 align-items-center">
        <div class="col-12 col-lg-5">
            <div class="pm-search-wrap">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="search" id="cariProduk" placeholder="Cari nama produk..." autocomplete="off">
            </div>
        </div>
        <div class="col-12 col-lg-7">
            <div class="pm-cat-scroll">
                <button class="pm-cat-btn filter-cat active" data-cat="all">
                    Semua <span class="count">{{ $totalProduk }}</span>
                </button>
                @foreach($kategoriAktif as $id => $k)
                    <button class="pm-cat-btn filter-cat" data-cat="{{ $id }}">
                        {{ $k['name'] ?? $k['nama'] ?? '-' }}
                        <span class="count">{{ count($grouped[$id]) }}</span>
                    </button>
                @endforeach
            </div>
        </div>
    </div>
</div>

@if($totalProduk === 0)
    <div class="text-center py-5 bg-white rounded shadow-sm">
        <div class="display-1 text-muted opacity-25 mb-3">📦</div>
        <h3 class="h5 fw-semibold">Belum ada produk</h3>
        <p class="text-muted mb-0">Klik "Tambah Produk" untuk mulai menambahkan.</p>
    </div>
@else
    @foreach($kategoriAktif as $catId => $k)
        <section class="category-section mb-4" data-cat="{{ $catId }}">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <h2 class="h6 fw-bold mb-0">
                    <span class="border-start border-4 border-success ps-2 d-inline-block">
                        {{ $k['name'] ?? $k['nama'] ?? '-' }}
                    </span>
                </h2>
                <span class="text-muted small item-count">{{ count($grouped[$catId]) }} produk</span>
            </div>

            <div class="table-responsive">
                <table class="table table-sm align-middle bg-white rounded shadow-sm mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width:60px">Foto</th>
                            <th>Nama Produk</th>
                            <th style="width:130px">Harga</th>
                            <th style="width:70px">Stok</th>
                            <th style="width:90px">Status</th>
                            <th style="width:140px" class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($grouped[$catId] as $p)
                        <tr class="product-row" data-product-name="{{ strtolower($p['name'] ?? $p['nama'] ?? '') }}">
                            <td>
                                @if(! empty($p['photo']))
                                    <img src="{{ \Illuminate\Support\Str::startsWith($p['photo'], ['http://','https://']) ? $p['photo'] : asset($p['photo']) }}"
                                         alt="{{ $p['name'] ?? '' }}"
                                         style="width:40px;height:40px;object-fit:cover;border-radius:6px;border:1px solid #d9e8d6">
                                @else
                                    <div class="d-flex align-items-center justify-content-center bg-light"
                                         style="width:40px;height:40px;border-radius:6px;font-size:1.2rem">📦</div>
                                @endif
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $p['name'] ?? $p['nama'] ?? '-' }}</div>
                                @if(! empty($p['description']))
                                    <div class="small text-muted text-truncate" style="max-width:340px">
                                        {{ \Illuminate\Support\Str::limit($p['description'], 70) }}
                                    </div>
                                @endif
                            </td>
                            <td class="fw-semibold">{{ \App\Support\Fmt::rp($p['price'] ?? 0) }}</td>
                            <td>
                                @if(($p['stock'] ?? 0) <= 0)
                                    <span class="badge bg-danger">Habis</span>
                                @elseif(($p['stock'] ?? 0) <= 5)
                                    <span class="badge bg-warning text-dark">{{ $p['stock'] }}</span>
                                @else
                                    {{ $p['stock'] }}
                                @endif
                            </td>
                            <td>
                                @if($p['is_active'] ?? true)
                                    <span class="badge bg-success">Aktif</span>
                                @else
                                    <span class="badge bg-danger">Nonaktif</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <button class="btn btn-sm btn-outline-primary"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalEdit-{{ $p['id'] }}">
                                    <i class="fa-solid fa-pen"></i>
                                </button>
                                <form method="post" action="{{ route('admin.products.toggle', $p['id']) }}" class="d-inline">
                                    @csrf
                                    <button class="btn btn-sm btn-outline-secondary" title="Aktif / Nonaktif">
                                        <i class="fa-solid fa-toggle-on"></i>
                                    </button>
                                </form>
                                <form method="post" action="{{ route('admin.products.delete', $p['id']) }}" class="d-inline"
                                      onsubmit="return confirm('Hapus produk ini?')">
                                    @csrf
                                    <button class="btn btn-sm btn-outline-danger" title="Hapus">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    @endforeach
@endif

<div id="searchEmpty" class="text-center py-5 d-none">
    <div class="display-1 text-muted opacity-25 mb-3">🔍</div>
    <h3 class="h5 fw-semibold">Produk tidak ditemukan</h3>
    <p class="text-muted mb-0">Coba kata kunci lain.</p>
</div>

{{-- Modal Edit per produk --}}
@foreach($products as $p)
<div class="modal fade" id="modalEdit-{{ $p['id'] }}" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form method="post" action="{{ route('admin.products.update', $p['id']) }}" class="modal-content" enctype="multipart/form-data">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title">Edit Produk</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label small">Nama Produk</label>
                        <input type="text" name="name" class="form-control" value="{{ $p['name'] ?? '' }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small">Kategori</label>
                        <select name="category_id" class="form-select" required>
                            @foreach($kategori as $id => $k)
                                <option value="{{ $id }}" {{ ($p['category_id'] ?? '') == $id ? 'selected' : '' }}>
                                    {{ $k['name'] ?? $k['nama'] ?? '-' }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small">Harga (Rp)</label>
                        <input type="number" name="price" class="form-control" value="{{ $p['price'] ?? 0 }}" min="0" step="100" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small">Stok</label>
                        <input type="number" name="stock" class="form-control" value="{{ $p['stock'] ?? 0 }}" min="0" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label small">Deskripsi</label>
                        <textarea name="description" class="form-control" rows="2">{{ $p['description'] ?? '' }}</textarea>
                    </div>

                    <div class="col-12">
                        <label class="form-label small d-block">Foto Saat Ini</label>
                        @if(! empty($p['photo']))
                            <img src="{{ \Illuminate\Support\Str::startsWith($p['photo'], ['http://','https://']) ? $p['photo'] : asset($p['photo']) }}"
                                 alt="Foto produk"
                                 style="max-height:120px;border-radius:10px;border:1px solid #d9e8d6">
                        @else
                            <div class="text-muted small">Belum ada foto.</div>
                        @endif
                    </div>

                    <div class="col-12">
                        <label class="form-label small d-block">Ganti Foto (opsional)</label>
                        <div class="btn-group mb-2" role="group">
                            <input type="radio" class="btn-check foto-mode-radio" name="foto_mode" id="modeKeep-{{ $p['id'] }}" value="keep" checked data-target="{{ $p['id'] }}">
                            <label class="btn btn-outline-secondary btn-sm" for="modeKeep-{{ $p['id'] }}">Biarkan</label>

                            <input type="radio" class="btn-check foto-mode-radio" name="foto_mode" id="modeUpload-{{ $p['id'] }}" value="upload" data-target="{{ $p['id'] }}">
                            <label class="btn btn-outline-secondary btn-sm" for="modeUpload-{{ $p['id'] }}">
                                <i class="fa-solid fa-upload me-1"></i> Upload File
                            </label>

                            <input type="radio" class="btn-check foto-mode-radio" name="foto_mode" id="modeLink-{{ $p['id'] }}" value="link" data-target="{{ $p['id'] }}">
                            <label class="btn btn-outline-secondary btn-sm" for="modeLink-{{ $p['id'] }}">
                                <i class="fa-solid fa-link me-1"></i> Tempel Link
                            </label>
                        </div>

                        <div id="boxUpload-{{ $p['id'] }}" class="d-none">
                            <input type="file" name="photo_file" accept="image/*" class="form-control">
                            <div class="form-text">Format JPG/PNG, maks 4MB.</div>
                        </div>

                        <div id="boxLink-{{ $p['id'] }}" class="d-none">
                            <input type="url" name="photo_url" class="form-control" placeholder="https://i.pinimg.com/.../foto.jpg">
                            <div class="form-text">Tempel link gambar dari Pinterest / internet.</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button class="btn btn-pm">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endforeach

{{-- Modal Tambah Produk --}}
<div class="modal fade" id="modalProduk" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form method="post" action="{{ route('admin.products.store') }}" class="modal-content" enctype="multipart/form-data">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title">Tambah Produk</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label small">Nama Produk</label>
                        <input type="text" name="name" class="form-control" placeholder="Contoh: Bayam Segar" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small">Kategori</label>
                        <select name="category_id" class="form-select" required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($kategori as $id => $k)
                                <option value="{{ $id }}">{{ $k['name'] ?? $k['nama'] ?? '-' }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small">Harga (Rp)</label>
                        <input type="number" name="price" class="form-control" min="0" step="100" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small">Stok</label>
                        <input type="number" name="stock" class="form-control" min="0" value="0" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label small">Deskripsi</label>
                        <textarea name="description" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label small d-block">Foto Produk</label>
                        <div class="btn-group mb-2" role="group">
                            <input type="radio" class="btn-check" name="foto_mode" id="addModeUpload" value="upload" checked>
                            <label class="btn btn-outline-secondary btn-sm" for="addModeUpload">
                                <i class="fa-solid fa-upload me-1"></i> Upload File
                            </label>
                            <input type="radio" class="btn-check" name="foto_mode" id="addModeLink" value="link">
                            <label class="btn btn-outline-secondary btn-sm" for="addModeLink">
                                <i class="fa-solid fa-link me-1"></i> Tempel Link
                            </label>
                        </div>
                        <div id="addBoxUpload">
                            <input type="file" name="photo_file" accept="image/*" class="form-control">
                            <div class="form-text">Format JPG/PNG, maks 4MB.</div>
                        </div>
                        <div id="addBoxLink" class="d-none">
                            <input type="url" name="photo_url" class="form-control" placeholder="https://i.pinimg.com/.../foto.jpg">
                            <div class="form-text">Tempel link gambar dari Pinterest / internet.</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button class="btn btn-pm">Simpan Produk</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    const addUpload = document.getElementById('addModeUpload');
    const addLink   = document.getElementById('addModeLink');
    const addBoxU   = document.getElementById('addBoxUpload');
    const addBoxL   = document.getElementById('addBoxLink');
    if (addUpload && addLink) {
        addUpload.addEventListener('change', () => { addBoxU?.classList.remove('d-none'); addBoxL?.classList.add('d-none'); });
        addLink.addEventListener('change', () => { addBoxL?.classList.remove('d-none'); addBoxU?.classList.add('d-none'); });
    }

    document.querySelectorAll('.foto-mode-radio').forEach(radio => {
        radio.addEventListener('change', () => {
            const id = radio.dataset.target;
            if (!id) return;
            const boxU = document.getElementById('boxUpload-' + id);
            const boxL = document.getElementById('boxLink-' + id);
            if (radio.value === 'upload') { boxU?.classList.remove('d-none'); boxL?.classList.add('d-none'); }
            else if (radio.value === 'link') { boxL?.classList.remove('d-none'); boxU?.classList.add('d-none'); }
            else { boxU?.classList.add('d-none'); boxL?.classList.add('d-none'); }
        });
    });

    const input    = document.getElementById('cariProduk');
    const empty    = document.getElementById('searchEmpty');
    const sections = document.querySelectorAll('.category-section');
    const catBtns  = document.querySelectorAll('.filter-cat');

    function applyFilter() {
        const q = (input?.value || '').trim().toLowerCase();
        const activeCat = document.querySelector('.filter-cat.active')?.dataset.cat || 'all';
        let visible = 0;

        sections.forEach(section => {
            const cat = section.dataset.cat;
            const catMatch = activeCat === 'all' || activeCat === cat;
            let shown = 0;

            section.querySelectorAll('.product-row').forEach(row => {
                const name = row.dataset.productName || '';
                const matchQ = q === '' || name.includes(q);
                const show = catMatch && matchQ;
                row.classList.toggle('d-none', !show);
                if (show) shown++;
            });

            section.classList.toggle('d-none', shown === 0);
            const countEl = section.querySelector('.item-count');
            if (countEl) countEl.textContent = shown + ' produk';
            visible += shown;
        });

        empty?.classList.toggle('d-none', visible > 0);
    }

    input?.addEventListener('input', applyFilter);

    catBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            catBtns.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            applyFilter();
        });
    });

    applyFilter();
</script>
@endpush
@endsection