<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LabDevice extends Model
{
    protected $table = 'lab_devices';
    
    protected $fillable = [
        'lab_name',
        'device_name',
    ];
}
