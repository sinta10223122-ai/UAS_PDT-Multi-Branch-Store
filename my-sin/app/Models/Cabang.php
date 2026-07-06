<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cabang extends Model
{
    protected $table = 'cabang';

    protected $fillable = [
        'kode_cabang',
        'nama_cabang',
        'alamat',
        'telepon',
        'email',
        'status'
    ];

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function stokCabang()
    {
        return $this->hasMany(StokCabang::class);
    }

    public function logSync()
    {
        return $this->hasMany(LogSync::class);
    }
}
