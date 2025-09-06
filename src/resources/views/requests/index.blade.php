@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/requests/index.css') }}">
@endsection

@section('content')
<div class="req-index">
  <h2 class="req-index__heading">申請一覧</h2>

  <div class="req-index__tabs">
    <a href="{{ url('/stamp_correction_request/list?tab=pending') }}"
       class="req-index__tab {{ $tab==='pending' ? 'is-active' : '' }}">承認待ち</a>
    <a href="{{ url('/stamp_correction_request/list?tab=approved') }}"
       class="req-index__tab {{ $tab==='approved' ? 'is-active' : '' }}">承認済み</a>
  </div>

  <table class="req-index__table">
    <thead>
      <tr>
        <th>状態</th>
        <th>名前</th>
        <th>対象日時</th>
        <th>申請理由</th>
        <th>申請日時</th>
        <th>詳細</th>
      </tr>
    </thead>
    <tbody>
      @forelse($requests as $r)
        @php
          $statusLabel = ['pending'=>'承認待ち','approved'=>'承認済み','rejected'=>'却下'][$r->status] ?? $r->status;
        @endphp
        <tr>
          <td>{{ $statusLabel }}</td>
          <td>{{ optional($r->user)->name ?? '—' }}</td>
          <td>
            @if(optional($r->attendance)->date)
              {{ \Carbon\Carbon::parse($r->attendance->date)->format('Y/m/d') }}
            @endif
          </td>
          <td>{{ $r->remarks ?? '' }}</td>
          <td>{{ optional($r->created_at)->format('Y/m/d') }}</td>
          <td>
            @if($r->attendance_id)
              <a href="{{ url('/stamp_correction_request/'.$r->id) }}">詳細</a>
            @endif
          </td>
        </tr>
      @empty
        <tr><td class="empty" colspan="6">申請はありません。</td></tr>
      @endforelse
    </tbody>
  </table>

  <div class="req-index__pager">
    {{ $requests->links() }}
  </div>
</div>
@endsection