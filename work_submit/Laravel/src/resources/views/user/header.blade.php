<ul class="header_ul">
  <li class="header_li">
    <a class="li_a" href="#">お知らせ</a>
  </li>

  @guest
    {{-- 未ログイン --}}
    <li class="header_li">
      <a class="li_a" href="{{ route('login') }}">ログイン</a>
    </li>
    <li class="header_li">
      <a class="li_a" href="{{ route('register.index') }}">会員登録</a>
    </li>
  @endguest

  @auth
    @if (Auth::user()->role === 1)
      {{-- 管理ユーザー --}}
      <li class="header_li">
        <a class="li_a" href="{{ route('admin.index') }}">管理画面</a>
      </li>
    @endif

   <li class="header_li">
        <form id="logout-form" method="POST" action="{{ route('logout') }}">
            @csrf
        </form>
        <a href="#" class="li_a" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            ログアウト
        </a>
    </li>
  @endauth
</ul>
