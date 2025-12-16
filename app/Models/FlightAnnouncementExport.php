<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FlightAnnouncementExport extends Model
{
    protected $fillable = [
        'flight_number',
        'destination',
        'time',
        'shipment_type',
        'shipment_category',
        'notes',
        'completed',
        'date'
    ];

    protected $casts = [
        'shipment_category' => 'array',
        'completed' => 'boolean',
        'date' => 'date',
    ];

    public function awbs()
    {
        return $this->hasMany(FlightAnnouncementExportAwb::class);
    }
}
