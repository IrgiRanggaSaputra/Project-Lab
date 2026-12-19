<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AlertNotification extends Model
{
    protected $table = 'alert_notifications';

    protected $fillable = [
        'lokasi_id',
        'level',
        'pesan',
        'is_resolved'
    ];

    protected $casts = [
        'is_resolved' => 'boolean'
    ];

    public function location()
    {
        return $this->belongsTo(Location::class, 'lokasi_id');
    }
}
