<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengambilan extends Model
{
    protected $table = 'pengambilan';
    protected $primaryKey = 'id_pengambilan';
    public $timestamps = false;

    protected $fillable = [
        'id_pesanan',
        'tanggal_pengambilan',
        'pj_pengambilan',
        'bukti_pengambilan'
    ];

    public function pesanan()
    {
        return $this->belongsTo(Pesanan::class, 'id_pesanan');
    }
}