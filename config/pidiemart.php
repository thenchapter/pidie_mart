<?php

return [
    // Pendekatan jarak jalan = jarak garis lurus x faktor ini
    'road_factor' => 1.3,

    // Titik tengah peta default (Sigli, Kabupaten Pidie)
    'map_center' => [5.3833, 95.9667],

    // Ikon kategori (Font Awesome) yang bisa dipilih pemilik
    'icons' => [
        'fa-wheat-awn' => 'Sembako', 'fa-mug-hot' => 'Kopi dan teh', 'fa-bottle-water' => 'Minuman',
        'fa-cookie-bite' => 'Makanan ringan', 'fa-egg' => 'Lauk dan telur', 'fa-soap' => 'Kebersihan',
        'fa-pencil' => 'Alat tulis', 'fa-box-open' => 'Lainnya',
    ],

    // Daftar kecamatan di Kabupaten Pidie (silakan sesuaikan)
    'kecamatan' => [
        'Batee', 'Delima', 'Geulumpang Tiga', 'Glumpang Baro', 'Grong Grong',
        'Indrajaya', 'Kembang Tanjong', 'Keumala', 'Kota Sigli', 'Mane',
        'Mila', 'Muara Tiga', 'Mutiara', 'Mutiara Timur', 'Padang Tiji',
        'Peukan Baro', 'Pidie', 'Sakti', 'Simpang Tiga', 'Tangse', 'Titeue',
        'Tiro/Truseb',
    ],
];
