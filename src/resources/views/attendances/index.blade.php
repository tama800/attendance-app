@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/attendances/index.css') }}">
@endsection

@section('content')
<div class="attendance-list__content">

  @if(!empty($isAdmin) && !empty($targetUser) && $targetUser->id !== auth()->id())
    <h2 class="attendance-list__heading">{{ $targetUser->name }}さんの勤怠</h2>
  @else
    <h2 class="attendance-list__heading">勤怠一覧</h2>
  @endif

  @php
    $base = (!empty($isAdmin) && !empty($targetUser))
              ? url('/admin/users/'.$targetUser->id.'/attendances')
              : url('/attendance/list');
  @endphp
  <div class="attendance-list__nav">
    <a href="{{ $base.'?month='.$prevMonth }}" class="attendance-list__nav-btn is-prev">
        前月
    </a>
    <span class="attendance-list__nav-month">{{ $currentMonth->format('Y/m') }}</span>
    <a href="{{ $base.'?month='.$nextMonth }}" class="attendance-list__nav-btn is-next">
        翌月
    </a>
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
      @foreach ($datesInMonth as $d)
        @php
          $date = \Carbon\Carbon::parse($d);
          $key  = $date->toDateString();
          $rec  = $attendances->get($key);
        @endphp

        <tr>
          <td>{{ $date->isoFormat('MM/DD(dd)') }}</td>

          <td>{{ optional(optional($rec)->clock_in)->format('H:i') }}</td>
          <td>{{ optional(optional($rec)->clock_out)->format('H:i') }}</td>

          <td>{{ $rec ? $rec->rest_duration : '' }}</td>
          <td>{{ $rec ? $rec->total_duration : '' }}</td>

          <td>
            @if($rec)
              @if(!empty($isAdmin))
                <a href="{{ url('/admin/attendances/'.$rec->id) }}">詳細</a>
              @else
                <a href="{{ url('/attendance/detail/'.$rec->id) }}">詳細</a>
              @endif
            @endif
          </td>
        </tr>
      @endforeach
    </tbody>
  </table>
</div>
@endsection
