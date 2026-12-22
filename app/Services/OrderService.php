<?php

namespace App\Services;

use App\Contracts\DataStore;
use App\Support\Fmt;
use DomainException;

class OrderService
{
    public function __construct(private DataStore $db) {}

    /**
     * Checkout: semua harga dihitung ulang di server, stok dikunci.
     *
     * $alamat bisa berupa:
     *  - string  → address_id (ambil dari tabel addresses)
     *  - array   → langsung dari profil (recipient, phone, full_address, kecamatan, latitude, longitude)
     */
    public function checkout(array $user, string $deliveryType, $alamat, string $method, string $token, ?string $note): array
    {
        return $this->db->lock('checkout', function () use ($user, $deliveryType, $alamat, $method, $token, $note) {
            // Cegah pesanan ganda
            if ($dup = $this->db->where('orders', ['checkout_token' => $token])) {
                return $dup[0];
            }
            if (! in_array($deliveryType, ['antar', 'ambil'], true) || ! in_array($method, ['cod', 'transfer'], true)) {
                throw new DomainException('Pilihan pengantaran atau pembayaran tidak valid.');
            }

            $cart = $this->db->where('cart_items', ['user_id' => $user['id']]);
            if (! $cart) {
                throw new DomainException('Keranjang masih kosong.');
            }
            $store = $this->db->find('stores', $cart[0]['store_id']);
            if (! $store) {
                throw new DomainException('Warung tidak ditemukan.');
            }
            if (! Fmt::isOpen($store)) {
                throw new DomainException($store['name'].' sedang tutup.');
            }

            $lines = [];
            $subtotal = 0;
            foreach ($cart as $c) {
                $p = $this->db->find('products', $c['product_id']);
                if (! $p || ! $p['is_active'] || $p['store_id'] !== $store['id']) {
                    throw new DomainException('Ada produk di keranjang yang sudah tidak tersedia.');
                }
                if ((int) $p['stock'] < (int) $c['qty']) {
                    throw new DomainException("Stok {$p['name']} tidak cukup (tersisa {$p['stock']}).");
                }
                $lines[] = [$p, (int) $c['qty']];
                $subtotal += (int) $p['price'] * (int) $c['qty'];
            }

            $fee = 0;
            $alamatArr = [];

            if ($deliveryType === 'antar') {
                // Ambil alamat: dari address_id (string) ATAU dari array profil
                if (is_string($alamat)) {
                    $addr = $this->db->find('addresses', $alamat);
                    if (! $addr || $addr['user_id'] !== $user['id']) {
                        throw new DomainException('Pilih alamat pengiriman.');
                    }
                    $alamatArr = [
                        'recipient'    => $addr['recipient'] ?? ($user['name'] ?? ''),
                        'phone'        => $addr['phone'] ?? ($user['phone'] ?? ''),
                        'full_address' => $addr['full_address'] ?? ($addr['alamat'] ?? ''),
                        'kecamatan'    => $addr['kecamatan'] ?? '',
                        'latitude'     => $addr['latitude'] ?? null,
                        'longitude'    => $addr['longitude'] ?? null,
                    ];
                } elseif (is_array($alamat)) {
                    $alamatArr = $alamat;
                } else {
                    throw new DomainException('Alamat pengiriman tidak ditemukan.');
                }

                // Pastikan alamat punya koordinat untuk hitung ongkir
                if (empty($alamatArr['latitude']) || empty($alamatArr['longitude'])) {
                    throw new DomainException('Alamat belum memiliki titik lokasi (peta). Lengkapi di profil.');
                }

                $r = ShippingService::fee($store, $alamatArr);
                if (! $r) {
                    throw new DomainException('Alamat Anda di luar jangkauan antar toko ini.');
                }
                $fee = $r['fee'];
            }

            $order = $this->db->insert('orders', [
                'buyer_id'           => $user['id'],
                'store_id'           => $store['id'],
                'address_id'         => is_string($alamat) ? $alamat : null,
                'recipient'          => $alamatArr['recipient']    ?? ($user['name'] ?? ''),
                'phone'              => $alamatArr['phone']        ?? ($user['phone'] ?? ''),
                'delivery_address'   => $alamatArr['full_address'] ?? '',
                'delivery_kecamatan' => $alamatArr['kecamatan']    ?? '',
                'delivery_lat'       => $alamatArr['latitude']     ?? null,
                'delivery_lng'       => $alamatArr['longitude']    ?? null,
                'delivery_type'      => $deliveryType,
                'subtotal'           => $subtotal,
                'delivery_fee'       => $fee,
                'total'              => $subtotal + $fee,
                'status'             => 'menunggu_konfirmasi',
                'checkout_token'     => $token,
                'note'               => $note,
            ]);

            foreach ($lines as [$p, $qty]) {
                $this->db->insert('order_items', [
                    'order_id'     => $order['id'],
                    'product_id'   => $p['id'],
                    'product_name' => $p['name'],
                    'price'        => (int) $p['price'],
                    'qty'          => $qty,
                    'subtotal'     => (int) $p['price'] * $qty,
                ]);
                $this->db->update('products', $p['id'], ['stock' => (int) $p['stock'] - $qty]);
            }

            $this->db->insert('payments', [
                'order_id'   => $order['id'],
                'method'     => $method,
                'amount'     => $order['total'],
                'proof_file' => null,
                'status'     => 'belum_bayar',
            ]);

            foreach ($cart as $c) {
                $this->db->delete('cart_items', $c['id']);
            }

            return $order;
        });
    }

    /** Aksi pemilik warung terhadap pesanan. */
    public function ownerAction(array $order, string $action): void
    {
        $this->db->lock('order-'.$order['id'], function () use ($order, $action) {
            $order = $this->db->find('orders', $order['id']);
            $s = $order['status'];
            $map = [
                'terima' => ['menunggu_konfirmasi', 'diterima'],
                'tolak' => ['menunggu_konfirmasi', 'ditolak'],
                'proses' => ['diterima', 'diproses'],
                'siap' => ['diproses', 'siap'],
                'selesai' => ['siap', 'selesai'],
            ];
            if (! isset($map[$action]) || $map[$action][0] !== $s) {
                throw new DomainException('Aksi tidak bisa dilakukan pada status saat ini.');
            }
            if ($action === 'selesai' && $order['delivery_type'] !== 'ambil') {
                throw new DomainException('Pesanan antar diselesaikan oleh kurir.');
            }
            if ($action === 'tolak') {
                foreach ($this->db->where('order_items', ['order_id' => $order['id']]) as $it) {
                    if ($p = $this->db->find('products', $it['product_id'])) {
                        $this->db->update('products', $p['id'], ['stock' => (int) $p['stock'] + (int) $it['qty']]);
                    }
                }
            }
            $this->db->update('orders', $order['id'], ['status' => $map[$action][1]]);
            if ($action === 'selesai') {
                $this->markPaidIfCod($order['id']);
            }
        });
    }

    public function assignCourier(array $order, array $courier): void
    {
        $this->db->lock('order-'.$order['id'], function () use ($order, $courier) {
            $order = $this->db->find('orders', $order['id']);
            if ($order['delivery_type'] !== 'antar') {
                throw new DomainException('Pesanan ambil sendiri tidak memerlukan kurir.');
            }
            if (! in_array($order['status'], ['diterima', 'diproses', 'siap'], true)) {
                throw new DomainException('Terima pesanan dulu sebelum menugaskan kurir.');
            }
            if ($old = $this->db->where('deliveries', ['order_id' => $order['id']])) {
                $this->db->update('deliveries', $old[0]['id'], ['courier_id' => $courier['id'], 'status' => 'ditugaskan']);
            } else {
                $this->db->insert('deliveries', [
                    'order_id' => $order['id'], 'courier_id' => $courier['id'],
                    'status' => 'ditugaskan', 'assigned_at' => now('Asia/Jakarta')->toDateTimeString(), 'delivered_at' => null,
                ]);
            }
        });
    }

    /** Aksi kurir: terima, antar, selesai. */
    public function courierAction(array $delivery, string $action): void
    {
        $this->db->lock('order-'.$delivery['order_id'], function () use ($delivery, $action) {
            $delivery = $this->db->find('deliveries', $delivery['id']);
            $order = $this->db->find('orders', $delivery['order_id']);
            if ($action === 'terima' && $delivery['status'] === 'ditugaskan') {
                $this->db->update('deliveries', $delivery['id'], ['status' => 'diterima']);
            } elseif ($action === 'antar' && $delivery['status'] === 'diterima') {
                if ($order['status'] !== 'siap') {
                    throw new DomainException('Pesanan belum siap diambil dari warung.');
                }
                $this->db->update('deliveries', $delivery['id'], ['status' => 'diantar']);
                $this->db->update('orders', $order['id'], ['status' => 'diantar']);
            } elseif ($action === 'selesai' && $delivery['status'] === 'diantar') {
                $this->db->update('deliveries', $delivery['id'], ['status' => 'selesai', 'delivered_at' => now('Asia/Jakarta')->toDateTimeString()]);
                $this->db->update('orders', $order['id'], ['status' => 'selesai']);
                $this->markPaidIfCod($order['id']);
            } else {
                throw new DomainException('Aksi tidak bisa dilakukan pada status saat ini.');
            }
        });
    }

    private function markPaidIfCod(string $orderId): void
    {
        foreach ($this->db->where('payments', ['order_id' => $orderId, 'method' => 'cod']) as $p) {
            $this->db->update('payments', $p['id'], ['status' => 'lunas']);
        }
    }
}