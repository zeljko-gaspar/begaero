<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Salary extends Model
{
    protected $table = 'salaries';
    public $incrementing = false; // jer PK nije auto-increment
    protected $keyType = 'string';

    protected $casts = [
        'date' => 'date:Y-m-d',
        'amount' => 'float',
    ];

    protected $fillable = [
        'id',
        'year',
        'month',
        'amount',
        'date',
        'note'
    ];
}
