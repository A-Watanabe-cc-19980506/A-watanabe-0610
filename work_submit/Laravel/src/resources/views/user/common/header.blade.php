<header class="top_area">
  <div class="header_list">
    <div class="start-section">
      <a href="{{ route('home') }}">
        <img src="{{ asset('img/logo.png') }}" alt="ロゴ画像" class="logo">
      </a>
    </div>
    <div class="center-section">
    </div>
    <div class="end-section">
      <ul class="header_ul">
        <li class="header_li">
          <a class="li_a" href="{{ route('notification.index') }}">お知らせ</a>
        </li>
        @auth
        @if(auth()->user()->role === 1)
        <li class="header_li">
          <a class="li_a" href="{{ route('admin.index') }}">管理画面</a>
        </li>
        @endif
        <li class="header_li">
          <a class="li_a" href="{{ route('logout') }}">ログアウト</a>
        </li>
        @else
        <li class="header_li">
          <a class="li_a" href="{{ route('login')}}">ログイン</a>
        </li>
        <li class="header_li">
          <a class="li_a" href="{{ route('register')}}">会員登録</a>
        </li>
        @endauth
      </ul>
    </div>
  </div>
  @yield('tab')
</header>