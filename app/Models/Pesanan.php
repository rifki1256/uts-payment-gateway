<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    protected $table = 'pesanan';
    protected $primaryKey = 'id_pesanan';
    public $timestamps = false;

    protected $fillable = [
        'id_pelanggan',
        'id_metode',
        'tanggal_bayar',
        'bukti_pembayaran',
        'statuspembayaran',
        'tanggal_pesanan',
        'total_bayar',
        'status',
        'alamat_pengiriman'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_pelanggan');
    }

    public function detailPesanan()
    {
        return $this->hasMany(DetailPesanan::class, 'id_pesanan');
    }

    public function pengambilan()
    {
        return $this->hasOne(Pengambilan::class, 'id_pesanan');
    }
}