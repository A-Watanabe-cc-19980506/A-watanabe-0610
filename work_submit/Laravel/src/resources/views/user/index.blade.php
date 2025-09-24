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
                <a href="{{ route('user.index') }}"><img
                        src="https://work.code-strategy.app/img/laravel_shopping/logo.png" alt="ロゴ画像"
                        class="logo"></a>
            </div>
            <div class="center-section">
            </div>
            <div class="end-section">
                <ul class="header_ul">
                    <li class="header_li">
                        <a class="li_a" href="">お知らせ</a>
                    </li>
                    @auth
                        {{-- ログインしているユーザー向けのメニュー --}}
                        @can('admin', $user)
                            {{-- 管理ユーザーにのみ表示するメニュー --}}
                            <li class="header_li">
                                <a class="li_a" href="{{ route('admin.index') }}">管理画面</a>
                            </li>
                        @endcan
                        <li class="header_li">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit">ログアウト</button>
                            </form>
                        </li>
                    @endauth

                    @guest
                        {{-- ログインしていないユーザー向けのメニュー --}}
                        <li class="header_li">
                            <a class="li_a" href="{{ route('login.form') }}">ログイン</a>
                        </li>
                        <li class="header_li">
                            <a class="li_a" href="{{ route('register.form') }}">会員登録</a>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
        <div class="products_tub_list">
            <input id="list" type="radio" name="tab_item" checked="">
            <label class="tab_label" for="list">一覧</label>
            <input id="favorite" type="radio" name="tab_item">
            <label class="tab_label" for="favorite">お気に入り</label>
            <input id="category" type="radio" name="tab_item">
            <label class="tab_label" for="category">カテゴリ別</label>
        </div>
    </header>
    <script type="text/javascript" src="https://work.code-strategy.app/JS/laravel/top.js"></script>
</body>

</html>
