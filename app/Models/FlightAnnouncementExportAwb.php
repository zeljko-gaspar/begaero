<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FlightAnnouncementExportAwb extends Model
{
    protected $fillable = [
        'flight_announcement_export_id',
        'awb_prefix',
        'awb_suffix',
        'quantity',
        'weight',
    ];

    public function flightAnnouncement()
    {
        return $this->belongsTo(FlightAnnouncementExport::class, 'flight_announcement_export_id');
    }
}
