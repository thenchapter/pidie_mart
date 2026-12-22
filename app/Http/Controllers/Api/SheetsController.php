<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Http;
use App\Models\User;
use App\Models\Kategori;
use App\Models\Toko;
use App\Models\Produk;
use App\Models\Keranjang;
use App\Models\Pesanan;
use App\Models\RincianPesanan;
use App\Models\KurirToko;

class SheetsController extends Controller
{
    /**
     * Kirim SEMUA tabel ke Google Sheets.
     */
    public function kirimSemua()
    {
        $url = env('SHEETS_WEBAPP_URL');
        if (! $url) {
            return response()->json(['error' => 'SHEETS_WEBAPP_URL belum diset di .env'], 500);
        }

        $payload = [
            'tabel' => [
                'users'           => User::orderBy('id')->get()->toArray(),
                'kategori'        => Kategori::orderBy('id')->get()->toArray(),
                'toko'            => Toko::orderBy('id')->get()->toArray(),
                'produk'          => Produk::orderBy('id')->get()->toArray(),
                'keranjang'       => Keranjang::orderBy('id')->get()->toArray(),
                'pesanan'         => Pesanan::orderBy('id')->get()->toArray(),
                'rincian_pesanan' => RincianPesanan::orderBy('id')->get()->toArray(),
                'kurir_toko'      => KurirToko::orderBy('id')->get()->toArray(),
            ],
        ];

        $res = Http::withOptions(['allow_redirects' => true])
            ->timeout(30)
            ->post($url, $payload);

        return response()->json([
            'status'  => $res->status(),
            'respons' => $res->json(),
        ]);
    }

    /**
     * Kirim SATU tabel ke Google Sheets.
     */
    public function kirimTabel($tabel)
    {
        $url = env('SHEETS_WEBAPP_URL');
        if (! $url) {
            return response()->json(['error' => 'SHEETS_WEBAPP_URL belum diset di .env'], 500);
        }

        $map = [
            'users'           => User::class,
            'kategori'        => Kategori::class,
            'toko'            => Toko::class,
            'produk'          => Produk::class,
            'keranjang'       => Keranjang::class,
            'pesanan'         => Pesanan::class,
            'rincian_pesanan' => RincianPesanan::class,
            'kurir_toko'      => KurirToko::class,
        ];

        if (! isset($map[$tabel])) {
            return response()->json(['error' => 'Tabel tidak dikenal'], 404);
        }

        $data = $map[$tabel]::orderBy('id')->get()->toArray();

        $res = Http::withOptions(['allow_redirects' => true])
            ->timeout(30)
            ->post($url, [
                'sheet' => $tabel,
                'data'  => $data,
            ]);

        return response()->json([
            'status'  => $res->status(),
            'respons' => $res->json(),
        ]);
    }

    /**
     * Kirim tabel users ke Google Sheets (dipanggil otomatis saat user daftar).
     */
    public function kirimUserKeSheets()
    {
        $url = env('SHEETS_WEBAPP_URL');
        if (! $url) {
            \Log::warning('SHEETS_WEBAPP_URL belum diset');
            return;
        }

        $data = User::orderBy('id')->get()->toArray();

        try {
            $res = Http::withOptions(['allow_redirects' => true])
                ->timeout(30)
                ->post($url, [
                    'sheet' => 'users',
                    'data'  => $data,
                ]);

            \Log::info('Kirim users ke Sheets: ' . $res->status());
        } catch (\Exception $e) {
            \Log::error('Gagal kirim users: ' . $e->getMessage());
        }
    }
}