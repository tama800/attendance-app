<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'date',
        'clock_in',
        'clock_out',
    ];

    protected $casts = [
        'date'      => 'date',
        'clock_in'  => 'datetime',
        'clock_out' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function attendanceRequest()
    {
        return $this->hasOne(AttendanceRequest::class);
    }

    public function breakTimes()
    {
        return $this->hasMany(BreakTime::class);
    }


    private function floorToMinute($t)
    {
        return $t ? $t->copy()->second(0) : null;
    }

    private function restMinutesFloor(): int
    {
        return $this->breakTimes->reduce(function ($sum, $bt) {
            if ($bt->break_start && $bt->break_end) {
                $bs = $this->floorToMinute($bt->break_start);
                $be = $this->floorToMinute($bt->break_end);
                return $sum + $bs->diffInMinutes($be);
            }
            return $sum;
        }, 0);
    }

    public function getRestMinutesAttribute()
    {
        return $this->restMinutesFloor();
    }

    public function getWorkMinutesAttribute()
    {
        if (!$this->clock_in || !$this->clock_out) {
            return null;
        }

        $cin  = $this->floorToMinute($this->clock_in);
        $cout = $this->floorToMinute($this->clock_out);

        $totalMin = $cin->diffInMinutes($cout);
        $restMin  = min($this->restMinutesFloor(), $totalMin);

        return max(0, $totalMin - $restMin);
    }


    public function getRestDurationAttribute()
    {
        $m = $this->rest_minutes;
        $h = intdiv($m, 60);
        $i = $m % 60;
        return sprintf('%d:%02d', $h, $i);
    }

    public function getTotalDurationAttribute()
    {
        $m = $this->work_minutes;
        if ($m === null) return null;
        $h = intdiv($m, 60);
        $i = $m % 60;
        return sprintf('%d:%02d', $h, $i);
    }
}