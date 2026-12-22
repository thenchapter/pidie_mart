<?php

namespace App\Http\Controllers;

use App\Contracts\DataStore;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    public function __construct(private DataStore $db) {}

    // ================= DASHBOARD =================
    public function dashboard()
    {
        $users    = $this->db->all('users');
        $products = $this->db->all('products');
        $orders   = $this->db->all('orders');

        return view('admin.dashboard', [
            'jumlahUser'    => count($users),
            'jumlahProduk'  => count($products),
            'jumlahPesanan' => count($orders),
            'users'         => $users,
        ]);
    }

    // ================= USER =================
    public function users()
    {
        return view('admin.users', ['users' => $this->db->all('users')]);
    }

    public function toggleUser($id)
    {
        $user = $this->db->find('users', $id);
        if (! $user) return back()->with('error', 'User tidak ditemukan.');

        $this->db->update('users', $id, [
            'is_active'  => ! $user['is_active'],
            'updated_at' => now()->toDateTimeString(),
        ]);

        return back()->with('ok', 'Status user diperbarui.');
    }

    public function deleteUser($id)
    {
        $this->db->delete('users', $id);
        return back()->with('ok', 'User dihapus.');
    }

    // ================= KATEGORI =================
    public function categories()
    {
        $categories = collect($this->db->all('categories'))
            ->map(function ($c) {
                $c['name'] = $c['name'] ?? $c['nama'] ?? '-';
                $c['nama'] = $c['nama'] ?? $c['name'];
                $c['sort_order'] = (int) ($c['sort_order'] ?? $c['urutan'] ?? 0);
                $c['urutan'] = (int) ($c['urutan'] ?? $c['sort_order'] ?? 0);
                return $c;
            })
            ->sortBy('sort_order')
            ->values()
            ->all();

        return view('admin.categories', ['categories' => $categories]);
    }

    public function categoryStore(Request $r)
    {
        $data = $r->validate([
            'name'   => 'required|string|max:80',
            'urutan' => 'nullable|integer|min:0',
        ]);

        $name = $data['name'];
        $sort = (int) ($data['urutan'] ?? 0);

        $this->db->insert('categories', [
            'id'         => 'CAT-' . Str::upper(Str::random(6)),
            'name'       => $name,
            'nama'       => $name,
            'sort_order' => $sort,
            'urutan'     => $sort,
            'created_at' => now()->toDateTimeString(),
            'updated_at' => now()->toDateTimeString(),
        ]);

        return back()->with('ok', 'Kategori berhasil ditambahkan.');
    }

    public function categoryDelete($id)
    {
        $this->db->delete('categories', $id);
        return back()->with('ok', 'Kategori dihapus.');
    }

    // ================= PRODUK =================
    public function products()
    {
        $products = $this->db->all('products');

        $kategori = collect($this->db->all('categories'))
            ->map(function ($k) {
                $k['name'] = $k['name'] ?? $k['nama'] ?? '-';
                $k['nama'] = $k['nama'] ?? $k['name'];
                $k['sort_order'] = (int) ($k['sort_order'] ?? $k['urutan'] ?? 0);
                $k['urutan'] = (int) ($k['urutan'] ?? $k['sort_order'] ?? 0);
                return $k;
            })
            ->sortBy('sort_order')
            ->keyBy('id');

        $validIds = $kategori->keys()->all();
        $lainnyaId = $kategori->firstWhere('name', 'Lainnya')['id'] ?? null;

        $products = collect($products)->map(function ($p) use ($validIds, $lainnyaId) {
            if (! in_array($p['category_id'] ?? null, $validIds, true) && $lainnyaId) {
                $this->db->update('products', $p['id'], [
                    'category_id' => $lainnyaId,
                    'updated_at'  => now()->toDateTimeString(),
                ]);
                $p['category_id'] = $lainnyaId;
            }
            return $p;
        })->all();

        return view('admin.products', [
            'products' => $products,
            'kategori' => $kategori,
        ]);
    }

    public function productStore(Request $r)
    {
        $data = $r->validate([
            'name'        => 'required|string|max:120',
            'category_id' => 'required|string',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
            'description' => 'nullable|string',
            'photo_url'   => 'nullable|url|max:500',
        ]);

        $this->db->insert('products', [
            'id'          => 'PRD-' . Str::upper(Str::random(6)),
            'store_id'    => null,
            'category_id' => $data['category_id'],
            'name'        => $data['name'],
            'description' => $data['description'] ?? '',
            'price'       => (float) $data['price'],
            'stock'       => (int) $data['stock'],
            'photo'       => $data['photo_url'] ?? null,
            'is_active'   => true,
            'created_at'  => now()->toDateTimeString(),
            'updated_at'  => now()->toDateTimeString(),
        ]);

        return back()->with('ok', 'Produk berhasil ditambahkan.');
    }

    public function productUpdate(Request $r, $id)
    {
        $product = $this->db->find('products', $id);
        if (! $product) return back()->with('error', 'Produk tidak ditemukan.');

        $data = $r->validate([
            'name'        => 'required|string|max:120',
            'category_id' => 'required|string',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
            'description' => 'nullable|string',
            'photo_url'   => 'nullable|url|max:500',
            'foto_mode'   => 'nullable|in:link,keep',
        ]);

        $update = [
            'name'        => $data['name'],
            'category_id' => $data['category_id'],
            'price'       => (float) $data['price'],
            'stock'       => (int) $data['stock'],
            'description' => $data['description'] ?? '',
            'updated_at'  => now()->toDateTimeString(),
        ];

        $mode = $data['foto_mode'] ?? 'keep';
        if ($mode === 'link' && ! empty($data['photo_url'])) {
            $update['photo'] = $data['photo_url'];
        }

        $this->db->update('products', $id, $update);

        return back()->with('ok', 'Produk berhasil diperbarui.');
    }

    public function toggleProduct($id)
    {
        $p = $this->db->find('products', $id);
        if (! $p) return back()->with('error', 'Produk tidak ditemukan.');

        $this->db->update('products', $id, [
            'is_active'  => ! ($p['is_active'] ?? true),
            'updated_at' => now()->toDateTimeString(),
        ]);

        return back()->with('ok', 'Status produk diperbarui.');
    }

    public function deleteProduct($id)
    {
        $this->db->delete('products', $id);
        return back()->with('ok', 'Produk dihapus.');
    }

    // ================= PESANAN =================
    public function orders()
{
    $orders = $this->db->all('orders');
    $users  = collect($this->db->all('users'))->keyBy('id');
    $stores = collect($this->db->all('stores'))->keyBy('id');

    return view('admin.orders', [
        'orders' => $orders,
        'users'  => $users,
        'stores' => $stores,
        'db'     => $this->db,
    ]);
}
    public function deleteOrder($id)
    {
        $this->db->delete('orders', $id);
        return back()->with('ok', 'Pesanan dihapus.');
    }

    public function orderDetail($id)
    {
        $order = $this->db->find('orders', $id);
        if (! $order) return back()->with('error', 'Pesanan tidak ditemukan.');

        $buyer = $this->db->find('users', $order['buyer_id']);
        $store = $this->db->find('stores', $order['store_id']);
        $items = $this->db->where('order_items', ['order_id' => $id]);
        $payment = $this->db->where('payments', ['order_id' => $id])[0] ?? null;
        $delivery = $this->db->where('deliveries', ['order_id' => $id])[0] ?? null;

        $courier = null;
        if ($delivery && ! empty($delivery['courier_id'])) {
            $courier = $this->db->find('couriers', $delivery['courier_id']);
            if ($courier) {
                $courierUser = $this->db->find('users', $courier['user_id']);
                if ($courierUser) $courier['user'] = $courierUser;
            }
        }

        $couriers = collect($this->db->all('couriers'))->map(function ($c) {
            $u = $this->db->find('users', $c['user_id'] ?? '');
            $c['user_name'] = $u['name'] ?? '-';
            $c['phone']     = $u['phone'] ?? '-';
            return $c;
        })->all();

        return view('admin.order-detail', compact('order', 'buyer', 'store', 'items', 'payment', 'delivery', 'courier', 'couriers'));
    }

    public function orderAction(Request $r, $id)
    {
        $order = $this->db->find('orders', $id);
        if (! $order) return back()->with('error', 'Pesanan tidak ditemukan.');

        $action = $r->input('action');
        if (! in_array($action, ['terima', 'tolak', 'proses', 'siap', 'selesai'], true)) {
            return back()->with('error', 'Aksi tidak dikenal.');
        }

        try {
            app(\App\Services\OrderService::class)->ownerAction($order, $action);
        } catch (\DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('ok', 'Status pesanan berhasil diperbarui.');
    }

    public function orderAssignCourier(Request $r, $id)
    {
        $order = $this->db->find('orders', $id);
        if (! $order) return back()->with('error', 'Pesanan tidak ditemukan.');

        $data = $r->validate(['courier_id' => 'required|string']);

        $courier = $this->db->find('couriers', $data['courier_id']);
        if (! $courier) return back()->with('error', 'Kurir tidak ditemukan.');

        try {
            app(\App\Services\OrderService::class)->assignCourier($order, $courier);
        } catch (\DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('ok', 'Kurir berhasil ditugaskan.');
    }

    public function orderVerifyPayment(Request $r, $id)
    {
        $payment = $this->db->find('payments', $id);
        if (! $payment) return back()->with('error', 'Pembayaran tidak ditemukan.');

        $action = $r->input('action');
        if (! in_array($action, ['lunas', 'tolak'], true)) {
            return back()->with('error', 'Aksi tidak dikenal.');
        }

        $this->db->update('payments', $id, [
            'status'     => $action === 'lunas' ? 'lunas' : 'belum_bayar',
            'updated_at' => now()->toDateTimeString(),
        ]);

        return back()->with('ok', $action === 'lunas' ? 'Pembayaran terverifikasi.' : 'Pembayaran ditolak.');
    }

    // ================= PENGATURAN TOKO =================
    public function storeSettings()
    {
        $store = $this->db->all('stores')[0] ?? null;

        if (! $store) {
            return back()->with('error', 'Data toko belum tersedia.');
        }

        return view('admin.store', ['store' => $store]);
    }

    public function storeSettingsUpdate(Request $r)
    {
        $store = $this->db->all('stores')[0] ?? null;
        if (! $store) {
            return back()->with('error', 'Data toko belum tersedia.');
        }

        $data = $r->validate([
            'name'              => 'required|string|max:150',
            'description'       => 'nullable|string|max:500',
            'address'           => 'required|string|max:255',
            'kecamatan'         => 'required|string|max:100',
            'latitude'          => 'required|numeric|between:-90,90',
            'longitude'         => 'required|numeric|between:-180,180',
            'open_time'         => 'required|string|max:5',
            'close_time'        => 'required|string|max:5',
            'delivery_base_fee' => 'required|numeric|min:0',
            'delivery_base_km'  => 'required|numeric|min:0',
            'delivery_per_km'   => 'required|numeric|min:0',
            'delivery_max_km'   => 'required|numeric|min:1|max:100',
        ]);

        $data['updated_at'] = now()->toDateTimeString();

        $this->db->update('stores', $store['id'], $data);

        return back()->with('ok', 'Pengaturan toko berhasil disimpan.');
    }

    // ================= SHEETS =================
    public function kirimKeSheets()
    {
        $url = env('SHEETS_WEBAPP_URL');
        if (! $url) return back()->with('error', 'SHEETS_WEBAPP_URL belum diset di .env');

        $payload = [
            'tabel' => [
                'users'           => $this->db->all('users'),
                'kategori'        => $this->db->all('categories'),
                'toko'            => $this->db->all('stores'),
                'produk'          => $this->db->all('products'),
                'keranjang'       => $this->db->all('cart_items'),
                'pesanan'         => $this->db->all('orders'),
                'rincian_pesanan' => $this->db->all('order_items'),
                'kurir_toko'      => $this->db->all('couriers'),
            ],
        ];

        try {
            $res = Http::withOptions(['allow_redirects' => true])
                ->timeout(30)
                ->post($url, $payload);

            return back()->with('ok', 'Data terkirim ke Sheets: ' . json_encode($res->json()));
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal kirim: ' . $e->getMessage());
        }
    }
    // ================= KURIR =================
public function couriers()
{
    $couriers = collect($this->db->all('couriers'))->map(function ($c) {
        $u = $this->db->find('users', $c['user_id'] ?? '');
        $c['user_name'] = $u['name'] ?? '-';
        $c['email']     = $u['email'] ?? '-';
        $c['phone']     = $u['phone'] ?? ($c['phone'] ?? '-');
        $c['is_active'] = $c['is_active'] ?? true;
        return $c;
    })->values()->all();

    // User role kurir yang belum terdaftar di tabel couriers
    $registeredIds = collect($couriers)->pluck('user_id')->all();
    $availableUsers = collect($this->db->where('users', ['role' => 'kurir']))
        ->filter(fn($u) => ! in_array($u['id'], $registeredIds, true))
        ->values()
        ->all();

    return view('admin.couriers', [
        'couriers'       => $couriers,
        'availableUsers' => $availableUsers,
    ]);
}

public function courierStore(Request $r)
{
    $data = $r->validate([
        'name'     => 'required|string|min:3|max:100',
        'email'    => 'required|email|max:150',
        'phone'    => ['required', 'regex:/^(\+?62|0)8[\d\s\-]{7,14}$/'],
        'password' => 'required|string|min:8',
    ], [
        'name.required'  => 'Nama wajib diisi.',
        'email.required' => 'Email wajib diisi.',
        'email.email'    => 'Format email tidak valid.',
        'phone.required' => 'No. HP wajib diisi.',
        'phone.regex'    => 'Format No. HP tidak valid. Contoh: 081234567890.',
        'password.required' => 'Kata sandi wajib diisi.',
        'password.min'      => 'Kata sandi minimal 8 karakter.',
    ]);

    // Cek email sudah dipakai
    if ($this->db->where('users', ['email' => strtolower($data['email'])])) {
        return back()->withInput()->withErrors(['email' => 'Email sudah terdaftar.']);
    }

    // Buat user role kurir
    $user = $this->db->insert('users', [
        'name'          => $data['name'],
        'email'         => strtolower($data['email']),
        'phone'         => $data['phone'],
        'password_hash' => \Illuminate\Support\Facades\Hash::make($data['password']),
        'role'          => 'kurir',
        'store_id'      => null,
        'is_active'     => true,
        'created_at'    => now()->toDateTimeString(),
        'updated_at'    => now()->toDateTimeString(),
    ]);

    // Buat entri di tabel couriers
    $this->db->insert('couriers', [
        'user_id'    => $user['id'],
        'name'       => $user['name'],
        'phone'      => $user['phone'],
        'is_active'  => true,
        'created_at' => now()->toDateTimeString(),
        'updated_at' => now()->toDateTimeString(),
    ]);

    return back()->with('ok', 'Kurir berhasil ditambahkan.');
}

public function courierToggle($id)
{
    $c = $this->db->find('couriers', $id);
    if (! $c) return back()->with('error', 'Kurir tidak ditemukan.');

    $this->db->update('couriers', $id, [
        'is_active'  => ! ($c['is_active'] ?? true),
        'updated_at' => now()->toDateTimeString(),
    ]);

    return back()->with('ok', 'Status kurir diperbarui.');
}

public function courierDelete($id)
{
    $c = $this->db->find('couriers', $id);
    if (! $c) return back()->with('error', 'Kurir tidak ditemukan.');

    $this->db->delete('couriers', $id);
    // Nonaktifkan user-nya (bukan hapus, supaya riwayat tetap)
    if (! empty($c['user_id'])) {
        $this->db->update('users', $c['user_id'], [
            'is_active'  => false,
            'updated_at' => now()->toDateTimeString(),
        ]);
    }

    return back()->with('ok', 'Kurir dihapus dan akunnya dinonaktifkan.');
}

public function courierAddExisting(Request $r)
{
    $data = $r->validate(['user_id' => 'required|string']);
    $user = $this->db->find('users', $data['user_id']);
    if (! $user || ($user['role'] ?? '') !== 'kurir') {
        return back()->with('error', 'User tidak ditemukan atau bukan role kurir.');
    }

    // Cek sudah ada di couriers
    $exists = collect($this->db->all('couriers'))->firstWhere('user_id', $user['id']);
    if ($exists) {
        return back()->with('error', 'User sudah terdaftar sebagai kurir.');
    }

    $this->db->insert('couriers', [
        'user_id'    => $user['id'],
        'name'       => $user['name'],
        'phone'      => $user['phone'] ?? '-',
        'is_active'  => true,
        'created_at' => now()->toDateTimeString(),
        'updated_at' => now()->toDateTimeString(),
    ]);

    return back()->with('ok', 'User berhasil didaftarkan sebagai kurir.');
}
}