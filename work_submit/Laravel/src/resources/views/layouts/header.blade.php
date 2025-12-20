<header class="top_area">
    <div class="header_list">
        <div class="start-section">
            <a href="{{ url('/') }}">
                <img src="https://work.code-strategy.app/img/laravel_shopping/logo.png"
                     alt="ロゴ画像" class="logo">
            </a>
        </div>
        <div class="center-section"></div>
        <div class="end-section">
            <ul class="header_ul">
                <li class="header_li">
                    <a class="li_a" href="{{ route('notifications.list') }}">お知らせ</a>
                </li>

                @guest
                    <li class="header_li"><a class="li_a" href="{{ route('login') }}">ログイン</a></li>
                    <li class="header_li"><a class="li_a" href="{{ route('register') }}">会員登録</a></li>
                @else
                    @if(Auth::user()->isAdmin())
                        <li class="header_li">
                            <a class="li_a" href="{{ route('admin.index') }}">管理画面</a>
                        </li>
                    @endif
                    <li class="header_li">
                        <form action="{{ route('logout') }}" method="POST" class="logout_form">
                            @csrf
                            <button type="submit" class="li_a logout_button">ログアウト</button>
                        </form>
                    </li>
                @endguest
            </ul>
        </div>
    </div>
     @if(Request::is('/'))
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