<html>
<head>
    <title>パイレーツ・オブ・カリビアン</title>
    <link rel="stylesheet" href="{{ asset('top.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>
<body>
<header class="top_area">
    <div class="header_list">
        <div class="start-section">
            <a href="{{ url('/') }}"><img src="https://work.code-strategy.app/img/laravel_shopping/logo.png" alt="ロゴ画像" class="logo"></a>
        </div>
        <div class="center-section">
        </div>
        <div class="end-section">
            <ul class="header_ul">
                <li class="header_li"><a class="li_a" href="{{ route('notifications.list') }}">お知らせ</a></li>
                @if(Auth::check())
                    @if(Auth::user()->isAdmin())
                        <li class="header_li">
                            <a class="li_a" href="{{ route('admin.index') }}">管理画面</a>
                        </li>
                    @endif
                    <li class="header_li">
                        <form method="POST" action="{{ route('logout') }}" class="logout_form">
                            @csrf
                            <button type="submit" class="li_a logout_button">ログアウト</button>
                        </form>
                    </li>
                @else
                    <li class="header_li"><a class="li_a" href="{{ route('login') }}">ログイン</a></li>
                    <li class="header_li"><a class="li_a" href="{{ route('register') }}">会員登録</a></li>
                @endif
            </ul>
        </div>
    </div>
    <div class="products_tub_list">
        <input id="list" type="radio" name="tab_item" checked="">
        <label class="tab_label" for="list">一覧</label>
        <input id="favorite" type="radio" name="tab_item">
        <label class="tab_label" for="favorite">お気に入り</label>
        <input id="category" type="radio" name="tab_item">
        <label class="tab_label" for="category">カテゴリ別</label>
    </div>
</header>

<div id="container">

    {{-- 商品一覧タブ --}}
    <div id="list_content">
        <div class="triple_div_parent">
            @foreach($products as $product)
                <div class="triple_div_child">
                    <a class="product_link" href="{{ route('product.detail', $product->id) }}">
                        <div class="product_list_div">
                            <div class="product_upper">
                                <img src="{{ asset('storage/' . $product->image_path) }}" class="product_img">
                            </div>
                            <div class="product_bottom">
                                <span class="product_name">{{ $product->name }}</span>&nbsp;&nbsp;
                                <span class="product_price">¥{{ number_format($product->price) }}</span>
                            </div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>

    {{-- お気に入りタブ --}}
    <div id="favorite_content">
        @auth
        @if($favorites->isEmpty())
        <p>お気に入り登録されている商品はありません。</p>
        @else
            <div class="triple_div_parent">
                @foreach($favorites as $favorite)
                @php $product = $favorite->product; @endphp
                    <div class="triple_div_child">
                        <div class="product_list_div">
                            <div class="product_upper" style="position: relative;">
                                <a class="product_link" href="{{ route('product.detail', $product->id) }}">
                                    <img src="{{ asset('img/categories/' . $product->category->category_img_path) }}" class="product_img">
                                </a>
                                {{-- 赤い空ハート --}}
                                <span class="fav_icon material-symbols-outlined fav_on" data-product-id="{{ $product->id }}">favorite_border</span>
                            </div>
                            <div class="product_bottom">
                                <span class="product_name">{{ $product->name }}</span>&nbsp;&nbsp;
                                <span class="product_price">¥{{ number_format($product->price) }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    @else
        <p>お気に入り機能はログインするとご利用できます。</p>
    @endauth
    </div>

    {{-- カテゴリ別タブ --}}
    <div id="category_content">
        <div class="triple_div_parent">
            @foreach($categories as $category)
                <div class="triple_div_child">
                    <a class="product_link" href="{{ route('product.category', $category->id) }}">
                        <div class="product_upper">
                            <div class="img_space"></div>
                            <img src="{{ asset('img/categories/' . $category->category_img_path) }}" alt="{{ $category->category }}">
                            <div class="img_space"></div>
                        </div>
                        <div class="product_bottom">
                            <div class="img_space"></div>
                            <span>{{ $category->category }}</span>&nbsp;&nbsp;
                            <div class="img_space"></div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</div>

<script type="text/javascript" src="{{ asset('top.js') }}"></script>
</body>
</html>