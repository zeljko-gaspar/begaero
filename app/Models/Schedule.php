<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    protected $fillable = ['year', 'month', 'title'];

    public function days()
    {
        return $this->hasMany(ScheduleDay::class);
    }
}
