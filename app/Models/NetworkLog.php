<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NetworkLog extends Model
{
    protected $table = 'log_jaringan';
    protected $fillable = [
        'lokasi_id',
        'hari_group',
        'tanggal',
        'hari',
        'status',
        'ping',
        'download',
        'upload',
        'keterangan'
    ];

    protected $casts = [
        'tanggal' => 'date'
    ];

    public function location()
    {
        return $this->belongsTo(Location::class, 'lokasi_id');
    }
}
