<ul class="header_ul">
    <li class="header_li">
        <a class="li_a" href="{{ route('user.notice.index') }}">お知らせ</a>
    </li>

    @guest
        <li class="header_li">
            <a class="li_a" href="{{ route('login') }}">ログイン</a>
        </li>
        <li class="header_li">
            <a class="li_a" href="{{ route('register.index') }}">会員登録</a>
        </li>
    @endguest

    @auth
        @if(Auth::user()->role === 1)
            <li class="header_li">
                <a class="li_a" href="{{ route('admin.index') }}">管理画面</a>
            </li>
        @endif

        <li class="header_li">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="li_a" style="background:none;border:none;padding:0;">
                    ログアウト
                </button>
            </form>
        </li>
    @endauth
</ul>
