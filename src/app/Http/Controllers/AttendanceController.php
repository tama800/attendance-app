<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Attendance;
use App\Models\AttendanceRequest;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use App\Models\User;

class AttendanceController extends Controller
{
    public function dashboard()
    {
        $user = auth()->user();
        $today = now()->toDateString();

        $attendance = Attendance::where('user_id', $user->id)
            ->whereDate('date', $today)
            ->first();

        $status = '勤務外';

        if ($attendance) {
            if ($attendance->clock_in && !$attendance->clock_out) {
                $onBreak = $attendance->breakTimes()
                    ->whereNull('break_end')
                    ->exists();

                $status = $onBreak ? '休憩中' : '出勤中';
            } elseif ($attendance->clock_out) {
                $status = '退勤済';
            }
        }

        return view('attendances.attendance', compact('status', 'attendance'));
    }

    public function clockIn()
    {
        $user = auth()->user();
        $today = now()->toDateString();

        $already = Attendance::where('user_id', $user->id)
            ->whereDate('date', $today)
            ->exists();

        if (!$already) {
            Attendance::create([
                'user_id' => $user->id,
                'date' => $today,
                'clock_in' => now(),
            ]);
        }

        return redirect('/attendance');
    }

    public function clockOut(Request $request)
    {
        $user = auth()->user();
        $today = now()->toDateString();

        $attendance = Attendance::where('user_id', $user->id)
            ->whereDate('date', $today)
            ->first();

        if ($attendance && !$attendance->clock_out) {
            $attendance->update([
                'clock_out' => now(),
            ]);
        }

        return redirect('/attendance');
    }

    public function index(Request $request, $userId = null)
    {
        $isAdmin = $request->is('admin/*');

        $routeUserId  = $request->route('user');
        $targetUserId = ($isAdmin && $routeUserId) ? (int)$routeUserId : auth()->id();
        $targetUser   = User::findOrFail($targetUserId);

        $monthParam   = $request->query('month');
        $currentMonth = $monthParam
            ? Carbon::createFromFormat('Y-m', $monthParam)->startOfMonth()
            : now()->startOfMonth();

        $prevMonth = $currentMonth->copy()->subMonth()->format('Y-m');
        $nextMonth = $currentMonth->copy()->addMonth()->format('Y-m');

        $start = $currentMonth->copy()->startOfMonth()->toDateString();
        $end   = $currentMonth->copy()->endOfMonth()->toDateString();

        $datesInMonth = collect(CarbonPeriod::create($start, $end));

        $attendances = Attendance::with('breakTimes')
            ->where('user_id', $targetUserId)
            ->whereBetween('date', [$start, $end])
            ->orderBy('date')
            ->get()
            ->keyBy(function ($att) {
                return $att->date instanceof Carbon
                    ? $att->date->toDateString()
                    : (string) $att->date;
            });

        return view('attendances.index', [
            'currentMonth' => $currentMonth,
            'prevMonth'    => $prevMonth,
            'nextMonth'    => $nextMonth,
            'datesInMonth' => $datesInMonth,
            'attendances'  => $attendances,
            'isAdmin'      => $isAdmin,
            'targetUser'   => $targetUser,
        ]);
    }

    public function edit(Request $request, $id)
    {
        $attendance = Attendance::find($id);
        $isAdmin = $request->is('admin/*');

        if (!$attendance || (!$isAdmin && $attendance->user_id !== auth()->id())) {
            return redirect('/attendance/list')->with('message', '対象の勤怠が見つかりませんでした。');
        }

        $breaks = $attendance->breakTimes()->orderBy('break_start')->take(2)->get();

        $fmt = function ($v) { return $v ? Carbon::parse($v)->format('H:i') : ''; };
        $bt = [];
        for ($i = 0; $i < 2; $i++) {
            $b = $breaks[$i] ?? null;
            $bt[$i] = [
                'id'    => $b->id ?? null,
                'start' => $b ? $fmt($b->break_start) : '',
                'end'   => $b ? $fmt($b->break_end)   : '',
            ];
        }

        return view('attendances.edit', [
            'attendance' => $attendance,
            'breakTimes' => $bt,
            'userName'   => auth()->user()->name,
        ]);
    }

    public function update(Request $request, $id)
    {
        $attendance = Attendance::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $base = Carbon::parse($attendance->date);
        $ci = $request->input('clock_in');
        $co = $request->input('clock_out');

        $requestedClockIn  = $ci ? $base->copy()->setTimeFromTimeString($ci) : null;
        $requestedClockOut = $co ? $base->copy()->setTimeFromTimeString($co) : null;

        $breaksInput = (array) $request->input('break', []);
        $requestedBreaks = [];
        foreach ([0, 1] as $i) {
            $s = $breaksInput[$i]['start'] ?? null;
            $e = $breaksInput[$i]['end']   ?? null;
            if ($s || $e) {
                $requestedBreaks[] = ['start' => $s, 'end' => $e];
            }
        }

        $remarks = $request->input('remarks');

        $req = AttendanceRequest::updateOrCreate(
            ['attendance_id' => $attendance->id, 'user_id' => auth()->id(), 'status' => 'pending'],
            [
                'requested_clock_in'  => $requestedClockIn,
                'requested_clock_out' => $requestedClockOut,
                'requested_breaks'    => $requestedBreaks,
                'remarks'             => $remarks,
            ]
        );

        $isAdmin = $request->is('admin/*');
        if ($isAdmin) {
            return redirect('/admin/requests/' . $req->id)
                ->with('message', '申請を送信しました');
        }

            return redirect('/stamp_correction_request/' . $req->id)
                ->with('message', '申請を送信しました');
    }
}