<header class="top_area">
    <div class="header_list">
        <div class="start-section">
            <a href="{{ route('home') }}">
                <img src="{{ asset('img/category/logo.png') }}" alt="ロゴ画像" class="logo">
            </a>
        </div>
        <div class="center-section"></div>
        <div class="end-section">
            <ul class="header_ul">
                @auth
                    @if (Auth::user()->role == 1)
                        <!-- 管理者 -->
                        <li class="header_li">
                            <a class="li_a" href="{{ route('admin.notifications.index') }}">お知らせ</a>
                        </li>
                        <li class="header_li">
                            <a class="li_a" href="{{ route('admin.index') }}">管理画面</a>
                        </li>
                    @else
                        <!-- 一般 -->
                        <li class="header_li">
                            <a class="li_a" href="{{ route('notifications.index') }}">お知らせ</a>
                        </li>
                    @endif
                    <!-- ログアウト-->
                    <li class="header_li">
                        <form method="post" action="{{ route('logout') }}" style="display:inline;">
                            @csrf
                            <button type="submit" class="li_a"
                                style="background:none; border:none; cursor:pointer;">ログアウト</button>
                        </form>
                    </li>
                @endauth
                @guest
                    <li class="header_li">
                        <a class="li_a" href="{{ route('admin.notifications.index') }}">お知らせ</a>
                    </li>
                    <li class="header_li">
                        <a class="li_a" href="{{ route('login') }}">ログイン</a>
                    </li>
                    <li class="header_li">
                        <a class="li_a" href="{{ route('register') }}">会員登録</a>
                    </li>
                @endguest
            </ul>
        </div>
    </div>
    @if (Route::currentRouteName() === 'home')
        <div class="products_tub_list">
            <input id="list" type="radio" name="tab_item" checked>
            <label class="tab_label" for="list">一覧</label>
            <input id="favorite" type="radio" name="tab_item">
            <label class="tab_label" for="favorite">お気に入り</label>
            <input id="category" type="radio" name="tab_item">
            <label class="tab_label" for="category">カテゴリ別</label>
        </div>
    @endif
</header>
