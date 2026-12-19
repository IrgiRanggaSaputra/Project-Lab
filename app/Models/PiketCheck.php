<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PiketCheck extends Model
{
    protected $table = 'piket_checks';

    protected $fillable = [
        'tanggal',
        'hari',
        'lab_name',
        'jenis_piket',
        'checklist_data',
        'status',
        'keterangan',
        'user_id',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'checklist_data' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
