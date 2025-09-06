<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Attendance Management</title>
  <link rel="stylesheet" href="{{ asset('css/sanitize.css') }}">
  <link rel="stylesheet" href="{{ asset('css/common.css') }}">
  @yield('css')
</head>
<body>
  @php
    $isAdmin = request()->is('admin*');
  @endphp

  <header class="header">
    <div class="header__inner">
      <div class="header-utilities">

       <a class="header__logo"
            href="{{ $isAdmin
            ? (auth()->check() ? url('/admin/attendances') : url('/admin/login'))
            : (auth()->check() ? url('/attendance') : url('/login')) }}">
        <img src="{{ asset('images/logo.svg') }}" alt="ロゴ" class="header__logo-image">
       </a>

        <nav>
          @auth
            <ul class="header-nav">
              @if ($isAdmin)
                <li class="header-nav__item">
                  <a class="header-nav__link {{ request()->is('admin/attendances') ? 'is-active' : '' }}"
                     href="{{ url('/admin/attendances') }}">勤怠一覧</a>
                </li>

                <li class="header-nav__item">
                  <a class="header-nav__link {{ request()->is('admin/users*') ? 'is-active' : '' }}"
                     href="{{ url('/admin/users') }}">スタッフ一覧</a>
                </li>

                <li class="header-nav__item">
                  <a class="header-nav__link {{ request()->is('admin/requests*') ? 'is-active' : '' }}"
                     href="{{ url('/admin/requests') }}">申請一覧</a>
                </li>

                <li class="header-nav__item">
                  <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <input type="hidden" name="from" value="admin">
                    <button type="submit" class="header-nav__button">ログアウト</button>
                  </form>
                </li>
              @else
                <li class="header-nav__item">
                  <a class="header-nav__link {{ request()->is('attendance') ? 'is-active' : '' }}"
                     href="{{ url('/attendance') }}">勤怠</a>
                </li>
                <li class="header-nav__item">
                  <a class="header-nav__link {{ request()->is('attendance/list') ? 'is-active' : '' }}"
                     href="{{ url('/attendance/list') }}">勤怠一覧</a>
                </li>
                <li class="header-nav__item">
                  <a class="header-nav__link {{ request()->is('stamp_correction_request/*') ? 'is-active' : '' }}"
                     href="{{ url('/stamp_correction_request/list') }}">申請</a>
                </li>
                <li class="header-nav__item">
                  <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="header-nav__button">ログアウト</button>
                  </form>
                </li>
              @endif
            </ul>
          @endauth
        </nav>

      </div>
    </div>
  </header>

  <main>
    @yield('content')
  </main>
</body>
</html>