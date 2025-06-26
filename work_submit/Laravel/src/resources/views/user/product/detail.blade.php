<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{$product->name}}</title>
    <link rel="stylesheet" href="{{ asset('css/user_product.css') }}">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>

<body>
    <header class="top_area">
        <div class="header_list">
            <div class="start-section">
                <a href="{{route('user.top')}}">
                    <img src="{{ asset('img/logo.png') }}" alt="ロゴ画像" class="logo">
                </a>
            </div>
            <div class="center-section">
            </div>
            <div class="end-section">
                <ul class="header_ul">
                    @if(!auth()->check())
                    <li class="header_li"><a class="li_a" href="{{route('user.notification.list')}}">お知らせ</a></li>
                    <li class="header_li"><a class="li_a" href="{{route('login')}}">ログイン</a></li>
                    <li class="header_li"><a class="li_a" href="{{route('register.input')}}">会員登録</a></li>
                    @elseif(auth()->user()->role==1)
                    <li class="header_li"><a class="li_a" href="{{route('user.notification.list')}}">お知らせ</a></li>
                    <li class="header_li"><a class="li_a" href="{{route('admin.index')}}">管理画面</a></li>
                    <li class="header_li"><a class="li_a" href="{{route('logout.exec')}}">ログアウト</a></li>
                    @elseif(auth()->user()->role==0)
                    <li class="header_li"><a class="li_a" href="{{route('user.notification.list')}}">お知らせ</a></li>
                    <li class="header_li"><a class="li_a" href="{{route('logout.exec')}}">ログアウト</a></li>
                    @endif
                </ul>
            </div>
        </div>
    </header>
    <div id="container">
        <div class="product_div">
            <div class="left_div">
                <img class="detail_image" src="{{asset('storage/' . $product->image_path) }}">
            </div>
            <div class="right_div">
                <p class="product_name">{{$product->name}}</p>
                @auth
                <span class="material-symbols-outlined {{$favorite}}" id="fav_icon">favorite</span>
                @endauth
                @guest
                @endguest
                <p><span class="price">&yen;{{number_format($product->getTaxedPriceAttribute())}}</span>(税込)</p>
                <div class="note">
                    <p><strong>注意事項</strong></p>
                    <p>発送にはご注文から最長で1週間かかります。</p>
                    <p>お住いの地域によっては、発送からご到着まで最長3日間かかります。</p>
                    <p>離島への配送は、別途料金をいただく場合がございます。</p>
                </div>
                <div class="buy_btn">
                    @auth
                    <a href="#">購入に進む</a>
                    @endauth
                    @guest
                    <a href="#" onclick="return alert('購入するにはログインが必要です。')">購入に進む</a>
                    @endguest
                </div>
            </div>
        </div>
    </div>
    <span hidden id="hidden_product_id" data-product-id="{{$product->id}}"></span>
    <script src="{{ asset('/js/favorite.js') }}"></script>
</body>

</html>