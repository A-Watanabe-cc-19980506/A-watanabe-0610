<html>
    <head>
        <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
        <title>{{ $product->name }}</title>
        <script src="https://code.jquery.com/jquery-3.0.0.min.js"></script>
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <link rel="stylesheet" href="{{ asset('css/product.css') }}">
        <link rel="stylesheet" href="{{ asset('css/top.css') }}">
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined">
    </head>

    @php
        use Illuminate\Support\Facades\Auth;
    @endphp

    <body>
        @include('layouts.header')
        <div id="container">
            <div class="product_div">
                <div class="left_div">
                    <img class="detail_image" 
                        src="{{ asset('storage/' . $product->image_path) }}" 
                        alt="{{ $product->name }}"
                    >
                </div>

                <div class="right_div">
                    <p class="product_name">{{ $product->name }}</p>

                    @auth
                        <span class="material-symbols-outlined fav_icon {{ $isFavorited ? 'fav_on' : '' }}"
                            data-product-id="{{ $product->id }}">
                            {{ $isFavorited ? 'favorite' : 'favorite_border' }}
                        </span>
                    @endauth

                    <p><span class="price">¥{{ number_format($product->getTaxedPriceAttribute()) }}</span>(税込)</p>

                    <div class="note">
                        <p><strong>注意事項</strong></p>
                        <p>発送にはご注文から最長で1週間かかります。</p>
                        <p>お住いの地域によっては、発送からご到着まで最長3日間かかります。</p>
                        <p>離島への配送は、別途料金をいただく場合がございます。</p>
                    </div>

                    <div class="buy_btn">
                        @auth
                            <a href="javascript:void(0);">購入に進む</a>
                        @else
                            <a href="javascript:void(0);" onclick="alert('購入するにはログインが必要です。')">
                                購入に進む
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>

        <span hidden id="hidden_product_id" data-product-id="{{ $product->id }}"></span>
        <span hidden id="hidden_user_id" data-user-id="{{ Auth::id() }}"></span>

        <script src="{{ asset('js/favorite.js') }}"></script>

        <script>
            const container = document.getElementById("container");
            const elementHeight = document.querySelector('.top_area').offsetHeight;
            container.style.height = 'calc(100% - ' + elementHeight + 'px)';
        </script>
    </body>
</html>