<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <title>{{ $product->name }}</title>

    <script src="https://code.jquery.com/jquery-3.0.0.min.js"></script>

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="stylesheet" href="{{ asset('css/product_page.css') }}">
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
</head>

<body>

    <header class="top_area header_small">
        <div class="header_list header_small_inner">
            <div class="start-section">
                <a href="{{ url('/') }}">
                    <img src="{{ asset('img/category/logo.png') }}" alt="ロゴ画像" class="logo">
                </a>
            </div>

            <div class="center-section"></div>

            <div class="end-section">
                <ul class="header_ul">
                    <li class="header_li">
                        <a class="li_a" href="{{ route('notifications.index') }}">お知らせ</a>
                    </li>

                    @auth
                    <li class="header_li">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="li_a logout_button">
                                ログアウト
                            </button>
                        </form>
                    </li>
                    @endauth
                </ul>
            </div>
        </div>
    </header>

    <div id="container">
        <div class="product_div">

            <div class="left_div">
                <img class="detail_image" src="{{ asset('storage/' . $product->image_path) }}">
            </div>

            <div class="right_div">

                <p class="product_name">{{ $product->name }}</p>

                @auth
                <span class="material-symbols-outlined fav_icon"
                    id="fav_icon"
                    data-fav-color="{{ $product->isFavoritedBy(Auth::user()) ? 'red' : 'gray' }}">
                    favorite
                </span>
                @endauth

                <p>
                    <span class="price">¥{{ number_format($product->taxed_price) }}</span>(税込)
                </p>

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

    <span hidden id="hidden_product_id" data-product-id="{{ $product->id }}"></span>
    <span hidden id="hidden_user_id" data-user-id="{{ Auth::id() }}"></span>

    <script src="{{ asset('js/favorite.js') }}"></script>

</body>

</html>