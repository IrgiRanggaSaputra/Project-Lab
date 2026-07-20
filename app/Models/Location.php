<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    protected $table = 'lokasi';
    protected $fillable = ['nama_lokasi'];

    public function networkLogs()
    {
        return $this->hasMany(NetworkLog::class, 'lokasi_id');
    }
}
