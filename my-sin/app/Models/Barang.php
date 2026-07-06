<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $table = 'barang';

    protected $fillable = [
        'kode_barang',
        'nama_barang',
        'kategori',
        'deskripsi',
        'harga',
        'satuan',
        'status'
    ];

    public function stokCabang()
    {
        return $this->hasMany(StokCabang::class);
    }

    public function detailTransaksi()
    {
        return $this->hasMany(DetailTransaksi::class);
    }

    public function logStok()
    {
        return $this->hasMany(LogStok::class);
    }
}
