<html>
    <head>
        <title>No Name</title>
        <link rel="stylesheet" href="{{ asset('css/user/top.css') }}">
        <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
    </head>
    <body>
        <header>
            @auth
            <li>
                <a href="">お知らせ</a>
            </li>
            <li>
                <a href="{{ route('logout') }}">ログアウト</a>
            </li>
            @endauth
            @guest
            <li>
                <a href="">お知らせ</a>
            </li>
            <li>
                <a href="{{ route('login') }}">ログイン</a>
            </li>
            <li>
                <a href="{{ route('registration') }}">会員登録</a>
            </li>
            @endguest
        </header>
    </body>
</html>