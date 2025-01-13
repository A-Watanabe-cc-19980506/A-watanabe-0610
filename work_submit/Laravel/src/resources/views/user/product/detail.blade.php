<html>
    <head>
        <title>No Name</title>
        <link rel="stylesheet" href="{{ asset('css/user/top.css') }}">
        <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
    </head>
    <body>
        <header class="top">
            <div class="header_list">
                <div class="header_logo">
                    <a href="{{ route('top') }}">
                        <img src="{{ asset('img/logo.png') }}" alt="トップロゴ" class="logo">
                    </a>
                </div>
                <div class="center_space"></div>
                <div class="header_menu">
                    <ul class="menu_ul">
                        @can('admin')
                        <li>
                            <a class="li_a" href="{{ route('logout') }}">お知らせ</a>
                        </li>
                        <li>
                            <a class="li_a" href="{{ route('admin.index') }}">管理画面</a>
                        </li>
                        <li>
                            <a class="li_a" href="{{ route('logout') }}">ログアウト</a>
                        </li>
                        @endcan
                        @can('user')
                        <li>
                            <a class="li_a" href="">お知らせ</a>
                        </li>
                        <li>
                            <a class="li_a" href="{{ route('logout') }}">ログアウト</a>
                        </li>
                        @endcan
                        @guest
                        <li>
                            <a class="li_a" href="">お知らせ</a>
                        </li>
                        <li>
                            <a class="li_a" href="{{ route('login') }}">ログイン</a>
                        </li>
                        <li>
                            <a class="li_a" href="{{ route('registration') }}">会員登録</a>
                        </li>
                        @endguest
                    </ul>
                </div>
            </div>
        </header>
        <main>
            <div class="container">
            </div>
        </main>
    </body>
</html>