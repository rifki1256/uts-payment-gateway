<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'user';
    protected $primaryKey = 'id_user';
    public $timestamps = false;

    protected $fillable = [
        'nama_pelanggan',
        'email',
        'password',
        'alamat',
        'no_hp',
        'tanggal_daftar',
        'foto',
        'nama_depan',
        'nama_belakang',
        'tanggal_lahir',
        'jenis_kelamin',
        'provinsi_kota',
        'jalan',
        'detail_alamat'
        
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function pesanan()
    {
        return $this->hasMany(\App\Models\Pesanan::class, 'id_pelanggan', 'id_user');
    }
}
