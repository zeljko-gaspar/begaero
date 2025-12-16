<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Schedule;
use App\Models\ScheduleDay;

class ScheduleController extends Controller
{
    public function load(Request $request)
    {
        $year = $request->year ?? date('Y');
        $month = $request->month ?? date('m');

        $schedule = Schedule::firstOrCreate(
            ['year' => $year, 'month' => $month],
            ['title' => "$month/$year"]
        );

        $days = $schedule->days->keyBy('day');

        $totalHours = 0;
        foreach ($days as $d) {
            $totalHours += $this->hours($d->shift);
        }

        $html = view('components.schedule', compact('schedule', 'days', 'totalHours'))->render();

        return response()->json(['success' => true, 'html' => $html]);
    }

    public function update(Request $request)
    {
        $schedule = Schedule::firstOrCreate(
            ['year' => $request->year, 'month' => $request->month],
            ['title' => "{$request->month}/{$request->year}"]
        );

        $day = ScheduleDay::updateOrCreate(
            ['schedule_id' => $schedule->id, 'day' => $request->day],
            ['shift' => $request->value, 'note' => $request->note]
        );

        return response()->json([
            'success' => true,
            'day' => $day->day,
            'value' => $day->shift,
            'note' => $day->note
        ]);
    }

    private function hours($shift)
    {
        if (preg_match('/(\d{2})-(\d{2})/', $shift, $m)) {
            $s = (int) $m[1];
            $e = (int) $m[2];
            if ($e < $s)
                $e += 24;
            return $e - $s;
        }
        return 0;
    }
}
