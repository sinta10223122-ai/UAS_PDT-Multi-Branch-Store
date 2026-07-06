<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LogSync extends Model
{
    protected $table = 'log_sync';

    protected $fillable = [
        'cabang_id',
        'jenis_sync',
        'status',
        'sync_at',
        'keterangan'
    ];

    public function cabang()
    {
        return $this->belongsTo(Cabang::class);
    }
}
