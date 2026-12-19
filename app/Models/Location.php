<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    protected $table = 'lokasi';
    protected $fillable = [
        'nama_lokasi',
        'gedung',
        'lantai',
        'ip_address',
        'mac_address',
        'snmp_community',
        'is_monitored'
    ];

    protected $casts = [
        'is_monitored' => 'boolean',
        'lantai' => 'integer'
    ];

    public function networkLogs()
    {
        return $this->hasMany(NetworkLog::class, 'lokasi_id');
    }

    public function pcLabs()
    {
        return $this->hasMany(PcLab::class, 'lokasi_id');
    }

    public function alertNotifications()
    {
        return $this->hasMany(AlertNotification::class, 'lokasi_id');
    }
}
