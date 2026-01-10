<!DOCTYPE html>
<html lang="ja">
<head>
    <title>ユーザートップ</title>
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
    <meta name="viewport">
</head>
<body>
<header class="top_area">
    <div class="header_list">

        {{--ロゴ--}}
        <div class="start-section">
            <a href="{{ route('home.index') }}">
                <img src="{{ asset('img/category/logo.png') }}" alt="ロゴ画像" class="logo">
            </a>
        </div>

        <div class="center-section"></div>

        {{--右--}}
        <div class="end-section">
            <ul class="header_ul">
                <li class="header_li">
                    <a class="li_a" href="#">お知らせ</a>
                </li>
                @auth
                    <a class="li_a" href="{{ route('admin.index') }}">管理画面</a>

                    <li class= "header_li">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="li_a" id="logout_btn">ログアウト</button>
                        </form>
                    </li>
                @else
                    <li class="header_li">
                        <a class="li_a" href="{{ route('login') }}">ログイン</a>
                    </li>
                    <li class="header_li">
                        <a class="li_a" href="{{ route('register.index') }}">会員登録</a>
                    </li>
                @endauth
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