@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/attendances/index.css') }}">
@endsection

@section('content')
<div class="attendance-list__content">
  <h2 class="attendance-list__heading">勤怠一覧</h2>

  <div class="attendance-list__nav">
    <a href="?month={{ $prevMonth }}" class="attendance-list__nav-btn is-prev">前月</a>
    <span class="attendance-list__nav-month">{{ $currentMonth->format('Y/m') }}</span>
    <a href="?month={{ $nextMonth }}" class="attendance-list__nav-btn is-next">翌月</a>
  </div>

  <table class="attendance-list__table">
    <thead>
      <tr>
        <th>日付</th>
        <th>出勤</th>
        <th>退勤</th>
        <th>休憩</th>
        <th>合計</th>
        <th>詳細</th>
      </tr>
    </thead>
    <tbody>
      @foreach ($datesInMonth as $date)
        @php
          $record = $attendances->firstWhere('date', $date->toDateString());
        @endphp
        <tr>
          <td>{{ $date->isoFormat('MM/DD(dd)') }}</td>
          <td>{{ optional($record)->clock_in ? \Carbon\Carbon::parse($record->clock_in)->format('H:i') : '' }}</td>
          <td>{{ optional($record)->clock_out ? \Carbon\Carbon::parse($record->clock_out)->format('H:i') : '' }}</td>
          <td>{{ optional($record)->rest_duration ?? '' }}</td>
          <td>{{ optional($record)->total_duration ?? '' }}</td>
          <td>
            @if($record)
              <a href="{{ url('/attendance/detail/'.$record->id) }}">詳細</a>
            @endif
          </td>
        </tr>
      @endforeach
    </tbody>
  </table>
</div>
@endsection