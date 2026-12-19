<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PcLab extends Model
{
    protected $table = 'pc_lab';

    protected $fillable = [
        'lokasi_id',
        'kode_pc',
        'ip_address',
        'mac_address',
        'status_hardware',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean'
    ];

    public function location()
    {
        return $this->belongsTo(Location::class, 'lokasi_id');
    }
}
