<html>
    <head>
        <title>{{ $product->name }}</title>
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <link rel="stylesheet" href="{{ asset('css/home.css') }}">
        <link rel="stylesheet" href="{{ asset('css/product.css') }}">
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    </head>
    <body>
        
        @include('layouts.header')

        <div id="container">
            <div class="product_div">
                <div class="left_div">
                    <img class="detail_image" src="{{ asset('storage/' . $product->image_path) }}">
                </div>
                <div class="right_div">
                    <p class="product_name">
                        {{ $product->name }}
                    </p>
                    @auth
                    <span class="material-symbols-outlined {{ $isFavorite ? 'active' : '' }}" id="fav_icon"
                            data-product-id="{{ $product->id }}"
                            data-url="{{ route('favorite.store', $product->id) }}">favorite</span>
                    @endauth
                    <p>
                        <span class="price">&yen;{{ $product->taxed_price }}</span>(税込)
                    </p>
                    <div class="note">
                        <p>
                            <strong>注意事項</strong>
                        </p>
                        <p>発送にはご注文から最長で1週間かかります。</p>
                        <p>お住いの地域によっては、発送からご到着まで最長3日間かかります。</p>
                        <p>離島への配送は、別途料金をいただく場合がございます。</p>
                    </div>
                    <div class="buy_btn">
                        <script>
                            window.isLoggedIn = @json(auth()->check());
                        </script>
                        
                        <a href="#" id="buyLink">購入に進む</a>
                    </div>
                </div>
            </div>
        </div>
        <span hidden id="hidden_product_id" data-product-id="1"></span>
        <span hidden id="hidden_user_id" data-user-id=""></span>
        
    </body>
    <script src="{{ asset('js/show.js') }}"></script>
</html>