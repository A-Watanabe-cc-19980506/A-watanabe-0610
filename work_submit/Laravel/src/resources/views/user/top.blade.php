<html>
    <head>
        <title>No Name</title>
        <link rel="stylesheet" href="{{ asset('css/top.css') }}">
        <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
    </head>
    <body>
        <header class="top_area">
            <div class="header_list">
                <div class="start-section">
                    <a href="{{ route('top') }}">
                        <img src="{{ asset('img/logo.jpg') }}" alt="ロゴ画像" class="logo">
                    </a>
                </div>
                <div class="center-section">
                </div>

                <div class="end-section">
                    <ul class="header_ul">
                        {{-- 共通：お知らせ --}}
                        <li class="header_li">
                            <a class="li_a" href="#">お知らせ</a>
                        </li>

                        @if (Auth::check())
                            {{-- ▼ 管理者だけ管理画面を表示 --}}
                            @if (Auth::user()->role == 1)
                                <li class="header_li">
                                    <a class="li_a" href="{{ route('admin.index') }}">管理画面</a>
                                </li>
                            @endif

                            {{-- ▼ ログアウト --}}
                            <form method="POST" action="{{ route('logout') }}" id="logout-form" style="display: none;">
                                @csrf
                            </form>

                            <li class="header_li">
                                <a class="li_a" href="#"
                                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    ログアウト
                                </a>
                            </li>

                        @else
                            {{-- ▼ 未ログイン時 --}}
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

            <div class="products_tub_list">
                <input id="list" type="radio" name="tab_item" checked>
                <label class="tab_label" for="list">一覧</label>
                <input id="favorite" type="radio" name="tab_item">
                <label class="tab_label" for="favorite">お気に入り</label>
                <input id="category" type="radio" name="tab_item">
                <label class="tab_label" for="category">カテゴリ別</label>
            </div>
        </header>
    </body>
</html>
