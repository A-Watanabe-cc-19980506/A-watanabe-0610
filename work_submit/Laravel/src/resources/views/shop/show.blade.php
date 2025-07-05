<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>{{ $product->name }}</title>
    <link rel="stylesheet" href="{{ asset('css/shop.css') }}">
</head>
<body>
    <header id="top_area_product">
        <div id="header_list_product">
            <div class="logo_section">
                <p>No name</p>
            </div>
            <div class="null_section"></div>
            <div class="nav_section">
                <nav>
                    <ul class="nav_list">
                        <li class="header_li"><a class="li_a" href="{{ route('shop') }}">お知らせ</a></li>
                        @auth
                            @if (Auth::user()->role === \App\Models\User::ROLE_ADMIN)
                                <li class="header_li"><a class="li_a" href="{{ route('admin.index') }}">管理画面</a></li>
                                <li class="header_li"><a class="li_a" href="{{ route('logout.shop') }}">ログアウト</a></li>
                            @else                                
                                <li class="header_li"><a class="li_a" href="{{ route('logout.shop') }}">ログアウト</a></li>
                            @endif
                        @else
                            <li class="header_li"><a class="li_a" href="{{ route('login') }}">ログイン</a></li>
                            <li class="header_li"><a class="li_a" href="{{ route('register.form') }}">会員登録</a></li>
                        @endauth
                    </ul>
                </nav>
            </div>
        </div>
    </header>
    <main>
        <div class="product_detail_container">
            <div class="product_detail_img">
                <img src="{{ asset('storage/' . $product->image_path) }}" alt="{{ $product->name }}">
            </div>
            <div class="product_detail_info">
                <h2 class="product_detail_name">{{ $product->name }}</h2>
                <div class="product_detail_favorite">♡</div>
                <p class="product_detail_price"><span class="price">¥{{round($product->price * 1.1)}}</span> (税込)</p>

                <div class="product_detail_notes">
                    <p class="notes_title">注意事項</p>
                    <p>発送にはご注文から最長で1週間かかります。</p>
                    <p>お住いの地域によっては、発送からご到着まで最長3日間かかります。</p>
                    <p>離島への配送は、別途料金をいただく場合がございます。</p>
                    {{-- 必要であれば $product->notes など、データベースから取得した注意事項を表示 --}}
                </div>

                <button class="purchase_button">購入に進む</button>
            </div>
        </div>
    </main>

    <footer>
        {{-- フッターの内容 --}}
    </footer>
</body>
</html>