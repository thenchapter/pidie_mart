<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name', 'email', 'password',
        'role', 'no_hp', 'alamat', 'kecamatan',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function toko()      { return $this->hasOne(Toko::class, 'user_id'); }
    public function keranjang() { return $this->hasMany(Keranjang::class, 'user_id'); }
    public function pesanan()   { return $this->hasMany(Pesanan::class, 'user_id'); }
    public function kurirToko() { return $this->hasMany(KurirToko::class, 'user_id'); }
}