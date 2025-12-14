<header class="top_area {{ $isTopPage ?? false ? '' : 'product-header' }}">
    <div class="header_list {{ $isTopPage ?? false ? '' : 'product-header-list' }}">

        <div class="start-section">
            <a href="{{ route('top') }}">
                <img src="{{ asset('img/logo.jpg') }}" alt="ロゴ画像" class="logo">
            </a>
        </div>

        <div class="center-section"></div>

        <div class="end-section">
            <form method="POST" action="{{ route('logout') }}" id="logout-form" class="hidden-form">
                @csrf
            </form>

            <ul class="header_ul">
                <li class="header_li">
                    <a class="li_a" href="{{ $isTopPage ?? false ? route('notifications.index') : '#' }}">お知らせ</a>
                </li>

                @if (Auth::check())
                    @if (Auth::user()->role == 1)
                        <li class="header_li">
                            <a class="li_a" href="{{ route('admin.index') }}">管理画面</a>
                        </li>
                    @endif

                    <li class="header_li">
                        <a class="li_a" href="#"
                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            ログアウト
                        </a>
                    </li>
                @else
                    <li class="header_li">
                        <a class="li_a" href="{{ route('login.show') }}">ログイン</a>
                    </li>
                    <li class="header_li">
                        <a class="li_a" href="{{ route('register.show') }}">会員登録</a>
                    </li>
                @endif
            </ul>
        </div>
    </div>

    @if($isTopPage ?? false)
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
