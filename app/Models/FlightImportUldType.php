<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FlightImportUldType extends Model
{
    protected $fillable = ['flight_import_id', 'type', 'quantity'];

    public function flight()
    {
        return $this->belongsTo(FlightImport::class);
    }
}
