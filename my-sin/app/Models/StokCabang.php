<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StokCabang extends Model
{
    protected $table = 'stok_cabang';

    protected $fillable = [
        'barang_id',
        'stok'
    ];

    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }
}
