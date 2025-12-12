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

    <header class="top_area product-header">
        <div class="header_list product-header-list">

            <div class="start-section">
                <a href="{{ route('top') }}">
                    <img src="{{ asset('img/logo.jpg') }}" alt="ロゴ画像" class="logo">
                </a>
            </div>

            <div class="center-section"></div>

            <div class="end-section">
                <ul class="header_ul">
                    <li class="header_li">
                        <a class="li_a" href="#">お知らせ</a>
                    </li>

                    @if (Auth::check())
                        @if (Auth::user()->role == 1)
                            <li class="header_li"><a class="li_a" href="{{ route('admin.index') }}">管理画面</a></li>
                        @endif

                        <form method="POST" action="{{ route('logout') }}" id="logout-form" class="logout-form">
                            @csrf
                        </form>

                        <li class="header_li">
                            <a class="li_a" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">ログアウト</a>
                        </li>

                    @else
                        <li class="header_li"><a class="li_a" href="{{ route('login.show') }}">ログイン</a></li>
                        <li class="header_li"><a class="li_a" href="{{ route('register.show') }}">会員登録</a></li>
                    @endif

                </ul>
            </div>

        </div>
    </header>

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

                <p><span class="price">¥{{ number_format($product->price) }}</span>(税込)</p>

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