<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model {
    protected $table = 'produk';
    protected $fillable = ['toko_id','kategori_id','nama','deskripsi','harga','stok','foto','aktif'];
    protected $casts = ['aktif' => 'boolean'];

    public function toko()     { return $this->belongsTo(Toko::class, 'toko_id'); }
    public function kategori() { return $this->belongsTo(Kategori::class, 'kategori_id'); }
}