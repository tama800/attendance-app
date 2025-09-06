@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/attendances/attendance.css') }}">
@endsection

@section('content')
<div class="attendance-wrapper">
    <div class="status-badge">{{ $status }}</div>

    <div class="attendance-date">
        {{ now()->isoFormat('YYYY年M月D日(dd)') }}
    </div>

    <div class="attendance-time">
        {{ now()->format('H:i') }}
    </div>

    <div class="attendance-buttons">
        @if ($status === '勤務外')
            <form method="POST" action="/attendance/clock-in">
                @csrf
                <button type="submit" class="attendance-btn">出勤</button>
            </form>
        @elseif ($status === '出勤中')
            <form method="POST" action="/attendance/break/start">
                @csrf
                <button type="submit" class="attendance-btn">休憩入り</button>
            </form>

            <form method="POST" action="/attendance/clock-out">
                @csrf
                <button type="submit" class="attendance-btn">退勤</button>
            </form>
        @elseif ($status === '休憩中')
            <form method="POST" action="/attendance/break/end">
                @csrf
                <button type="submit" class="attendance-btn">休憩戻り</button>
            </form>
        @elseif ($status === '退勤済')
            <p>お疲れ様でした。</p>
        @endif
    </div>
</div>
@endsection
