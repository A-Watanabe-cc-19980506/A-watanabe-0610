<html>
    <head>
        <title>No Name</title>
        <link href="{{ asset('css/home.css') }}" rel="stylesheet">
        <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
    </head>
    <body>
        <header class="top_area">
            <div class="header_list">
                <div class="start-section">
                    <a href="{{ route('home') }}"><img src="{{ asset('img/category/logo.png') }}" alt="ロゴ画像" class="logo"></a>
                </div>
                <div class="center-section"></div>
                <div class="end-section">
                    <ul class="header_ul">
                        @auth {{-- ユーザーがログインしている場合 --}}
                            <li class="header_li"><a class="li_a" href="{{ route('home') }}">お知らせ</a></li>
                            <li class="header_li"><a class="li_a" href="{{ route('admin.index') }}">管理画面</a></li>
                            <li class="logout_li">
                                <form method="POST" action="{{ route('logout') }}" class="inline">
                                    @csrf
                                    <button type="submit" class="logout-button-style">ログアウト</button>
                                </form>
                            </li>
                        @else {{-- ユーザーがログインしていない場合 --}}
                            <li class="header_li"><a class="li_a" href="{{ route('home') }}">お知らせ</a></li> 
                            <li class="header_li"><a class="li_a" href="{{ route('login') }}">ログイン</a></li>
                            <li class="header_li"><a class="li_a" href="{{ route('register') }}">会員登録</a></li>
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
        <script type="text/javascript" src=""></script>
    </body>
</html>
