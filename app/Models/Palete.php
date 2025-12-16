<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Palete extends Model
{
    protected $table = 'paletes';

    protected $fillable = [
        'date',
        'time',
        'type',
        'spediter',
        'quantity',
        'note'
    ];
}
