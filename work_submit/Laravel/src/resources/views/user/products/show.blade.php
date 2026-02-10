<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $product->name }}</title>
    <link rel="stylesheet" href="{{ asset('css/top.css') }}">
    <link rel="stylesheet" href="{{ asset('css/product.css') }}">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" />
</head>
<body>
    <header class="top_area">
        <div class="header_list">
            <div class="start-section">
                <a href="{{ route('user.index') }}">
                    <img src="/img/category/logo.png" alt="ロゴ画像" class="logo">
                </a>
            </div>
            <div class="center-section"></div>
            <div class="end-section">
                <ul class="header_ul">
                    <li class="header_li">
                        <a class="li_a" href="{{ route('notices.index') }}">お知らせ</a>
                    </li>
                    @auth
                    @if(Auth::user()->role === \App\Models\User::ADMIN)

                    <li class="header_li">
                        <a class="li_a" href="{{ route('admin.index') }}">管理画面</a>
                    </li>
                    @endif
                    <li class="header_li">
                        <a class="li_a" href="{{ route('logout') }}">ログアウト</a>
                    </li>
                    @endauth
                    @guest
                    <li class="header_li">
                        <a class="li_a" href="{{ route('login') }}">ログイン</a>
                    </li>
                    <li class="header_li">
                        <a class="li_a" href="{{ route('register.index') }}">会員登録</a>
                    </li>
                    @endguest
                </ul>
            </div>
        </div>
    </header>

    <div id="container">
        <div class="product_div">

            {{-- 左：商品画像 --}}
            <div class="left_div">
                <img
                    class="detail_image"
                    src="{{ asset('storage/' . $product->image_path) }}"
                    alt="商品画像">
            </div>
            {{-- 右：商品情報 --}}
            <div class="right_div">
                <p class="product_name">{{ $product->name }}</p>
                @auth
                <span class="material-symbols-outlined {{ $isFavorited ? 'fav_on' : '' }}" id="fav_icon" data-product-id="{{ $product->id }}" data-favorited="{{ $isFavorited ? 'true' : 'false' }}">favorite</span>
                @endauth
                <p>
                    <span class="price">¥{{ number_format($product->price) }}</span>
                    (税込)
                </p>

                <div class="note">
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
                    <a href="#" id="need_login_btn">購入に進む</a>
                </div>
                @endguest

            </div>

        </div>
    </div>
    <script src="{{ asset('js/favorite.js') }}"></script>
</body>

</html>