<html>

<head>
    <title>No Name</title>
    <link rel="stylesheet" href="{{asset('css/top.css')}}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0">
</head>

<body>
    <header class="top_area">
        <div class="header_list">
            <div class="start-section">
                <a href="{{ route('user') }}">
                    <img src="{{asset('img/logo.png')}}" alt="ロゴ画像" class="logo">
                </a>
            </div>
            <div class="center-section"></div>
            <div class="end-section">
                <ul class="header_ul">
                    @auth
                    <li class="header_li">
                        <a class="li_a" href="">お知らせ</a>
                    </li>
                    <li class="header_li">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="li_a logout-button" style="background:none;border:none;cursor:pointer;">ログアウト</button>
                        </form>
                    </li>
                    @else
                    <li class="header_li">
                        <a class="li_a" href="">お知らせ</a>
                    </li>
                    <li class="header_li">
                        <a class="li_a" href="{{ route('login') }}">ログイン</a>
                    </li>
                    <li class="header_li">
                        <a class="li_a" href="{{ route('register') }}">会員登録</a>
                    </li>
                    @endauth
                </ul>
            </div>
        </div>
        <div class="products_tub_list">
            <input id="list" type="radio" name="tab_item" checked>
            <label class="tab_label" for="list">一覧</label>
            <input id="list" type="radio" name="tab_item" checked>
            <label class="tab_label" for="favorite">お気に入り</label>
            <input id="list" type="radio" name="tab_item" checked>
            <label class="tab_label" for="category">カテゴリ別</label>
        </div>
    </header>
    <div id="container">
        <!-- 一覧 -->
        <div id="list_content">
            <div class="tirple_div_parent">
                <div class="triple_div_child" style></div>
            </div>
        </div>
    </div>
</body>

</html>