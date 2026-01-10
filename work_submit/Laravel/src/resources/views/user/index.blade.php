<!DOCTYPE html>
<html>

<head>
    <title>トップページ</title>
    <link rel="stylesheet" href="/css/top.css">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
    <header class="top_area">
        <div class="header_list">
            <div class="start-section">
                <a href="/">
                    <img src="/img/category/logo.png" alt="ロゴ画像" class="logo">
                </a>
            </div>
            <div class="center-section"></div>
            <div class="end-section">
                <ul class="header_ul">
                    <li class="header_li">
                        <a class="li_a">お知らせ</a>
                    </li>
                    @auth
                    <li class="header_li">
                        <form method="POST" action="/logout">
                            @csrf
                            <button type="submit" class="logout_text">ログアウト</button>
                        </form>
                    </li>
                    @endauth
                    @guest
                    <li class="header_li">
                        <a class="li_a" href="/login">ログイン</a>
                    </li>
                    <li class="header_li">
                        <a class="li_a" href="/register">会員登録</a>
                    </li>
                    @endguest
                </ul>
            </div>
        </div>
    </header>
</body>

</html>