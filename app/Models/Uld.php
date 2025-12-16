<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Uld extends Model
{
    public $incrementing = false; // jer je primarni ključ string
    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'company',
        'uldType',
        'uldCode',
        'status'
    ];
}

