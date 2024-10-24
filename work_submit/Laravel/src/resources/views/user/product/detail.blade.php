<html>
    <head>
        <link rel="stylesheet" href="{{ asset('css/top.css') }}">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ $product->name }}</title>
        <script>
            function favorite(productId) {
                const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

                fetch(`/favorite/${productId}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(data => {
                    console.log(data);
                })
                .catch(error => {
                    console.error('There was a problem with the fetch operation:', error);
                });
            }
        </script>
    </head>
    <body>
    <header class="top_area" style="height: 3rem;">
            @auth
                @if(Auth::user()->role === 1)
                <div class="header_list" style="padding-top: 8px;">
                    <div class="start_section"><a href="{{ route('user.top') }}"><img src="{{ asset('img/logo/logo.jpg') }}" class="logo"></a></div>
                    <div class="center_section"></div>
                    <div class="end_section">
                        <ul class="header_ul">
                            <li class="header_link"><a class="link_text" href="{{ route('user.notification.list') }}">お知らせ</a></li>
                            <li class="header_link"><a class="link_text" href="{{ route('admin.top') }}">管理画面</a></li>
                            <li class="header_link">
                                <a class="link_text_logout" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    ログアウト
                                </a>
                                <form id="logout-form" action="{{ route('auth.logout') }}" method="POST" style="display: none;">
                                    @csrf
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
                @else
                <div class="header_list" style="padding-top: 8px;">
                    <div class="start_section"><a href="{{ route('user.top') }}"><img src="{{ asset('img/logo/logo.jpg') }}" class="logo"></a></div>
                    <div class="center_section"></div>
                    <div class="end_section">
                        <ul class="header_ul">
                            <li class="header_link"><a class="link_text" href="{{ route('user.notification.list') }}">お知らせ</a></li>
                            <li class="header_link">
                                <a class="link_text_logout" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    ログアウト
                                </a>
                                <form id="logout-form" action="{{ route('auth.logout') }}" method="POST" style="display: none;">
                                    @csrf
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
                @endif
            @endauth
            @guest
                <div class="header_list" style="padding-top: 8px;">
                    <div class="start_section"><a href="{{ route('user.top') }}"><img src="{{ asset('img/logo/logo.jpg') }}" class="logo"></a></div>
                    <div class="center_section"></div>
                    <div class="end_section">
                        <ul class="header_ul">
                            <li class="header_link"><a class="link_text" href="{{ route('user.notification.list') }}">お知らせ</a></li>
                            <li class="header_link"><a class="link_text" href="{{ route('auth.login') }}">ログイン</a></li>
                            <li class="header_link"><a class="link_text" href="{{ route('auth.register') }}">会員登録</a></li>
                        </ul>
                    </div>
                </div>
            @endguest
        </header>
        <div class="product_detail_container" style="height: calc(100% - 49px);">
            <div class="product_div">
                <div class="left_div">
                    <img src="{{ asset('storage/' . $product->image_path) }}" class="product_img" alt="{{ $product->name }}">
                </div>
                <div class="right_div">
                    <p class="name">{{ $product->name }}</p>
                    @auth
                    <span class="favorite-btn {{ $isFavorite ? 'favorited' : '' }}" data-product-id="{{ $product->id }}">
                        <span onclick="favorite({{ $product->id }})">♡</span>
                    </span>
                    @endauth
                    <p>
                    <span class="price">¥{{ number_format($product->taxed_price)}}</span>
                    (税込)
                    </p>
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
                        <a href="#" onclick="alert('購入するにはログインが必要です。')">購入に進む</a>
                    @endguest
                    </div>
                </div>
            </div>
        </div>
    <script src="{{ asset('/js/favorite.js') }}"></script>
    </body>
</html>