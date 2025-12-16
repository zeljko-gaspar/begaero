<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExportAsDocProcedure extends Model
{
    protected $fillable = [
        'destination',
        'doc_prepare',
        'binder',
        'kos',
        'customs',
        'envelope',
        'above_envelope',
        'coordinator',
        'pir',
        'uld',
        'flights',
        'notes'
    ];
}
