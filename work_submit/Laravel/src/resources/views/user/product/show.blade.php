<html>

<head>
    <title>ファッションサンプル1</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="{{ asset('css/top.css') }}">
    <link rel="stylesheet" href="{{ asset('css/product.css') }}">
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200">
</head>

<body>
    <header class="top_area top_area_small">
        <div class="header_list header_list--pt8">
            <div class="start-section">
                <a href="{{ route('user.index') }}">
                    <img src="{{ asset('img/laravel_shopping/logo.png') }}" alt="ロゴ画像" class="logo">
                </a>
            </div>
            <div class="center-section">
            </div>
            <div class="end-section">
                <ul class="header_ul">
                    <li class="header_li">
                        <a class="li_a" href="{{ route('user.notifications.index') }}">お知らせ</a>
                    </li>
                    @auth
                        {{-- ログインしているユーザー向けのメニュー --}}
                        @can('admin')
                            {{-- 管理ユーザーにのみ表示するメニュー --}}
                            <li class="header_li">
                                <a class="li_a" href="{{ route('admin.index') }}">管理画面</a>
                            </li>
                        @endcan
                        <li class="header_li">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit">ログアウト</button>
                            </form>
                        </li>
                    @endauth

                    @guest
                        {{-- ログインしていないユーザー向けのメニュー --}}
                        <li class="header_li">
                            <a class="li_a" href="{{ route('login.form') }}">ログイン</a>
                        </li>
                        <li class="header_li">
                            <a class="li_a" href="{{ route('register.form') }}">会員登録</a>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </header>
    <div id="container" class="product_container">
        <div class="product_div">
            <div class="left_div">
                <img class="detail_image" src="{{ Storage::url($product->image_path) }}" alt="{{ $product->name }}">
            </div>
            <div class="right_div">
                <p class="product_name">{{ $product->name }}</p>
                {{-- お気に入りハートマークはログイン時のみ表示 --}}
                @auth
                    <span class="material-symbols-outlined {{ $isFavorited ? 'fav_on' : '' }}" id="fav_icon">favorite</span>
                @endauth
                <p><span class="price">¥{{ number_format($product->taxed_price) }}</span>(税込)</p>
                <div class="note">
                    <p><strong>注意事項</strong></p>
                    <p>発送にはご注文から最長で1週間かかります。</p>
                    <p>お住いの地域によっては、発送からご到着まで最長3日間かかります。</p>
                    <p>離島への配送は、別途料金をいただく場合がございます。</p>
                </div>
                <div class="buy_btn">
                    <a href="#">購入に進む</a>
                </div>
            </div>
        </div>
    </div>
    <span hidden="" id="hidden_product_id" data-product-id="{{ $product->id }}"></span>
    {{-- お気に入り登録・解除 --}}
    <script type="text/javascript" src="{{ asset('js/favorite.js') }}"></script>
    {{-- メインコンテンツ領域を動的に調整する --}}
    <script type="text/javascript" src="{{ asset('js/detail.js') }}"></script>
</body>

</html>
