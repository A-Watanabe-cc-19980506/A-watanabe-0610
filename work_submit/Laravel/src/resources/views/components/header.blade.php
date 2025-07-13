<header id="top_area_product">
    <div id="header_list_product">
        <div class="logo_section">
            <p>No name</p>
        </div>
        <div class="null_section"></div>
        <div class="nav_section">
            <ul class="nav_list">
                <li class="header_li"><a class="li_a" href="{{ route('notification.list') }}">お知らせ</a></li>
                @auth
                    @if (Auth::user()->role === \App\Models\User::ROLE_ADMIN)
                        <li class="header_li"><a class="li_a" href="{{ route('admin.index') }}">管理画面</a></li>
                        <li class="header_li"><a class="li_a" href="{{ route('logout.shop') }}">ログアウト</a></li>
                    @else                                
                        <li class="header_li"><a class="li_a" href="{{ route('logout.shop') }}">ログアウト</a></li>
                    @endif
                @else
                    <li class="header_li"><a class="li_a" href="{{ route('login') }}">ログイン</a></li>
                    <li class="header_li"><a class="li_a" href="{{ route('register.form') }}">会員登録</a></li>
                @endauth
            </ul>
        </div>
    </div>
</header>
