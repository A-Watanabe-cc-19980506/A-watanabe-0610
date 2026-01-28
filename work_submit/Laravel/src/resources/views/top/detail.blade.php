<html>

<head>
    <title>{{ $product->name }}</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="{{ asset('css/product.css') }}">
    <link rel="stylesheet" href="{{ asset('css/top.css') }}">
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
</head>

<body>
    {{-- ヘッダー部分 --}}
    <header class="top_area height">
        <div class="header_list padding-top">
            <div class="start-section">
                <a href="{{ route('top') }}"><img src="https://work.code-strategy.app/img/laravel_shopping/logo.png"
                        alt="ロゴ画像" class="logo"></a>
            </div>
            <div class="center-section">
            </div>
            <div class="end-section">
                <ul class="header_ul">
                    <li class="header_li"><a class="li_a"
                            href="{{ route('notification.list') }}">お知らせ</a></li>
                    @guest
                        <li class="header_li">
                            <a class="li_a" href="{{ route('login') }}">ログイン</a>
                        </li>
                        <li class="header_li">
                            <a class="li_a" href="{{ route('register.form') }}">会員登録</a>
                        </li>
                    @endguest
                    @if (Auth::check() && Auth::user()->role == \App\Models\User::ADMIN)
                        <li class="admin-menu">
                            <form method="post" action="{{ route('logout') }}" class="logout_form">
                                @csrf
                                <a class="li_a none" href="{{ route('admin.index') }}">管理画面</a>
                                </button>
                            </form>
                        </li>
                    @endif
                    @auth
                        <li class="header_li">
                            <form method="post" action="{{ route('logout') }}" class="logout_form">
                                @csrf
                                <button type="submit" class="li_a none">
                                    ログアウト
                                </button>
                            </form>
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
                <p class="product_name">{{ $product->name }}</p>

                @auth
                    <span class="material-symbols-outlined cursor" id="fav_icon" data-product-id="{{ $product->id }}"
                        data-favorited="{{ $isFavorited ? 1 : 0 }}">
                        favorite
                    </span>
                @endauth

                <p><span class="price">&yen;{{ number_format($taxPrice) }}円（税込）</span>(税込)</p>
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
                        <a href="javascript:void(0);" onclick="alert('購入するにはログインが必要です。')">
                            購入に進む
                        </a>
                    @endguest
                </div>

            </div>
        </div>
    </div>
    <span hidden id="hidden_product_id" data-product-id="{{ $product->id }}"></span>
    <span hidden id="hidden_user_id" data-user-id=""></span>
    <script>
        const elementHeight = document.querySelector('.top_area').offsetHeight;
        const container = document.getElementById("container");
        container.style.height = 'calc(100% - ' + elementHeight + 'px)';
    </script>
    <script src="{{ asset('js/favorite.js') }}"></script>
</body>

</html>
