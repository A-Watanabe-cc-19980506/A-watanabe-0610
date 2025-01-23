<html>
    <head>
        <title>{{ $products['name'] }}</title>
        <link rel="stylesheet" href="{{ asset('css/user/detail.css') }}">
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&icon_names=favorite" />
        <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
        <meta name="csrf-token" content="{{ csrf_token() }}">
    </head>
    <body>
        <header class="top">
            <div class="header_list">
                <div class="header_logo">
                    <a href="{{ route('top') }}">
                        <img src="{{ asset('img/logo.png') }}" alt="トップロゴ" class="logo">
                    </a>
                </div>
                <div class="center_space"></div>
                <div class="header_menu">
                    <ul class="menu_ul">
                        @can('admin')
                        <li>
                            <a class="li_a" href="{{ route('notification') }}">お知らせ</a>
                        </li>
                        <li>
                            <a class="li_a" href="{{ route('admin.index') }}">管理画面</a>
                        </li>
                        <li>
                            <a class="li_a" href="{{ route('logout') }}">ログアウト</a>
                        </li>
                        @endcan
                        @can('user')
                        <li>
                            <a class="li_a" href="{{ route('notification') }}">お知らせ</a>
                        </li>
                        <li>
                            <a class="li_a" href="{{ route('logout') }}">ログアウト</a>
                        </li>
                        @endcan
                        @guest
                        <li>
                            <a class="li_a" href="{{ route('notification') }}">お知らせ</a>
                        </li>
                        <li>
                            <a class="li_a" href="{{ route('login') }}">ログイン</a>
                        </li>
                        <li>
                            <a class="li_a" href="{{ route('registration') }}">会員登録</a>
                        </li>
                        @endguest
                    </ul>
                </div>
            </div>
        </header>
        <main>
            <div class="container">
                <div class="product_div">
                    <div class="product_img">
                        <img src="{{ asset($products['image_path']) }}" class="img">
                    </div>
                    <div class="product_text">
                        <p class="product_name">{{ $products['name'] }}</p>
                        <input type="hidden" class="product_id" data-product_id="{{ $products['id'] }}">
                        @if(is_null($favorite))
                        <span class="material-symbols-outlined">favorite</span>
                        @else
                        <span class="material-symbols-outlined favorited">favorite</span>
                        @endif
                        <p>
                            <span class="product_price">¥{{ number_format($products['taxed_price']) }}</span>
                            <span>(税込)</span>
                        </p>
                        <div class="attention">
                            <p><b>注意事項</b></p>
                            <p>発送にはご注文から最長で1週間かかります。</p>
                            <p>お住いの地域によっては、発送からご到着まで最長3日間かかります。</p>
                            <p>離島への配送は、別途料金をいただく場合がございます。</p>
                        </div>

                        @canany(['admin','user'])
                        <div class="buy_btn">
                            <a href="#">購入に進む</a>
                        </div>
                        @endcanany

                        @guest
                        <div class="buy_btn">
                            <a href="#" onclick="alert('購入するにはログインが必要です。')">購入に進む</a>
                        </div>
                        @endguest
                    </div>                 
                </div>
            </div>
        </main>
        <script src="{{ asset('/js/favorite.js') }}"></script>
    </body>
</html>