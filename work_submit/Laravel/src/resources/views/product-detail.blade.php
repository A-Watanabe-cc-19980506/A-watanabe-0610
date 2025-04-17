<html>
    <head>
        <title>{{$product['name']}}</title>
        <link rel="stylesheet" href="{{ asset('/css/product-detail.css') }}">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        
    </head>
    <body>
        <div class="top-area">
            <div class="header-logo">
                <a href="{{route('top')}}"><img src="{{asset('/img/Logo.jpg')}}" alt="NoName"></a>
            </div>
            <ul class="header-list">
                <li class="list-item"><a href="{{route('notice')}}">お知らせ</a></li>
                @guest
                    <li class="list-item"><a href="{{route('login')}}">ログイン</a></li>
                    <li class="list-item"><a href="{{route('registration')}}">会員登録</a></li>
                @endguest
                @auth
                @php $user = Auth::user(); @endphp
                    @if($user->role === 1)
                    <li class="list-item"><a href="{{route('admin.index')}}">管理画面</a></li>
                    <li class="list-item"><a href="{{route('logout')}}">ログアウト</a></li>
                    @else
                    <li class="list-item"><a href="{{route('logout')}}">ログアウト</a></li>
                    @endif
                @endauth
            </ul>
        </div>
        <div class="container">
            <div class="img-area">
                <img src="{{ asset('storage/' . $product['image_path'])}}" alt="{{$product['name']}}" class="img">
            </div>
            <div class="detail-area">
                <p class="product-name">{{$product['name']}}</p>
                @auth
                <br>
                <i id="favorite-icon" class="fa-regular fa-heart favorite-icon {{$isFavorite ? 'active' :''}}" data-product-id="{{ $product['id'] }}"></i>
                @endauth
                <br>
                <label class="input-label" for="price"><span>￥{{$product['price']}}</span>(税込)</label>
                <div class="note">
                    <p><strong>注意事項</strong></p>
                    <p>発送にはご注文から最長で1週間かかります。</p>
                    <p>お住いの地域によっては、発送からご到着まで最長3日間かかります。</p>
                    <p>離島への配送は、別途料金をいただく場合がございます。</p>
                </div>
                @auth
                    <a class="buy-btn" href="#">購入に進む</a>
                @endauth
                @guest
                <a class="buy-btn" href="#" onclick="return alert('購入するにはログインが必要です。');">購入に進む</a>
                @endguest
            </div>
        </div>   
        <script src="{{ asset('JS/favorite.js') }}"></script> 
    </body>
</html>