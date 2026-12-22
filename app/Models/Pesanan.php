<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model {
    protected $table = 'pesanan';
    protected $fillable = [
        'kode','user_id','toko_id','kurir_id','status',
        'total_produk','ongkir','total_bayar','alamat_antar','jarak_km','catatan',
    ];

    public function pembeli() { return $this->belongsTo(User::class, 'user_id'); }
    public function kurir()   { return $this->belongsTo(User::class, 'kurir_id'); }
    public function toko()    { return $this->belongsTo(Toko::class, 'toko_id'); }
    public function rincian() { return $this->hasMany(RincianPesanan::class, 'pesanan_id'); }
}