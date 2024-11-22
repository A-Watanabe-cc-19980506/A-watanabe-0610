<html lang="ja">
    <head>
        <title>{{ Str::limit($product->name) }}</title>
        <link rel="stylesheet" href="{{ asset('/css/user/header.css') }}">
        <link rel="stylesheet" href="{{ asset('/css/user/product_detail.css') }}">
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200">
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
        <script src="{{ asset('/js/favorite.js') }}"></script>
        <meta name="csrf-token" content="{{ csrf_token() }}">
    </head>
    <body>
        <header class="main-header" style="height: 3rem;">
            <div class="header-container" style="padding-top: 8px;">
                <div class="start-section">
                    <a href="{{ route('user.top') }}">
                        <img src="https://work.code-strategy.app/img/laravel_shopping/logo.png" alt="ロゴ画像" class="logo">
                    </a>
                </div>
                <div class="center-section"></div>
                <div class="end-section">
                    <ul class="header-menu">
                        <li class="menu-item">
                        <a class="menu-link" href="{{ route('user.notification.list') }}">お知らせ</a>
                        </li>
                        @auth
                        <!-- 認証されたユーザーが管理者かどうかを確認 -->
                        @if( Auth::user()->role === 1 )
                            <!-- 管理者ダッシュボードへのリンクを表示 -->
                            <li>
                            <a class="menu-link" href="{{ route('admin.index') }}">管理画面</a>
                            </li>
                        @endif
                        <li class="menu-item">
                            <a class="menu-link" href="{{ route('user.logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            ログアウト
                            </a>
                            <form id="logout-form" method="post" action="{{ route('user.logout') }}" style="display: none;">
                            @csrf
                            </form>
                        </li>
                        @else
                        <li class="menu-item">
                            <a class="menu-link" href="{{ route('user.login') }}">ログイン</a>
                        </li>
                        <li class="menu-item">
                            <a class="menu-link" href="{{ route('user.registration.index') }}">会員登録</a>
                        </li>
                        @endauth
                    </ul>
                </div>
            </div>
        </header>
        <div class="content" style="height: calc(100% - 49px);">
            <div id="container">
                <div class="product-image">
                    <img class="detail_image" src="{{ asset('/storage/product_image/'. $product->image_path)}}">
                </div>
                <div class="product-details">
                    <p class="product_name">{{($product->name) }}</p>
                    @auth
                        <!-- Product.phpに作ったisFavoritedByメソッドをここで使用 -->
                        @if (!$product->isFavoritedBy(Auth::user()))
                            <span class="favorite_button material-symbols-outlined favorite-toggle" data-product-id="{{ $product->id }}">Favorite</span>
                        @else
                            <span class="favorite_button material-symbols-outlined favorite-toggle favorited" data-product-id="{{ $product->id }}">Favorite</span>
                        @endif
                    @endauth
                    @guest
                    @endguest
                    <p>
                        <span class="price_text">¥{{ number_format($product->taxed_price)}}</span>(税込)
                    </p>
                    <div class="notes">
                        <p><strong>注意事項</strong></p>
                        <p>発送にはご注文から最長で1週間かかります。</p>
                        <p>お住いの地域によっては、発送からご到着まで最長3日間かかります。</p>
                        <p>離島への配送は、別途料金をいただく場合がございます。</p>
                    </div>
                    @auth
                        <div class="buy_btn">
                            <a href="#">購入に進む</a>
                        </div>
                    @endauth
                    @guest
                        <div class="buy_btn">
                            <a href="#" onclick="alert('購入するにはログインが必要です。');">購入に進む</a>
                        </div>
                    @endguest
                </div>
            </div>
        </div>
    </body>
</html>