<html>

<head>
    <title>{{ $product->name }}</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="{{ asset('css/user/product/detail.css') }}">
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200">
</head>

<body>
    <!-- ヘッダー -->
    <header class="header_area">
        <div class="header_all">
            <!-- NoName -->
            <div class="no_name">
                <a href="{{route('top')}}">
                    <img src="{{ asset('img/logo.png') }}" alt="NoName画像" class="logo_img">
                </a>
            </div>
            <!-- ヘッダー中央 -->
            <div class="header_center"></div>
            <!-- ヘッダー右側 -->
            <div class="header_right">
                <ul class="header_ul">
                    <li class="header_li"><a class="header_item" href="{{ route('notification') }}">お知らせ</a></li>
                    @auth
                    @if (auth()->user()->role == 1)
                    <!-- 管理者でログインしている時 -->
                    <li class="header_li">
                        <a class="header_item" href="{{ route('admin.index') }}">管理画面</a>
                    </li>
                    <li class="header_li">
                        <a class="header_item" href="{{ route('logout') }}">ログアウト</a>
                    </li>
                    @else
                    <!-- ユーザーでログインしている時 -->
                    <li class="header_li">
                        <a class="header_item" href="{{ route('logout') }}">ログアウト</a>
                    </li>
                    @endif
                    @endauth
                    @guest
                    <!-- ログインしていない場合 -->
                    <li class="header_li"><a class="header_item" href="{{ route('getLogin') }}">ログイン</a></li>
                    <li class="header_li"><a class="header_item" href="{{ route('register') }}">会員登録</a></li>
                    @endguest
                </ul>
            </div>
        </div>
    </header>
    <div id="container_all" style="height: calc(100% - 49px);">
        <div class="product_info">
            <!-- 商品画像 -->
            <div class="product_img">
                <img class="detail_img" src="{{ asset('storage/' . $product->image_path) }}">
            </div>
            <!-- 商品詳細 -->
            <div class="product_detail">
                <p class="product_name">{{ $product->name }}</p>
                @auth
                <!-- お気に入りアイコン -->
                @if($favorites->contains($product->id))
                <span id="icon_heart" class="heart active" data-product-id="{{ $product->id }}"
                    data-add-url="{{ route('favorite.add') }}"
                    data-remove-url="{{ route('favorite.remove', ['id' => $product->id]) }}"
                    style="cursor: pointer;">favorite</span>
                @else
                <!-- お気に入りされていない場合 -->
                <span id="icon_heart" class="heart" data-product-id="{{ $product->id }}"
                    data-add-url="{{ route('favorite.add') }}"
                    data-remove-url="{{ route('favorite.remove', ['id' => $product->id]) }}"
                    style="cursor: pointer;">favorite</span>
                @endif
                @endauth
                <p><span class="product_price">¥{{ $product->formatted_taxed_price }}</span>(税込)</p>
                <div class="product_note">
                    <p><strong>注意事項</strong></p>
                    <p>発送にはご注文から最長で1週間かかります。</p>
                    <p>お住いの地域によっては、発送からご到着まで最長3日間かかります。</p>
                    <p>離島への配送は、別途料金をいただく場合がございます。</p>
                </div>
                <!-- 購入に進むボタン -->
                <div class="cart_btn">
                    @auth
                    <a href="#">購入に進む</a>
                    @endauth
                    @guest
                    <a href="#" onclick="return confirm('購入するにはログインが必要です。');">購入に進む</a>
                    @endguest
                </div>
            </div>
        </div>
    </div>
    <script src="{{ asset('js/favorite.js') }}"></script>
</body>

</html>