<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FlightImport extends Model
{
    protected $fillable = [
        'flight_number',
        'arrival_time',
        'origin',
        'total_awb',
        'total_pcs',
        'total_weight',
        'notes',
        'completed'
    ];

    public function ulds()
    {
        return $this->hasMany(FlightImportUldType::class);
    }
}
