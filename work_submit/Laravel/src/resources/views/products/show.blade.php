<html>
    <head>
        <title>{{ $product->name }}</title>
        <link rel="stylesheet" href="{{ asset('css/show.css') }}">
        <link rel="stylesheet" href="{{ asset('css/header.css') }}">
        <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet" />
    </head>
    <body>
    @include('layouts.header')
    <div id="container" style="height: calc(100% - 49px);">
        <div class="product_div" style="display: flex; gap: 32px;">
            <div class="left_div" style="width: 50%; position: relative; background-color: #f5f5f5;">
                @if($product->image_path)
                    <img src="{{ asset($product->image_path) }}" class="detail_image">
                @else
                    <img src="{{ asset('img/category/no-image.png') }}" class="detail_image">
                @endif
            </div>
            <div class="right_div" style="width: 50%; padding: 10px;">
                <h2 class="product_name">{{ $product->name }}</h2>
                {{-- favoritesテーブルに該当のレコードが存在したら、最初からactiveクラスを付ける --}}
                @if(auth()->check())
    @if($is_favorite ?? false)
        <form method="POST" action="{{ route('favorites.destroy', $product->id) }}" style="display:inline;">
            @csrf
            @method('DELETE')
            <button type="submit" style="background:none;border:none;">
                <span class="material-symbols-outlined fav_on" id="fav_icon" style="color: red;">
                    favorite
                </span>
            </button>
        </form>
    @else
        <form method="POST" action="{{ route('favorites.store') }}" style="display:inline;">
            @csrf
            <input type="hidden" name="product_id" value="{{ $product->id }}">
            <button type="submit" style="background:none;border:none;">
                <span class="material-symbols-outlined" id="fav_icon" style="color: #aaa;">
                    favorite
                </span>
            </button>
        </form>
    @endif
@endif 
                <p>
                    <span class="product_price" style="color: red; font-size: 1.5rem;">¥{{ number_format($product->price) }}</span>
                    (税込)
                </p>
                <div class="note">
                    <p>
                        <strong>注意事項</strong>
                    </p>
                    <p>発送にはご注文から最長で1週間かかります。</p>
                    <p>お住まいの地域によっては、発送からご到着まで最長3日間かかります。</p>
                    <p>離島への配送は、別途料金をいただく場合がございます。</p>
                </div>
                <div class="buy_btn" style="margin-top: 50px;">
                    <a href="#" class="btn">購入に進む</a>
                </div>
            </div>
        </div>
    </div>
   <script src="{{ asset('js/home.js') }}"></script>
   <script src="{{ asset('js/heart.js') }}"></script>
</body>
</html>