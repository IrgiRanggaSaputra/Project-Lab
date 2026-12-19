<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NetworkLog extends Model
{
    protected $table = 'log_jaringan';
    protected $fillable = [
        'lokasi_id',
        'ping_ms',
        'download_speed',
        'upload_speed',
        'jitter',
        'packet_loss',
        'status',
        'source',
        'keterangan',

        // Legacy columns
        'hari_group',
        'tanggal',
        'hari',
        'ping',
        'download',
        'upload'
    ];

    protected $casts = [
        'ping_ms' => 'integer',
        'download_speed' => 'float',
        'upload_speed' => 'float',
        'jitter' => 'float',
        'packet_loss' => 'float',
        'tanggal' => 'date'
    ];

    public function location()
    {
        return $this->belongsTo(Location::class, 'lokasi_id');
    }
}
