<html>
    <head>
        <title>ユーザートップ画面</title>
        <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
            <link rel="stylesheet" href="{{asset('/css/user.css') }}">
    </head>
    <body>
        <header class="top_area">
            <div class="menu">
                <div class="left_item">
                    <a href="/usertop"><img src="img/usertop/logo.png" alt="ロゴ画像" class="logo"></a>
                </div>
                <div class="right_item">
                    <ul class="header_ul">
                        <li class="header_li">お知らせ</li>
                        @auth
                        <li class="header_li"><a href="/logout" class="link_text">ログアウト</a></li>
                        @endauth
                        @guest
                        <li class="header_li"><a href="/login" class="link_text">ログイン</a></li>
                        <li class="header_li"><a href="/registration" class="link_text">会員登録</a></li>
                        @endguest
                    </ul>  
                </div>
            </div>

            <div class="products_tub_list">
                <input id="list" class="products_tub" type="radio" name="tab_item" checked>
                <label class="tab_label" for="list">一覧</label>
                <input id="favorite" class="products_tub" type="radio" name="tab_item">
                <label class="tab_label" for="favorite">お気に入り</label>
                <input id="category" class="products_tub" type="radio" name="tab_item">
                <label class="tab_label" for="category">カテゴリ別</label>
            </div>
        </header>

    </body>
</html>