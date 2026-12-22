<?php

namespace App\Http\Controllers;

use App\Contracts\DataStore;
use App\Services\OrderService;
use App\Support\Auth;
use DomainException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class OwnerController extends Controller
{
    public function __construct(private DataStore $db, private OrderService $orders) {}

    /** Warung milik pemilik yang sedang login. */
    private function store(): array
    {
        $s = $this->db->where('stores', ['owner_id' => Auth::user()['id']])[0] ?? null;
        abort_unless($s, 403, 'Akun ini belum punya warung.');

        return $s;
    }

    private function ownOrder(string $id): array
    {
        $o = $this->db->find('orders', $id);
        abort_unless($o && $o['store_id'] === $this->store()['id'], 404);

        return $o;
    }

    public function dashboard()
    {
        $store = $this->store();
        $orders = array_reverse($this->db->where('orders', ['store_id' => $store['id']]));
        $buyers = array_column($this->db->all('users'), null, 'id');
        $done = array_filter($orders, fn ($o) => $o['status'] === 'selesai');
        $stats = [
            'baru' => count(array_filter($orders, fn ($o) => $o['status'] === 'menunggu_konfirmasi')),
            'berjalan' => count(array_filter($orders, fn ($o) => in_array($o['status'], ['diterima', 'diproses', 'siap', 'diantar'], true))),
            'selesai' => count($done),
            'omzet' => array_sum(array_column($done, 'total')),
        ];
        // Laporan penjualan per produk (pesanan selesai)
        $sales = [];
        foreach ($done as $o) {
            foreach ($this->db->where('order_items', ['order_id' => $o['id']]) as $it) {
                $sales[$it['product_name']]['qty'] = ($sales[$it['product_name']]['qty'] ?? 0) + $it['qty'];
                $sales[$it['product_name']]['total'] = ($sales[$it['product_name']]['total'] ?? 0) + $it['subtotal'];
            }
        }
        uasort($sales, fn ($a, $b) => $b['total'] <=> $a['total']);

        return view('owner.dashboard', compact('store', 'orders', 'buyers', 'stats', 'sales'));
    }

    public function order(string $id)
    {
        $store = $this->store();
        $order = $this->ownOrder($id);
        $items = $this->db->where('order_items', ['order_id' => $id]);
        $payment = $this->db->where('payments', ['order_id' => $id])[0] ?? null;
        $buyer = $this->db->find('users', $order['buyer_id']);
        $address = $order['address_id'] ? $this->db->find('addresses', $order['address_id']) : null;
        $delivery = $this->db->where('deliveries', ['order_id' => $id])[0] ?? null;
        $couriers = [];
        foreach ($this->db->where('couriers', ['store_id' => $store['id']]) as $c) {
            $couriers[] = $c + ['name' => $this->db->find('users', $c['user_id'])['name'] ?? '-'];
        }

        return view('owner.order', compact('store', 'order', 'items', 'payment', 'buyer', 'address', 'delivery', 'couriers'));
    }

    public function orderAction(Request $r, string $id)
    {
        $order = $this->ownOrder($id);
        $action = $r->validate(['action' => ['required', Rule::in(['terima', 'tolak', 'proses', 'siap', 'selesai'])]])['action'];
        try {
            $this->orders->ownerAction($order, $action);
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('ok', 'Status pesanan diperbarui.');
    }

    public function assign(Request $r, string $id)
    {
        $order = $this->ownOrder($id);
        $courier = $this->db->find('couriers', $r->validate(['courier_id' => 'required|string'])['courier_id']);
        abort_unless($courier && $courier['store_id'] === $order['store_id'], 403);
        try {
            $this->orders->assignCourier($order, $courier);
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('ok', 'Kurir ditugaskan.');
    }

    public function verifyPayment(string $id)
    {
        $payment = $this->db->find('payments', $id);
        $order = $payment ? $this->ownOrder($payment['order_id']) : abort(404);
        $this->db->update('payments', $payment['id'], ['status' => 'lunas']);

        return redirect()->route('owner.order', $order['id'])->with('ok', 'Pembayaran dikonfirmasi lunas.');
    }

    public function products()
    {
        $store = $this->store();
        $products = $this->db->where('products', ['store_id' => $store['id']]);
        $cats = $this->db->where('categories', ['store_id' => $store['id']]);

        return view('owner.products', compact('store', 'products', 'cats'));
    }

    private function productRules(): array
    {
        return [
            'name' => 'required|string|max:100',
            'category_id' => 'required|string',
            'description' => 'nullable|string|max:500',
            'price' => 'required|integer|min:100|max:100000000',
            'stock' => 'required|integer|min:0|max:100000',
            'photo' => 'nullable|image|max:2048',
        ];
    }

    private function ownCategory(string $catId, array $store): void
    {
        $c = $this->db->find('categories', $catId);
        abort_unless($c && $c['store_id'] === $store['id'], 422, 'Kategori tidak valid.');
    }

    public function productStore(Request $r)
    {
        $store = $this->store();
        $d = $r->validate($this->productRules());
        $this->ownCategory($d['category_id'], $store);
        $this->db->insert('products', [
            'store_id' => $store['id'], 'category_id' => $d['category_id'], 'name' => $d['name'],
            'description' => $d['description'] ?? '', 'price' => (int) $d['price'], 'stock' => (int) $d['stock'],
            'photo' => $r->hasFile('photo') ? $r->file('photo')->store('pidiemart', 'public') : null,
            'is_active' => true,
        ]);

        return back()->with('ok', 'Produk ditambahkan.');
    }

    public function productUpdate(Request $r, string $id)
    {
        $store = $this->store();
        $p = $this->db->find('products', $id);
        abort_unless($p && $p['store_id'] === $store['id'], 404);
        $d = $r->validate([
            'price' => 'required|integer|min:100|max:100000000',
            'stock' => 'required|integer|min:0|max:100000',
        ]);
        $this->db->update('products', $id, [
            'price' => (int) $d['price'], 'stock' => (int) $d['stock'], 'is_active' => $r->boolean('is_active'),
        ]);

        return back()->with('ok', "{$p['name']} diperbarui.");
    }

    public function productDelete(string $id)
    {
        $p = $this->db->find('products', $id);
        abort_unless($p && $p['store_id'] === $this->store()['id'], 404);
        $this->db->delete('products', $id);

        return back()->with('ok', 'Produk dihapus. Riwayat pesanan lama tetap tersimpan.');
    }

    public function categoryStore(Request $r)
    {
        $d = $r->validate([
            'name' => 'required|string|max:40',
            'icon' => ['required', Rule::in(array_keys(config('pidiemart.icons')))],
        ]);
        $this->db->insert('categories', ['store_id' => $this->store()['id'], 'name' => $d['name'], 'icon' => $d['icon']]);

        return back()->with('ok', 'Kategori ditambahkan.');
    }

    public function profile()
    {
        return view('owner.profile', ['store' => $this->store()]);
    }

    public function profileUpdate(Request $r)
    {
        $store = $this->store();
        $d = $r->validate([
            'name' => 'required|string|max:80',
            'description' => 'nullable|string|max:500',
            'address' => 'required|string|max:200',
            'kecamatan' => ['required', Rule::in(config('pidiemart.kecamatan'))],
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'open_time' => ['required', 'regex:/^\d{2}:\d{2}$/'],
            'close_time' => ['required', 'regex:/^\d{2}:\d{2}$/'],
            'delivery_base_fee' => 'required|integer|min:0|max:100000',
            'delivery_base_km' => 'required|numeric|min:0|max:50',
            'delivery_per_km' => 'required|integer|min:0|max:50000',
            'delivery_max_km' => 'required|numeric|min:0|max:100',
            'bank_account_info' => 'nullable|string|max:200',
            'photo' => 'nullable|image|max:2048',
        ]);
        $d['is_open_manual'] = $r->boolean('is_open_manual');
        $d['latitude'] = (float) $d['latitude'];
        $d['longitude'] = (float) $d['longitude'];
        unset($d['photo']);
        if ($r->hasFile('photo')) {
            $d['photo'] = $r->file('photo')->store('pidiemart', 'public');
        }
        $this->db->update('stores', $store['id'], $d);

        return back()->with('ok', 'Profil warung disimpan.');
    }

    public function couriers()
    {
        $store = $this->store();
        $rows = [];
        foreach ($this->db->where('couriers', ['store_id' => $store['id']]) as $c) {
            $rows[] = $c + ['user' => $this->db->find('users', $c['user_id'])];
        }

        return view('owner.couriers', compact('store', 'rows'));
    }

    public function courierStore(Request $r)
    {
        $store = $this->store();
        $d = $r->validate([
            'name' => 'required|string|max:80',
            'email' => 'required|email|max:120',
            'phone' => ['required', 'regex:/^[0-9+\- ]{9,16}$/'],
            'password' => 'required|string|min:8',
            'vehicle' => 'required|string|max:40',
        ]);
        $email = mb_strtolower($d['email']);
        if ($this->db->where('users', ['email' => $email])) {
            return back()->withInput()->withErrors(['email' => 'Email ini sudah terdaftar.']);
        }
        $user = $this->db->insert('users', [
            'name' => $d['name'], 'email' => $email, 'phone' => $d['phone'], 'password_hash' => Hash::make($d['password']),
            'role' => 'kurir', 'store_id' => $store['id'], 'is_active' => true,
        ]);
        $this->db->insert('couriers', ['user_id' => $user['id'], 'store_id' => $store['id'], 'vehicle' => $d['vehicle'], 'is_available' => true]);

        return back()->with('ok', 'Akun kurir dibuat. Berikan email dan kata sandi ke kurir.');
    }
}
