@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/admin/users/index.css') }}">
@endsection

@section('content')
<div class="admin-users">
  <h2 class="admin-users__heading">スタッフ一覧</h2>

  <table class="admin-users__table">
    <thead>
      <tr>
        <th>名前</th>
        <th>メールアドレス</th>
        <th>月次勤怠</th>
      </tr>
    </thead>
    <tbody>
      @forelse($users as $u)
        <tr>
          <td>{{ $u->name }}</td>
          <td>{{ $u->email }}</td>
          <td>
            <a href="{{ route('admin.users.attendances', ['user' => $u->id,
            'month' => now()->format('Y-m')]) }}">詳細</a>
          </td>
        </tr>
      @empty
        <tr><td colspan="3" class="empty">スタッフがいません。</td></tr>
      @endforelse
    </tbody>
  </table>
</div>
@endsection