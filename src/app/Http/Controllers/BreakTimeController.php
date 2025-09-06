<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BreakTime;
use App\Models\Attendance;

class BreakTimeController extends Controller
{
    public function start()
    {
        $user = auth()->user();
        $today = now()->toDateString();

        $attendance = Attendance::firstOrCreate(
            ['user_id' => $user->id, 'date' => $today],
            ['clock_in' => now()]
        );

        $open = $attendance->breakTimes()->whereNull('break_end')->exists();
        if (!$open) {
            $attendance->breakTimes()->create(['break_start' => now()]);
        }

        return redirect('/attendance');
    }

    public function end()
    {
        $user = auth()->user();
        $today = now()->toDateString();

        $attendance = Attendance::where('user_id', $user->id)
            ->whereDate('date', $today)
            ->first();

        if ($attendance) {

            $open = $attendance->breakTimes()
                ->whereNull('break_end')
                ->orderByDesc('break_start')
                ->first();

            if ($open) {
                $open->update(['break_end' => now()]);
            }
        }

        return redirect('/attendance');
    }
}