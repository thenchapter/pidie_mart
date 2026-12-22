<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Toko extends Model {
    protected $table = 'toko';
    protected $fillable = [
        'user_id','nama','deskripsi','foto','alamat','kecamatan',
        'lintang','bujur','jam_buka','jam_tutup',
        'ongkir_dasar','km_dasar','ongkir_per_km','km_maksimal','aktif',
    ];
    protected $casts = ['aktif' => 'boolean'];

    public function pemilik() { return $this->belongsTo(User::class, 'user_id'); }
    public function produk()  { return $this->hasMany(Produk::class, 'toko_id'); }
    public function pesanan() { return $this->hasMany(Pesanan::class, 'toko_id'); }
}