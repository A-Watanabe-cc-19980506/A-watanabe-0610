<html>

<head>
    <title>{{$products->name}}</title>
    <link rel="stylesheet" href="{{ asset('css/user.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
    <meta name="csrf-token" content="{{csrf_token()}}">
</head>

<body class="detail">
    <header class="detail_header">
        <div class="detail_top_area">
            <div class="detail_top">
                <a href="{{ route('user.top') }}">
                    <img src="{{asset ('img/logo.png')}}" alt="ロゴ画像" class="logo">
                </a>
            </div>
            <div class="detail_center"></div>

            <div class="detail_header_list">
                @guest
                <ul class="detail_header_ul">
                    <a href="{{ route('user.notification')}}">お知らせ</a>
                    <a href="{{ route('login') }}">ログイン</a>
                    <a href="{{ route('login.registration') }}">会員登録</a>
                </ul>
                @endguest

                @auth
                <ul class="detail_header_ul">
                    <a href="{{ route('user.notification')}}">お知らせ</a>

                    @can('admin')
                    <a href="{{ route('admin.index') }}">管理画面</a>
                    @endcan

                    <a href="{{ route('logout') }}">ログアウト</a>
                </ul>
                @endauth
            </div>
        </div>
    </header>

    <div class="product_detail">
        <div class="detail_left">
            <img src="{{asset ('storage/product_image'. $products->image_path)}}" alt="{{$products->image_path}}" class="detail_image">
        </div>

        <div class="detail_right">
            <div>
                <h2>{{$products->name}}</h2>
            </div>
            @auth
            <!-- <form action="post" action="{{ route('user.favorite') }}">
        @csrf
        <button type="submit" class="favorite">favorite</button>
                  </form> -->
            @csrf
            @if($alreadyLiked)
            <input type="hidden" name="product_id" value="{{$products->id}}">
            <span class="favorite liked">♡</span>
            @else
            <input type="hidden" name="product_id" value="{{$products->id}}">
            <span class="favorite">♡</span>
            @endif
            @endauth
            <div>
                <p><span class="price">¥{{ number_format($products->price)}}</span>(税込)</p>
            </div>

            <div class="note">
                <h4>注意事項</h4>
                <p>発送にはご注文から最長で1週間かかります。</p>
                <p>お住いの地域によっては、発送からご到着まで最長３日間かかります。</p>
                <p>離島への発送は、別途料金をいただく場合がございます。</p>
            </div>

            @guest
            <button class="buy" type="submit" onclick="location.href='#', alert('購入するにはログインが必要です。')">購入に進む</button>
            @endguest

            @auth
            <button class="buy" type="submit" onclick="location.href='#'">購入に進む</button>
            @endauth
        </div>
    </div>

    <script src=" {{ asset('js/favorite.js') }} "></script>
</body>

</html>