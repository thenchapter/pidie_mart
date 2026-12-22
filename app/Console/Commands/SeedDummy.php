<?php

namespace App\Console\Commands;

use App\Contracts\DataStore;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class SeedDummy extends Command
{
    protected $signature = 'pidiemart:seed {--fresh : hapus semua data lama}';

    protected $description = 'Isi data dummy PidieMart untuk pengujian';

    public function handle(DataStore $db): int
    {
        if ($this->option('fresh')) {
            foreach (glob(storage_path('app/pidiemart/*.json')) ?: [] as $f) {
                unlink($f);
            }
        } elseif ($db->all('users')) {
            $this->error('Data sudah ada. Pakai --fresh untuk mengulang dari awal.');

            return self::FAILURE;
        }

        $pw = Hash::make('password');
        $user = fn ($name, $email, $role, $storeId = null) => $db->insert('users', [
            'name' => $name, 'email' => $email, 'phone' => '08123456789', 'password_hash' => $pw,
            'role' => $role, 'store_id' => $storeId, 'is_active' => true,
        ]);

        $user('Budi Pembeli', 'pembeli@pidiemart.test', 'pembeli');
        $owner = $user('Pemilik Pidie Mart', 'pemilik@pidiemart.test', 'pemilik');

        $shop = $db->insert('stores', [
            'owner_id' => $owner['id'], 'name' => 'Pidie Mart',
            'description' => 'Semua kebutuhan harian dalam satu toko: sembako, minuman, makanan ringan, perlengkapan rumah, dan alat tulis. Pesan dari rumah, kami antar.',
            'photo' => null, 'address' => 'Jl. Lintas Sigli-Banda Aceh, Kota Sigli', 'kecamatan' => 'Kota Sigli',
            'latitude' => 5.3790, 'longitude' => 95.9640, 'is_open_manual' => true, 'open_time' => '07:00', 'close_time' => '21:00',
            'delivery_base_fee' => 5000, 'delivery_base_km' => 2, 'delivery_per_km' => 2000, 'delivery_max_km' => 10,
            'bank_account_info' => 'BSI 7001234567 a.n. Pidie Mart',
        ]);
        $db->update('users', $owner['id'], ['store_id' => $shop['id']]);

        $cat = fn ($name, $icon) => $db->insert('categories', ['store_id' => $shop['id'], 'name' => $name, 'icon' => $icon]);
        $prod = fn ($c, $name, $desc, $price, $stock) => $db->insert('products', [
            'store_id' => $shop['id'], 'category_id' => $c['id'], 'name' => $name, 'description' => $desc,
            'price' => $price, 'stock' => $stock, 'photo' => null, 'is_active' => true,
        ]);

        $sembako = $cat('Sembako', 'fa-wheat-awn');
        $prod($sembako, 'Beras 5 kg', 'Beras pulen kualitas medium, kemasan 5 kg.', 68000, 30);
        $prod($sembako, 'Minyak goreng 1 liter', 'Minyak goreng kemasan pouch.', 18000, 40);
        $prod($sembako, 'Gula pasir 1 kg', 'Gula pasir putih.', 17000, 25);
        $prod($sembako, 'Tepung terigu 1 kg', 'Serbaguna untuk kue dan gorengan.', 13000, 20);
        $kopi = $cat('Kopi dan teh', 'fa-mug-hot');
        $prod($kopi, 'Kopi Gayo bubuk 200 g', 'Kopi arabika Gayo, sangrai medium.', 35000, 20);
        $prod($kopi, 'Teh celup isi 25', 'Teh celup hitam.', 9000, 35);
        $minum = $cat('Minuman', 'fa-bottle-water');
        $prod($minum, 'Air mineral 600 ml', 'Air mineral botol.', 4000, 120);
        $prod($minum, 'Air galon isi ulang', 'Galon 19 liter (tukar galon kosong).', 20000, 15);
        $snack = $cat('Makanan ringan', 'fa-cookie-bite');
        $prod($snack, 'Keripik pisang', 'Keripik pisang renyah.', 12000, 50);
        $prod($snack, 'Kue timphan (5 pcs)', 'Kue tradisional Aceh, dibuat hari ini.', 15000, 15);
        $lauk = $cat('Lauk dan telur', 'fa-egg');
        $prod($lauk, 'Telur ayam 10 butir', 'Telur ayam negeri.', 27000, 30);
        $prod($lauk, 'Mi instan goreng', 'Mi instan rasa goreng.', 3500, 200);
        $bersih = $cat('Kebersihan', 'fa-soap');
        $prod($bersih, 'Sabun cuci piring 400 ml', 'Sabun cuci piring cair.', 11000, 30);
        $prod($bersih, 'Deterjen 800 g', 'Deterjen bubuk.', 22000, 25);
        $atk = $cat('Alat tulis', 'fa-pencil');
        $prod($atk, 'Buku tulis 38 lembar', 'Buku tulis sampul warna.', 5000, 100);
        $prod($atk, 'Pulpen (3 pcs)', 'Pulpen tinta hitam.', 7000, 80);

        $kurir = $user('Rizki Kurir', 'kurir1@pidiemart.test', 'kurir', $shop['id']);
        $db->insert('couriers', ['user_id' => $kurir['id'], 'store_id' => $shop['id'], 'vehicle' => 'Motor', 'is_available' => true]);

        $this->info('Selesai. Semua akun memakai kata sandi: password');
        $this->table(['Peran', 'Email'], [
            ['Pembeli', 'pembeli@pidiemart.test'],
            ['Pemilik Pidie Mart', 'pemilik@pidiemart.test'],
            ['Kurir', 'kurir1@pidiemart.test'],
        ]);

        return self::SUCCESS;
    }
}
