<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SensorData extends Model
{
    use HasFactory;

    protected $primaryKey = 'id';

    protected $fillable = [
        'entry_name',
        'temp',
        'humidity',
        'co2',
        'spoiled_in_days',
    ];
    
}
