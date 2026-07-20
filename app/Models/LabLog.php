<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LabLog extends Model
{
    protected $table = 'log_pengecekan_lab';
    protected $fillable = [
        'tanggal',
        'lab_name',
        'pc_data',
        'keterangan',
        'user_id'
    ];

    protected $casts = [
        'pc_data' => 'array',
        'tanggal' => 'date'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
