<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <title>No Name</title>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <link rel="stylesheet" href="{{asset('/css/top_product.css')}}">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>

<body>
    <header class="top_area">
        <div class="header_list">
            <div class="start_section">
                <a href="{{ route('index')}}">
                    <img src="{{asset('/img/category/logo.png')}}" alt="ロゴ" class="logo">
                </a>
            </div>
            <div class="center_section"></div>
            <div class="end_section">
                <ul class="header_ul">
                    <li class="header_li"><a href="{{ route('list') }}">お知らせ</a></li>
                    @if(Auth::check())
                        @if(Auth::user()->role === 1)
                            <li class="header_li"><a href="{{ route('admin.index') }}">管理画面</a></li>
                        @endif
                        <li class="header_li"><a href="{{ route('logout')}}">ログアウト</a></li>
                    @else
                        <li class="header_li"><a href="{{ route('login')}}">ログイン</a></li>
                        <li class="header_li"><a href="{{ route('register')}}">会員登録</a></li>
                    @endif
                </ul>
            </div>
        </div>
    </header>
    <div id="container">
        <div class="product_div">
            <div class="left_div">
                <img class="detail_image" src="{{ asset('storage/' . $products->image_path) }}">
            </div>
            <div class="right_div">
                <p class="product_name">{{ $products->name }}</p>
                @if(Auth::check())
                    <span class="material-symbols-outlined {{ $isFavorited ? 'fav_on' : '' }}" id="fav_icon"
                        
                        data-fav_url_post="{{ route('favorite.store', ['product_id' => $products->id]) }}"
                        data-fav_url_delete="{{ route('favorite.destroy', ['product_id' => $products->id]) }}">
                        favorite
                    </span>
                @endif
                <p><span class="price">¥{{ number_format($products->getTaxedPriceAttribute()) }}</span>(税込)</p>
                <div class="note">
                    <p><strong>注意事項</strong></p>
                    <p>発送にはご注文から最長で1週間かかります。</p>
                    <p>お住いの地域によっては、発送からご到着まで最長3日間かかります。</p>
                    <p>離島への配送は、別途料金をいただく場合がございます。</p>
                </div>
                <div class="buy_btn">
            @auth
            <a href="#">購入に進む</a>
            @else
            <a href="#" onclick="alert('購入するにはログインが必要です'); return false;">購入に進む</a>
            @endauth
        </div>
            </div>
        </div>
    </div>
    <span hidden id="hidden_product_id" data-product-id="{{ $products->id }}"></span>
    <span hidden id="hidden_user_id" data-user-id="{{ Auth::id() }}"></span>
    <script src="{{ asset('js/favorite.js') }}"></script>
</body>

</html>