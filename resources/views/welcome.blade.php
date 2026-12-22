<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Pidie Mart') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
        <script>
            tailwind.config = { darkMode: 'media' }
        </script>
    @endif
</head>
<body class="bg-[#FDFDFC] dark:bg-[#0a0a0a] text-[#1b1b18] dark:text-[#EDEDEC] min-h-screen antialiased">

    {{-- Navbar --}}
    <header class="sticky top-0 z-50 backdrop-blur bg-[#FDFDFC]/80 dark:bg-[#0a0a0a]/80 border-b border-[#e3e3e0] dark:border-[#3E3E3A]">
        <nav class="max-w-6xl mx-auto flex items-center justify-between px-6 py-4">
            <a href="/" class="flex items-center gap-2">
                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-[#f53003] text-white font-bold">P</span>
                <span class="font-semibold text-lg tracking-tight">Pidie Mart</span>
            </a>

            <div class="hidden md:flex items-center gap-8 text-sm">
                <a href="#kategori" class="text-[#706f6c] dark:text-[#A1A09A] hover:text-[#f53003] dark:hover:text-[#FF4433] transition">Kategori</a>
                <a href="#unggulan" class="text-[#706f6c] dark:text-[#A1A09A] hover:text-[#f53003] dark:hover:text-[#FF4433] transition">Unggulan</a>
                <a href="#tentang" class="text-[#706f6c] dark:text-[#A1A09A] hover:text-[#f53003] dark:hover:text-[#FF4433] transition">Tentang</a>
            </div>

            <div class="flex items-center gap-3">
                @auth
                    <a href="{{ url('/dashboard') }}"
                       class="px-5 py-2 rounded-lg text-sm font-medium bg-[#f53003] text-white hover:bg-[#d92802] transition">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="px-4 py-2 rounded-lg text-sm font-medium text-[#1b1b18] dark:text-[#EDEDEC] border border-[#e3e3e0] dark:border-[#3E3E3A] hover:border-[#f53003] transition">
                        Masuk
                    </a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}"
                           class="px-5 py-2 rounded-lg text-sm font-medium bg-[#f53003] text-white hover:bg-[#d92802] transition">
                            Daftar
                        </a>
                    @endif
                @endauth
            </div>
        </nav>
    </header>

    {{-- Hero --}}
    <section class="relative overflow-hidden">
        <div class="max-w-6xl mx-auto px-6 py-20 lg:py-28 grid lg:grid-cols-2 gap-12 items-center">
            <div>
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-medium bg-[#fff2f2] dark:bg-[#1D0002] text-[#f53003] dark:text-[#FF4433] border border-[#f53003]/20">
                    🛒 Belanja online lebih mudah
                </span>
                <h1 class="mt-5 text-4xl lg:text-5xl font-bold leading-tight tracking-tight">
                    Pidie Mart<br>
                    <span class="text-[#f53003] dark:text-[#FF4433]">Belanja Kebutuhan</span> Harian
                </h1>
                <p class="mt-5 text-base lg:text-lg text-[#706f6c] dark:text-[#A1A09A] leading-relaxed max-w-lg">
                    Produk segar, sembako, dan kebutuhan rumah tangga dari Pidie — diantar cepat ke depan pintu Anda.
                </p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="#kategori"
                       class="px-6 py-3 rounded-lg bg-[#f53003] text-white font-medium hover:bg-[#d92802] transition shadow-lg shadow-[#f53003]/20">
                        Mulai Belanja
                    </a>
                    <a href="#unggulan"
                       class="px-6 py-3 rounded-lg border border-[#e3e3e0] dark:border-[#3E3E3A] font-medium hover:border-[#f53003] transition">
                        Lihat Produk
                    </a>
                </div>
            </div>

            {{-- Ilustrasi / kartu promo --}}
            <div class="relative">
                <div class="rounded-2xl bg-gradient-to-br from-[#fff2f2] to-white dark:from-[#1D0002] dark:to-[#161615] border border-[#e3e3e0] dark:border-[#3E3E3A] p-8 shadow-xl">
                    <div class="grid grid-cols-2 gap-4">
                        <div class="rounded-xl bg-white dark:bg-[#161615] p-4 border border-[#e3e3e0] dark:border-[#3E3E3A]">
                            <div class="text-3xl">🥬</div>
                            <p class="mt-2 text-sm font-medium">Sayur Segar</p>
                            <p class="text-xs text-[#706f6c] dark:text-[#A1A09A]">Dari petani lokal</p>
                        </div>
                        <div class="rounded-xl bg-white dark:bg-[#161615] p-4 border border-[#e3e3e0] dark:border-[#3E3E3A]">
                            <div class="text-3xl">🍚</div>
                            <p class="mt-2 text-sm font-medium">Sembako</p>
                            <p class="text-xs text-[#706f6c] dark:text-[#A1A09A]">Harga terjangkau</p>
                        </div>
                        <div class="rounded-xl bg-white dark:bg-[#161615] p-4 border border-[#e3e3e0] dark:border-[#3E3E3A]">
                            <div class="text-3xl">🥤</div>
                            <p class="mt-2 text-sm font-medium">Minuman</p>
                            <p class="text-xs text-[#706f6c] dark:text-[#A1A09A]">Dingin & segar</p>
                        </div>
                        <div class="rounded-xl bg-white dark:bg-[#161615] p-4 border border-[#e3e3e0] dark:border-[#3E3E3A]">
                            <div class="text-3xl">🧴</div>
                            <p class="mt-2 text-sm font-medium">Kebersihan</p>
                            <p class="text-xs text-[#706f6c] dark:text-[#A1A09A]">Lengkap</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Kategori --}}
    <section id="kategori" class="max-w-6xl mx-auto px-6 py-16">
        <div class="mb-10">
            <h2 class="text-2xl lg:text-3xl font-bold">Kategori Produk</h2>
            <p class="mt-2 text-[#706f6c] dark:text-[#A1A09A]">Temukan kebutuhan Anda berdasarkan kategori.</p>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
            @php
                $kategori = [
                    ['emoji' => '🥬', 'nama' => 'Sayuran'],
                    ['emoji' => '🍎', 'nama' => 'Buah'],
                    ['emoji' => '🍚', 'nama' => 'Sembako'],
                    ['emoji' => '🥤', 'nama' => 'Minuman'],
                    ['emoji' => '🍪', 'nama' => 'Snack'],
                    ['emoji' => '🧴', 'nama' => 'Kebersihan'],
                ];
            @endphp
            @foreach ($kategori as $k)
                <a href="#" class="group rounded-xl border border-[#e3e3e0] dark:border-[#3E3E3A] p-5 text-center hover:border-[#f53003] dark:hover:border-[#FF4433] hover:bg-[#fff2f2] dark:hover:bg-[#1D0002] transition">
                    <div class="text-3xl group-hover:scale-110 transition">{{ $k['emoji'] }}</div>
                    <p class="mt-3 text-sm font-medium">{{ $k['nama'] }}</p>
                </a>
            @endforeach
        </div>
    </section>

    {{-- Produk Unggulan --}}
    <section id="unggulan" class="max-w-6xl mx-auto px-6 py-16">
        <div class="mb-10">
            <h2 class="text-2xl lg:text-3xl font-bold">Produk Unggulan</h2>
            <p class="mt-2 text-[#706f6c] dark:text-[#A1A09A]">Pilihan terbaik dengan harga bersahabat.</p>
        </div>
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
            @php
                $produk = [
                    ['nama' => 'Beras Premium 5kg', 'harga' => 'Rp 65.000', 'emoji' => '🍚'],
                    ['nama' => 'Minyak Goreng 2L', 'harga' => 'Rp 35.000', 'emoji' => '🫙'],
                    ['nama' => 'Telur Ayam 1kg', 'harga' => 'Rp 28.000', 'emoji' => '🥚'],
                    ['nama' => 'Gula Pasir 1kg', 'harga' => 'Rp 18.000', 'emoji' => '🧂'],
                ];
            @endphp
            @foreach ($produk as $p)
                <div class="group rounded-2xl border border-[#e3e3e0] dark:border-[#3E3E3A] bg-white dark:bg-[#161615] overflow-hidden hover:shadow-xl transition">
                    <div class="h-40 flex items-center justify-center bg-[#fff2f2] dark:bg-[#1D0002] text-6xl group-hover:scale-105 transition">
                        {{ $p['emoji'] }}
                    </div>
                    <div class="p-4">
                        <h3 class="font-medium text-sm">{{ $p['nama'] }}</h3>
                        <div class="mt-2 flex items-center justify-between">
                            <span class="text-[#f53003] dark:text-[#FF4433] font-semibold">{{ $p['harga'] }}</span>
                            <button class="text-xs px-3 py-1.5 rounded-lg bg-[#f53003] text-white hover:bg-[#d92802] transition">
                                + Keranjang
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Fitur / Tentang --}}
    <section id="tentang" class="max-w-6xl mx-auto px-6 py-16">
        <div class="rounded-3xl bg-[#fff2f2] dark:bg-[#1D0002] border border-[#f53003]/10 p-8 lg:p-12">
            <div class="grid lg:grid-cols-3 gap-8">
                <div>
                    <div class="text-3xl">🚚</div>
                    <h3 class="mt-4 font-semibold">Antar Cepat</h3>
                    <p class="mt-2 text-sm text-[#706f6c] dark:text-[#A1A09A]">Pengiriman same-day untuk area Pidie dan sekitarnya.</p>
                </div>
                <div>
                    <div class="text-3xl">💰</div>
                    <h3 class="mt-4 font-semibold">Harga Terjangkau</h3>
                    <p class="mt-2 text-sm text-[#706f6c] dark:text-[#A1A09A]">Langsung dari distributor, tanpa biaya berlebih.</p>
                </div>
                <div>
                    <div class="text-3xl">✅</div>
                    <h3 class="mt-4 font-semibold">Kualitas Terjamin</h3>
                    <p class="mt-2 text-sm text-[#706f6c] dark:text-[#A1A09A]">Produk segar dan bergaransi setiap pembelian.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Footer --}}
    <footer class="border-t border-[#e3e3e0] dark:border-[#3E3E3A] mt-8">
        <div class="max-w-6xl mx-auto px-6 py-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-sm text-[#706f6c] dark:text-[#A1A09A]">
            <p>&copy; {{ date('Y') }} Pidie Mart. Semua hak dilindungi.</p>
            <div class="flex gap-6">
                <a href="#" class="hover:text-[#f53003] transition">Kebijakan Privasi</a>
                <a href="#" class="hover:text-[#f53003] transition">Syarat & Ketentuan</a>
            </div>
        </div>
    </footer>

</body>
</html>