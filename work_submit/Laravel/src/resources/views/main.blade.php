<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NoName</title>
    <link rel="stylesheet" href="{{ asset('css/main.css') }}">
</head>
<body>
    <header>
        <nav class="head_container">
            <div class="head_logo">
                <p>No Name</p>
            </div>
            <div class="head_tab">
                <ul class="list_div">
                    @guest
                        <li><a href="">お知らせ</a></li>
                        <li><a href="{{ route('login') }}">ログイン</a></li>
                        <li><a href="{{ route('register') }}">会員登録</a></li>
                    @endguest
                    @auth
                        @if(auth()->user()->role === 1)
                            <li><a href="">お知らせ</a></li>
                            <li><a href="{{ route('admin.index') }}">管理画面</a></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button class="logout" type="submit">ログアウト</button>
                                </form>
                            </li>
                        @else
                            <li><a href="">お知らせ</a></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button class="logout" type="submit">ログアウト</button>
                                </form>
                            </li>
                        @endif
                    @endauth
                </ul>
            </div>
        </nav>
    </header>
</body>
</html>