<html>

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="{{ asset('css/top.css') }}">
    <link rel="stylesheet" href="{{ asset('css/product.css') }}">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined&display=swap">
    <title>{{ $product->product_name }}</title>
</head>

<body>
    @include('components.header')

    <div id="container">
        <div class="product_div">
            <div class="left_div">
                @if($product->image_path)
                <img src="{{ asset('storage/' . $product->image_path) }}" class="detail_img" alt="{{ $product->product_name }}">
                @endif
            </div>

            <div class="right_div">
                <p class="product_name product_name_detail">{{ $product->product_name }}</p>

                @auth
                <span class="material-symbol-outlined favorite-btn {{ $isFavorite ? 'fav_on' : 'fav_off' }}" id="{{ $product->id }}">
                    favorite
                </span>
                @endauth

                <p>
                    <span class="price">¥ {{ number_format($product->taxed_price) }}</span> (税込)
                </p>

                <div class="note">
                    <p><strong>注意事項</strong></p>
                    <p>発送にはご注文から最長で1週間かかります。</p>
                    <p>お住いの地域によっては、発送からご到着まで最長3日間かかります。</p>
                    <p>離島への発送は、別途料金をいただく場合がございます。</p>
                </div>

                <div class="buy_btn">
                    @auth
                    <a href="#">購入に進む</a>
                    @else
                    <a href="javascript:void(0);" onclick="alert('購入するにはログインが必要です。')">購入に進む</a>
                    @endauth
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('js/favorite.js') }}" defer></script>
</body>

</html>