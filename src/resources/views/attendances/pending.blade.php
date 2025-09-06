@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/attendances/pending.css') }}">
@endsection

@section('content')
<div class="attendance-edit">
  <h2 class="attendance-edit__heading">勤怠詳細</h2>

  @php
    $breaks = is_array($requestModel->requested_breaks)
      ? $requestModel->requested_breaks
      : (json_decode($requestModel->requested_breaks, true) ?? []);
    $b0 = $breaks[0] ?? null;
    $b1 = $breaks[1] ?? null;
  @endphp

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
      <td>{{ optional($requestModel->requested_clock_in)->format('H:i') }}</td>
      <td class="sep">〜 {{ optional($requestModel->requested_clock_out)->format('H:i') }}</td>
    </tr>
    <tr>
      <th>休憩</th>
      <td>{{ $b0['start'] ?? '' }}</td>
      <td class="sep">〜 {{ $b0['end'] ?? '' }}</td>
    </tr>
    @if($b1)
    <tr>
      <th>休憩2</th>
      <td>{{ $b1['start'] ?? '' }}</td>
      <td class="sep">〜 {{ $b1['end'] ?? '' }}</td>
    </tr>
    @endif
    @if(!empty($requestModel->remarks))
    <tr>
      <th>備考</th>
      <td colspan="2">{{ $requestModel->remarks }}</td>
    </tr>
    @endif
  </table>

  <p class="notice-pending">※承認待ちのため修正はできません。</p>
</div>
@endsection
