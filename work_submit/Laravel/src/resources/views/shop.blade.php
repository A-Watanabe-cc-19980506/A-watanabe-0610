<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>No name</title>
    <link rel="stylesheet" href="{{ asset('css/admin_product.css') }}">
</head>
<body>
    <header class="top_area">
        <div class="header_list">
            <div class="logo_section">
                <p>No name</p>
            </div>
            <div class="null_section"></div>
            <div class="nav_section">
                <ul class="nav_list">
                    <li class="header_li"><a class="li_a" href="{{ route('shop') }}">お知らせ</a></li>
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
        <div class="header_tub">
            <input id="list" type="radio" name="list" checked>
            <label for="list" class="list_label">一覧</label>
            <input id="favorite" type="radio" name="list">
            <label for="favorite" class="list_label">お気に入り</label>
            <input id="category" type="radio" name="list">
            <label for="category" class="list_label">カテゴリ別</label>
        </div>
    </header>
    <main>
        <div id="container">

        </div>
    </main>
    <footer>
    </footer>
</body>
</html>

