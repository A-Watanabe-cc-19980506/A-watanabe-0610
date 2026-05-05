<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>トップ</title>
    <link rel="stylesheet" href="{{ asset('css/home.css') }}?v={{ time() }}">
</head>
<body>

<!-- ヘッダー -->
<header class="main-header">
    <div class="header-inner">

        <div class="logo-area">
            <a href="/">No Name</a>
        </div>

        <ul class="menu-list">
        <li><a href="#">お知らせ</a></li>
        @auth
            @if (Auth::user()->role == \App\Models\User::ROLE_ADMIN)
            <!-- ログイン中のみ表示 -->
            <li>
                <a href="/admin">管理画面</a>
            </li>
            @endif

            <!-- ログイン中のみ表示 -->
            <li>
                <form method="POST" action="/logout">
                    @csrf
                    <button type="submit">ログアウト</button>
                </form>
            </li>
        @else
            <!-- 未ログイン時のみ表示 -->
            <li><a href="/login">ログイン</a></li>
            <li><a href="/register">会員登録</a></li>
        @endauth
    </ul>
    </div>

    <!-- タブ -->
    <div class="tab-area">
        <div class="tab-btn active">一覧</div>
        <div class="tab-btn">お気に入り</div>
        <div class="tab-btn">カテゴリ別</div>
    </div>
</header>

<!-- 商品一覧 -->
<div class="main-container">

    <div class="product-grid">

        <div class="product-card">
            <img src="https://work.code-strategy.app/img/laravel_shopping/clothing/suit.jpg">
            <div class="product-info">
                <span class="product-name">商品名</span>
                <span class="product-price">¥10,000</span>
            </div>
        </div>

        <div class="product-card">
            <img src="https://work.code-strategy.app/img/laravel_shopping/toys/marbles.jpg">
            <div class="product-info">
                <span class="product-name">商品名</span>
                <span class="product-price">¥5,000</span>
            </div>
        </div>
    </div>
</div>

<script src="{{ asset('js/home.js') }}"></script>

</body>
</html>