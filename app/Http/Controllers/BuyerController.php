<?php

namespace App\Http\Controllers;

use App\Contracts\DataStore;
use App\Services\OrderService;
use App\Services\ShippingService;
use App\Support\Auth;
use DomainException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class BuyerController extends Controller
{
    public function __construct(private DataStore $db, private OrderService $orders) {}

    private function cartLines(): array
    {
        $lines = [];
        foreach ($this->db->where('cart_items', ['user_id' => Auth::user()['id']]) as $c) {
            if ($p = $this->db->find('products', $c['product_id'])) {
                $lines[] = ['item' => $c, 'product' => $p];
            }
        }

        return $lines;
    }

    // ================= KERANJANG =================
    public function cart()
    {
        $lines = $this->cartLines();
        $store = $lines ? $this->db->find('stores', $lines[0]['product']['store_id']) : null;
        $subtotal = array_sum(array_map(fn ($l) => $l['product']['price'] * $l['item']['qty'], $lines));

        return view('cart', compact('lines', 'store', 'subtotal'));
    }

    public function cartAdd(Request $r)
    {
        $data = $r->validate(['product_id' => 'required|string', 'qty' => 'required|integer|min:1|max:99']);
        $p = $this->db->find('products', $data['product_id']);
        if (! $p || ! $p['is_active']) {
            return back()->with('error', 'Produk tidak tersedia.');
        }
        $uid = Auth::user()['id'];

        return $this->db->lock('cart-'.$uid, function () use ($p, $data, $uid) {
            $cart = $this->db->where('cart_items', ['user_id' => $uid]);
            if ($cart && $cart[0]['store_id'] !== $p['store_id']) {
                return back()->with('error', 'Keranjang berisi produk dari warung lain. Kosongkan keranjang dulu untuk belanja di warung ini.');
            }
            $existing = collect($cart)->firstWhere('product_id', $p['id']);
            $qty = (int) $data['qty'] + (int) ($existing['qty'] ?? 0);
            if ($qty > (int) $p['stock']) {
                return back()->with('error', "Stok {$p['name']} hanya tersisa {$p['stock']}.");
            }
            if ($existing) {
                $this->db->update('cart_items', $existing['id'], ['qty' => $qty]);
            } else {
                $this->db->insert('cart_items', ['user_id' => $uid, 'store_id' => $p['store_id'], 'product_id' => $p['id'], 'qty' => $qty]);
            }

            return back()->with('ok', "{$p['name']} masuk keranjang.");
        });
    }

    public function cartUpdate(Request $r, string $id)
    {
        $item = $this->db->find('cart_items', $id);
        abort_unless($item && $item['user_id'] === Auth::user()['id'], 404);
        $qty = (int) $r->input('qty', 0);
        $p = $this->db->find('products', $item['product_id']);
        if ($qty <= 0) {
            $this->db->delete('cart_items', $id);
        } elseif ($p && $qty > (int) $p['stock']) {
            return back()->with('error', "Stok {$p['name']} hanya tersisa {$p['stock']}.");
        } else {
            $this->db->update('cart_items', $id, ['qty' => min($qty, 99)]);
        }

        return back();
    }

    public function cartClear()
    {
        foreach ($this->db->where('cart_items', ['user_id' => Auth::user()['id']]) as $c) {
            $this->db->delete('cart_items', $c['id']);
        }

        return back()->with('ok', 'Keranjang dikosongkan.');
    }

    public function cartRemove(string $id)
    {
        $item = $this->db->find('cart_items', $id);
        abort_unless($item && $item['user_id'] === Auth::user()['id'], 404);
        $this->db->delete('cart_items', $id);

        return back()->with('ok', 'Produk dihapus dari keranjang.');
    }

    public function cartRemoveSelected(Request $r)
    {
        $ids = $r->input('selected', []);
        if (! is_array($ids) || empty($ids)) {
            return back()->with('error', 'Pilih produk yang ingin dihapus.');
        }
        $uid = Auth::user()['id'];
        $count = 0;
        foreach ($ids as $id) {
            $item = $this->db->find('cart_items', $id);
            if ($item && $item['user_id'] === $uid) {
                $this->db->delete('cart_items', $id);
                $count++;
            }
        }

        return back()->with('ok', "{$count} item dihapus dari keranjang.");
    }

    // ================= CHECKOUT =================
    public function checkout(Request $r)
    {
        $uid = Auth::user()['id'];
        $selected = $r->input('selected', []);
        if (! is_array($selected)) $selected = [];

        $lines = [];
        foreach ($this->db->where('cart_items', ['user_id' => $uid]) as $c) {
            if (empty($selected) || in_array($c['id'], $selected, true)) {
                if ($p = $this->db->find('products', $c['product_id'])) {
                    $lines[] = ['item' => $c, 'product' => $p];
                }
            }
        }

        if (! $lines) {
            return redirect()->route('cart')->with('error', 'Pilih minimal satu produk untuk checkout.');
        }

        $store = $this->db->find('stores', $lines[0]['product']['store_id']);
        $subtotal = array_sum(array_map(fn ($l) => $l['product']['price'] * $l['item']['qty'], $lines));

        $user = $this->db->find('users', $uid);
        $alamatUser = [
            'recipient'    => $user['name'] ?? '-',
            'phone'        => $user['phone'] ?? '-',
            'full_address' => $user['alamat'] ?? '',
            'kecamatan'    => $user['kecamatan'] ?? '',
            'latitude'     => $user['latitude'] ?? null,
            'longitude'    => $user['longitude'] ?? null,
        ];

        $ongkir = 0;
        $diLuarJangkauan = false;
        $jarakKm = null;

        if (! empty($alamatUser['latitude']) && ! empty($alamatUser['longitude'])) {
            $fee = ShippingService::fee($store, [
                'latitude'  => $alamatUser['latitude'],
                'longitude' => $alamatUser['longitude'],
            ]);

            if ($fee === null) {
                $diLuarJangkauan = true;
                $jarakKm = ShippingService::km(
                    (float) $store['latitude'],
                    (float) $store['longitude'],
                    (float) $alamatUser['latitude'],
                    (float) $alamatUser['longitude']
                );
            } else {
                $ongkir  = $fee['fee'];
                $jarakKm = $fee['km'];
            }
        }

        $token = (string) Str::uuid();
        $shopMap = \App\Support\Shop::mapData($store);
        $selectedIds = array_map(fn ($l) => $l['item']['id'], $lines);

        return view('checkout', compact(
            'lines', 'store', 'subtotal', 'alamatUser', 'ongkir', 'token', 'shopMap',
            'selectedIds', 'diLuarJangkauan', 'jarakKm'
        ));
    }

    public function placeOrder(Request $r)
    {
        $uid = Auth::user()['id'];
        $user = $this->db->find('users', $uid);

        $d = $r->validate([
            'delivery_type'  => ['required', Rule::in(['antar', 'ambil'])],
            'payment_method' => ['required', Rule::in(['cod', 'transfer'])],
            'token'          => 'required|string|max:64',
            'note'           => 'nullable|string|max:200',
            'selected_ids'   => 'nullable|string',
        ]);

        $alamat = [
            'recipient'    => $user['name'] ?? '-',
            'phone'        => $user['phone'] ?? '-',
            'full_address' => $user['alamat'] ?? '',
            'kecamatan'    => $user['kecamatan'] ?? '',
            'latitude'     => $user['latitude'] ?? null,
            'longitude'    => $user['longitude'] ?? null,
        ];

        $selectedIds = [];
        if (! empty($d['selected_ids'])) {
            $selectedIds = array_filter(array_map('trim', explode(',', $d['selected_ids'])));
        }

        try {
            $order = $this->orders->checkout(
                $user,
                $d['delivery_type'],
                $alamat,
                $d['payment_method'],
                $d['token'],
                $d['note'] ?? null,
                $selectedIds
            );
        } catch (DomainException $e) {
            return redirect()->route('checkout')->with('error', $e->getMessage());
        }

        return redirect()->route('orders.show', $order['id'])->with('ok', 'Pesanan terkirim. Menunggu konfirmasi toko.');
    }

    public function addressStore(Request $r)
    {
        $d = $r->validate([
            'label' => 'required|string|max:30',
            'recipient' => 'required|string|max:80',
            'phone' => ['required', 'regex:/^[0-9+\- ]{9,16}$/'],
            'full_address' => 'required|string|max:200',
            'kecamatan' => ['required', Rule::in(config('pidiemart.kecamatan'))],
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
        ], ['latitude.required' => 'Tandai lokasi rumah Anda di peta.', 'longitude.required' => 'Tandai lokasi rumah Anda di peta.']);

        $this->db->insert('addresses', $d + ['user_id' => Auth::user()['id']]);

        return redirect()->route('checkout')->with('ok', 'Alamat disimpan.');
    }

    // ================= PESANAN =================
    public function orders()
    {
        $orders = array_reverse($this->db->where('orders', ['buyer_id' => Auth::user()['id']]));
        $stores = array_column($this->db->all('stores'), null, 'id');

        return view('orders.index', compact('orders', 'stores'));
    }

    public function orderShow(string $id)
    {
        $order = $this->db->find('orders', $id);
        abort_unless($order && $order['buyer_id'] === Auth::user()['id'], 404);
        $store = $this->db->find('stores', $order['store_id']);
        $items = $this->db->where('order_items', ['order_id' => $id]);
        $payment = $this->db->where('payments', ['order_id' => $id])[0] ?? null;
        $address = $order['address_id'] ? $this->db->find('addresses', $order['address_id']) : null;
        $delivery = $this->db->where('deliveries', ['order_id' => $id])[0] ?? null;
        $courier = null;
        if ($delivery && ($c = $this->db->find('couriers', $delivery['courier_id']))) {
            $courier = $this->db->find('users', $c['user_id']);
        }

        return view('orders.show', compact('order', 'store', 'items', 'payment', 'address', 'delivery', 'courier'));
    }

    public function payProof(Request $r, string $id)
    {
        $order = $this->db->find('orders', $id);
        abort_unless($order && $order['buyer_id'] === Auth::user()['id'], 404);
        $payment = $this->db->where('payments', ['order_id' => $id, 'method' => 'transfer'])[0] ?? null;
        if (! $payment || $payment['status'] !== 'belum_bayar') {
            return back()->with('error', 'Konfirmasi pembayaran tidak bisa dilakukan.');
        }
        $r->validate(['proof' => 'required|image|max:3072']);
        $this->db->update('payments', $payment['id'], [
            'proof_file' => $r->file('proof')->store('pidiemart/bukti', 'public'),
            'status' => 'menunggu_verifikasi',
        ]);

        return back()->with('ok', 'Bukti transfer terkirim. Menunggu verifikasi toko.');
    }

    // ================= PROFIL USER =================
    public function profile()
    {
        $uid = Auth::user()['id'];
        $user = $this->db->find('users', $uid);

        $orders = array_reverse($this->db->where('orders', ['buyer_id' => $uid]));
        $stores = array_column($this->db->all('stores'), null, 'id');

        return view('profile', [
            'user'          => $user,
            'kecamatanList' => config('pidiemart.kecamatan', []),
            'orders'        => $orders,
            'stores'        => $stores,
            'totalPesanan'  => count($orders),
            'db'            => $this->db,
        ]);
    }

    public function profileUpdate(Request $r)
    {
        $kecamatanList = config('pidiemart.kecamatan', []);

        $data = $r->validate([
            'name'      => ['required', 'string', 'min:3', 'max:100', 'regex:/^[a-zA-Z\s.\-]+$/'],
            'phone'     => ['required', 'regex:/^(\+?62|0)8[\d\s\-]{7,14}$/'],
            'alamat'    => ['required', 'string', 'min:10', 'max:255'],
            'kecamatan' => ['required', Rule::in($kecamatanList)],
        ], [
            'name.required'      => 'Nama wajib diisi.',
            'name.min'           => 'Nama minimal 3 karakter.',
            'name.regex'         => 'Nama hanya boleh berisi huruf, spasi, titik, dan tanda hubung.',
            'phone.required'     => 'No. HP wajib diisi.',
            'phone.regex'        => 'Format No. HP tidak valid. Contoh: 081234567890 atau +6281234567890.',
            'alamat.required'    => 'Alamat wajib diisi.',
            'alamat.min'         => 'Alamat minimal 10 karakter.',
            'kecamatan.required' => 'Kecamatan wajib dipilih.',
            'kecamatan.in'       => 'Kecamatan tidak tersedia.',
        ]);

        $this->db->update('users', Auth::user()['id'], [
            'name'       => $data['name'],
            'phone'      => $data['phone'],
            'alamat'     => $data['alamat'],
            'kecamatan'  => $data['kecamatan'],
            'updated_at' => now()->toDateTimeString(),
        ]);

        return back()->with('ok', 'Data akun berhasil diperbarui.');
    }

    public function passwordUpdate(Request $r)
    {
        $data = $r->validate([
            'current_password' => 'required|string',
            'password'         => 'required|string|min:8|confirmed',
        ], [
            'current_password.required' => 'Kata sandi lama wajib diisi.',
            'password.required'         => 'Kata sandi baru wajib diisi.',
            'password.min'              => 'Kata sandi baru minimal 8 karakter.',
            'password.confirmed'        => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $user = $this->db->find('users', Auth::user()['id']);

        if (! $user || ! Hash::check($data['current_password'], $user['password_hash'])) {
            return back()->with('error', 'Kata sandi lama salah.');
        }

        $this->db->update('users', Auth::user()['id'], [
            'password_hash' => Hash::make($data['password']),
            'updated_at'    => now()->toDateTimeString(),
        ]);

        return back()->with('ok', 'Kata sandi berhasil diubah.');
    }

    // ================= SIMPAN LOKASI =================
    public function saveLocation(Request $r)
    {
        $data = $r->validate([
            'latitude'  => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
        ]);

        $this->db->update('users', Auth::user()['id'], [
            'latitude'   => (float) $data['latitude'],
            'longitude'  => (float) $data['longitude'],
            'updated_at' => now()->toDateTimeString(),
        ]);

        return response()->json(['ok' => true, 'pesan' => 'Lokasi disimpan ke profil.']);
    }
}