@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/attendances/edit.css') }}">
@endsection

@section('content')
<div class="attendance-edit">
  <h2 class="attendance-edit__heading">勤怠詳細</h2>

  @if (session('message'))
    <div class="flash">{{ session('message') }}</div>
  @endif

  @php $isAdmin = request()->is('admin*'); @endphp

    <form class="attendance-edit__form"
        action="{{ $isAdmin
                  ? url('/admin/attendances/'.$attendance->id)
                  : url('/attendance/detail/'.$attendance->id)
                }}"
        method="post">
        @csrf

    <table class="attendance-edit__table">
      <tr>
        <th>名前</th>
        <td colspan="2">{{ $userName }}</td>
      </tr>
      <tr>
        <th>日付</th>
        <td>{{ \Carbon\Carbon::parse($attendance->date)->isoFormat('YYYY年') }}</td>
        <td>{{ \Carbon\Carbon::parse($attendance->date)->isoFormat('M月D日') }}</td>
      </tr>
      <tr>
        <th>出勤・退勤</th>
        <td>
          <input type="time" name="clock_in"
                 value="{{ old('clock_in', optional($attendance->clock_in)->format('H:i')) }}">
        </td>
        <td class="sep">〜
          <input type="time" name="clock_out"
                 value="{{ old('clock_out', optional($attendance->clock_out)->format('H:i')) }}">
        </td>
      </tr>
      <tr>
        <th>休憩</th>
        <td>
          <input type="hidden" name="break[0][id]" value="{{ $breakTimes[0]['id'] }}">
          <input type="time" name="break[0][start]" value="{{ old('break.0.start', $breakTimes[0]['start']) }}">
        </td>
        <td class="sep">〜
          <input type="time" name="break[0][end]" value="{{ old('break.0.end', $breakTimes[0]['end']) }}">
        </td>
      </tr>
      <tr>
        <th>休憩2</th>
        <td>
          <input type="hidden" name="break[1][id]" value="{{ $breakTimes[1]['id'] }}">
          <input type="time" name="break[1][start]" value="{{ old('break.1.start', $breakTimes[1]['start']) }}">
        </td>
        <td class="sep">〜
          <input type="time" name="break[1][end]" value="{{ old('break.1.end', $breakTimes[1]['end']) }}">
        </td>
      </tr>
      <tr>
        <th>備考</th>
        <td colspan="2">
          <textarea name="remarks" rows="3" >{{ old('remarks') }}</textarea>
        </td>
      </tr>
    </table>

    <div class="attendance-edit__actions">
      <button class="btn-primary" type="submit">修正</button>
    </div>
    </form>
</div>
@endsection
