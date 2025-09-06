<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Attendance;
use Carbon\Carbon;

class AdminAttendanceController extends Controller
{
    public function index(Request $request)
    {
        $date = $request->query('date');
        $day  = $date ? Carbon::parse($date)->startOfDay() : now()->startOfDay();

        $prev = $day->copy()->subDay()->toDateString();
        $next = $day->copy()->addDay()->toDateString();

        $attendancesByUser = Attendance::with('breakTimes', 'user')
            ->whereDate('date', $day->toDateString())
            ->get()
            ->keyBy('user_id');

        $users = User::orderBy('id')->get();

        return view('admin.attendances.index', [
            'day'               => $day,
            'prev'              => $prev,
            'next'              => $next,
            'users'             => $users,
            'attendancesByUser' => $attendancesByUser,
        ]);
    }
}
