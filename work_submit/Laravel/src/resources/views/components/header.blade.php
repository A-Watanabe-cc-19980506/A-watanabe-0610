<header class="top_area">
        <div class="header_list">
            <div class="header_logo">
                <a href="{{ route('home') }}">
                    <img src="{{ asset('img/logo.png') }}" alt="トップロゴ" class="logo">
                </a>
            </div>
            <div class="center_space"></div>
            <div class="header_menu">
                <ul class="menu_ul">
                    @auth
                        @if(Auth::check() && Auth::user()->role === \App\Models\User::ROLE_ADMIN)                            
                            <li class="menu_li">
                                <a class="li_a" href="{{ route('user.notification.list') }}">お知らせ</a>
                            </li>
                            <li class="menu_li">
                                <a class="li_a" href="{{ route('admin.index') }}">管理画面</a>
                            </li>
                            <li class="menu_li">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="li_a">
                                        ログアウト
                                    </button>
                                </form>
                            </li>
                        @endif

                        @if(Auth::check() && Auth::user()->role === \App\Models\User::ROLE_USER)                            
                            <li class="menu_li">
                                <a class="li_a" href="{{ route('user.notification.list') }}">お知らせ</a>
                            </li>
                            <li class="menu_li">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="li_a">
                                        ログアウト
                                    </button>
                                </form>
                            </li>
                        @endif
                    @endauth

                    @guest
                        <li class="menu_li">
                            <a class="li_a" href="{{ route('user.notification.list') }}">お知らせ</a>
                        </li>
                        <li class="menu_li">
                            <a class="li_a" href="{{ route('login') }}">ログイン</a>
                        </li>
                        <li class="menu_li">
                            <a class="li_a" href="{{ route('register.form') }}">会員登録</a>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </header>
