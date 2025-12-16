<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ScheduleDay extends Model
{
    protected $fillable = ['schedule_id', 'day', 'shift', 'note'];

    public function schedule()
    {
        return $this->belongsTo(Schedule::class);
    }
}
