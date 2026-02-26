<html>

<head>
    <title>{{ $product->name }}</title>
    <link rel="stylesheet" href="{{ asset('css/top.css') }}">
    <link rel="stylesheet" href="{{ asset('css/puroduct.css') }}">
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>

<body>
    <header class="top_area product_top_area">
        <div class="header_list product_header_list">
            <div class="start-section">
                <a href="{{ route('user.index') }}"><img src="{{ asset('img/logo.jpg')}}" alt="ロゴ画像" class="logo"></a>
            </div>
            <div class="center-section">
            </div>
            <!--ログイン後表示-->
            @auth
                <div class="end-section">
                    <ul class="header_ul">
                        <li class="header_li"><a class="li_a" href="{{ route('notification.index') }}">お知らせ</a></li>
                        @if(Auth::user()->isAdmin())
                            <li class="header_li"><a class="li_a" href="{{ route('admin.index') }}">管理者画面</a></li>
                        @endif
                        <li class="header_li">
                            <form class="logout_form" method="POST" action="{{ route('logout') }}">
                                @csrf
                                <input type="submit" name="tab_item" id="logout_input">
                                <label for="logout_input" class="logout_a">ログアウト</label>
                            </form>
                        </li>
                    </ul>
                </div>
            @endauth
            <!--ログアウト後表示-->
            @guest
                <div class="end-section">
                    <ul class="header_ul">
                        <li class="header_li"><a class="li_a" href="{{ route('notification.index') }}">お知らせ</a></li>
                        <li class="header_li"><a class="li_a" href="{{ route('login') }}">ログイン</a></li>
                        <li class="header_li"><a class="li_a" href="{{ route('registration.index') }}">会員登録</a></li>
                    </ul>
                </div>
            @endguest
        </div>
    </header>
    <div id="container">
        <!--商品詳細ページ-->
        <div id="container" style="height: calc(100% - 49px);">
            <div class="product_div">
                <div class="left_div">
                    @if($product->category)
                        <img class="detail_image"
                            src="{{ asset('img/category/' . $product->category->category_img_path) }}">
                    @endif
                </div>
                <div class=" right_div">
                    <p class="product_name">{{ $product->name }}</p>
                    <!--ログイン状態だとお気に入り機能表示-->
                    @auth
                        <spam
                            class="material-symbols-outlined favorite-btn
                                                                {{ $product->favorites->where('user_id', auth()->id())->count() ? 'is-favorited' : '' }}"
                            data-product-id="{{ $product->id }}"
                            data-store-url="{{ route('favorite.store', $product->id) }}"
                            data-delete-url="{{ route('favorite.destroy', $product->id) }}">
                            favorite
                        </spam>
                    @endauth
                    <p><span class="price">¥{{ number_format($product->taxed_price) }}</span>(税込)</p>
                    <div class="note">
                        <p><strong>注意事項</strong></p>
                        <p>発送にはご注文から最長で1週間かかります。</p>
                        <p>お住いの地域によっては、発送からご到着まで最長3日間かかります。</p>
                        <p>離島への配送は、別途料金をいただく場合がございます。</p>
                    </div>
                    @auth
                        <div class="buy_btn">
                            <a
                                href="https://docs.google.com/spreadsheets/d/1H8RFINXM27LuWLLDbRn2KJB24XnxCjK8/edit?gid=1401422591#gid=1401422591">購入に進む</a>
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
        <script src="{{ asset('/js/product.js') }}"></script>
</body>

</html>