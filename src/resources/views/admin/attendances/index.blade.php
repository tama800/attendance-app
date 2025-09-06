@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/admin/attendances/index.css') }}">
@endsection

@section('content')
<div class="admin-att-index">
  <h2 class="admin-att-index__heading">{{ $day->isoFormat('YYYY年M月D日') }}の勤怠</h2>

  <div class="admin-att-index__nav">
    <a class="admin-att-index__btn" href="{{ url('/admin/attendances?date='.$prev) }}">
        ← 前日
    </a>
    <div class="admin-att-index__date">{{ $day->format('Y/m/d') }}</div>
    <a class="admin-att-index__btn" href="{{ url('/admin/attendances?date='.$next) }}">
        翌日 →
    </a>
  </div>

  <table class="admin-att-index__table">
    <thead>
      <tr>
        <th>名前</th>
        <th>出勤</th>
        <th>退勤</th>
        <th>休憩</th>
        <th>合計</th>
        <th>詳細</th>
      </tr>
    </thead>
    <tbody>
      @foreach($users as $u)
        @php
          $rec = $attendancesByUser->get($u->id);
        @endphp
        <tr>
          <td>{{ $u->name }}</td>

          <td>{{ optional(optional($rec)->clock_in)->format('H:i') }}</td>
          <td>{{ optional(optional($rec)->clock_out)->format('H:i') }}</td>

          <td>{{ $rec ? $rec->rest_duration : '' }}</td>
          <td>{{ $rec ? $rec->total_duration : '' }}</td>

          <td>
            @if($rec)
              <a href="{{ url('/admin/attendances/'.$rec->id) }}">詳細</a>
            @endif
          </td>
        </tr>
      @endforeach
    </tbody>
  </table>
</div>
@endsection