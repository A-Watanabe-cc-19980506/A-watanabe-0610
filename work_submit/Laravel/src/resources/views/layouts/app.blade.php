<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>No Name</title>
    <link rel="stylesheet" href="{{ asset('css/main.css') }}">
</head>
<body>
    <header class="header">
        <div class="header_top">
            <div class="head_logo">
                <a href="{{ route('main') }}">No Name</a>
            </div>
            <nav class="top_nav">
                <ul class="top_nav_list">
                    @guest
                        <li><a href="{{ route('notifications.index') }}">お知らせ</a></li>
                        <li><a href="{{ route('login') }}">ログイン</a></li>
                        <li><a href="{{ route('register') }}">会員登録</a></li>
                    @endguest
                    @auth
                        @if(auth()->user()->role === 1)
                            <li><a href="{{ route('notifications.index') }}">お知らせ</a></li>
                            <li><a href="{{ route('admin.index') }}">管理画面</a></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button class="logout">ログアウト</button>
                                </form>
                            </li>
                        @else
                            <li><a href="{{ route('notifications.index') }}">お知らせ</a></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button class="logout">ログアウト</button>
                                </form>
                            </li>
                        @endif
                    @endauth
                </ul>
            </nav>
        </div>
        @yield('header_bottom')
    </header>
    <main>
        @yield('content')
    </main>
    @yield('scripts')
</body>
</html>