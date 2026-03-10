<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NoName</title>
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
            </nav>
        </div>
        <div class="header_bottom">
            <nav class="bottom_nav">
                <ul class="bottom_nav_list">
                    <li><a href="" class="active">一覧</a></li>
                    <li><a href="">お気に入り</a></li>
                    <li><a href="">カテゴリ別</a></li>
                </ul>
            </nav>
        </div>
    </header>
    <main>
        <div class="product_container">
            <div class="product_card">
                    <img src="{{ asset('images/sample1.jpg') }}" alt="商品画像">
                    <h3 class="product_name">商品名</h3>
                    <p class="product_price">¥10,000</p>
            </div>
        </div>
    </main>
</body>
</html>