<html>
    <head>
        <title>{{ $product->name }}</title>
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <link rel="stylesheet" href="{{ asset('css/home.css') }}">
        <link rel="stylesheet" href="{{ asset('css/product.css') }}">
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    </head>
    <body>
        <header class="top_area" style="height: 3rem;">
            <div class="header_list" style="padding-top: 8px;">
                <div class="start-section">
                    <a href="{{ route('home') }}"><img src="{{ asset('img/logo.png') }}" alt="ロゴ画像" class="logo"></a>
                </div>
                <div class="center-section">
                </div>
                <div class="end-section">
                    <ul class="header_ul">
                        <li class="header_li">
                            <a class="li_a" href="{{ route('home') }}">お知らせ</a>
                        </li>
                        @guest
                            <li class="header_li">
                                <a class="li_a" href="{{ route('login') }}">ログイン</a>
                            </li>
                            <li class="header_li">
                                <a class="li_a" href="{{ route('sign-up.showSignupForm') }}">会員登録</a>
                            </li>
                        @endguest

                        @auth
                            @if(Auth::user()->role === \App\Models\User::ROLE_ADMIN)
                                <li class="header_li">
                                    <a class="li_a" href="{{ url('/admin') }}">管理画面</a>
                                </li>
                            @endif
                            <li class="header_li">
                                <a class="li_a" href="{{ route('logout') }}"
                                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">ログアウト</a>
                                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                    @csrf
                            </li>
                        @endauth
                    </ul>  
                </div>
            </div>
        </header>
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
        <script>
            const elementHeight = document.querySelector('.top_area').offsetHeight;
            const container = document.getElementById("container");
            container.style.height = 'calc(100% - ' + elementHeight + 'px)';
        </script>
    </body>
    <script src="{{ asset('js/show.js') }}"></script>
</html>