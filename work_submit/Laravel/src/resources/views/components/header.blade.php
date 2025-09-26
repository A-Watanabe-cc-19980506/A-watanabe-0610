<header class="top_area">
    <div class="header_list">
        <div class="start_section">
            <a href="{{ route('index') }}">
                <img src="{{ asset('/img/category/logo.png') }}" alt="ロゴ" class="logo">
            </a>
        </div>
        <div class="center_section"></div>
        <div class="end_section">
            <ul class="header_ul">
                <li class="header_li"><a class="li_a" href="{{ route('list') }}">お知らせ</a></li>
                @if(Auth::check())
                    @if(Auth::user()->role === 1)
                        <li class="header_li"><a class="li_a" href="{{ route('admin.index') }}">管理画面</a></li>
                    @endif
                    <li class="header_li"><a class="li_a" href="{{ route('logout') }}">ログアウト</a></li>
                @else
                    <li class="header_li"><a class="li_a" href="{{ route('login') }}">ログイン</a></li>
                    <li class="header_li"><a class="li_a" href="{{ route('register') }}">会員登録</a></li>
                @endif
            </ul>
        </div>
    </div>

    @yield('header-tabs')
</header> 