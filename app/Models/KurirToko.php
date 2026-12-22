<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class KurirToko extends Model {
    protected $table = 'kurir_toko';
    protected $fillable = ['toko_id','user_id','aktif'];
    protected $casts = ['aktif' => 'boolean'];
}