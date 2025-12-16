<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaleteArchive extends Model
{
    protected $table = 'paletes_archive';

    protected $fillable = [
        'date',
        'time',
        'type',
        'spediter',
        'quantity',
        'note'
    ];
}
