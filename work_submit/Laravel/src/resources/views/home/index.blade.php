<!DOCTYPE html>
<html lang="ja">
<head>
    <title>ユーザートップ</title>
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
    <meta name="viewport">
</head>
<body>
<header class="top_area">
    <div class="header_list">

        {{--ロゴ--}}
        <div class="start-section">
            <a href="{{ route('home.index') }}">
                <img src="{{ asset('img/category/logo.png') }}" alt="ロゴ画像" class="logo">
            </a>
        </div>

        <div class="center-section"></div>

        {{--右--}}
        <div class="end-section">
            <ul class="header_ul">
                <li class="header_li">
                    <a class="li_a" href="{{ route('home.notifications.list') }}">お知らせ</a>
                </li>
                @auth
                   @if (auth()->user()->email === 'admin000@sample.com')
                      <li class="header_li">
                        <a class="li_a" href="{{ route('admin.index') }}">管理画面</a>
                      </li>
                   @endif

                    <li class= "header_li">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="li_a" id="logout_btn">ログアウト</button>
                        </form>
                    </li>
                @else
                    <li class="header_li">
                        <a class="li_a" href="{{ route('login') }}">ログイン</a>
                    </li>
                    <li class="header_li">
                        <a class="li_a" href="{{ route('register.index') }}">会員登録</a>
                    </li>
                @endauth
            </ul>
        </div>
    </div>

    <div class="products_tub_list">
        <input id="list" type="radio" name="tab_item" checked>
        <label class="tab_label select_button" for="list">一覧</label>

        <input id="favorite" type="radio" name="tab_item">
        <label class="tab_label select_button" for="favorite">お気に入り</label>

        <input id="category" type="radio" name="tab_item">
        <label class="tab_label select_button" for="category">カテゴリ別</label>
    </div>
</header>
    <div id="container">

    {{-- 一覧 --}}
    <div id="list_content" class="slider_div">
    <div class="triple_div_parent">
        @foreach ($products as $product)
            <div class="triple_div_child">
                <a class="product_link" href="{{ route('home.products.show', $product) }}">
                    <div class="product_list_div">
                        <div class="product_upper">
                            <img src="{{ asset('storage/' . $product->image_path) }}" 
                             class="product_img">
                        </div>
                        <div class="product_bottom">
                            <span class="product_text">{{ $product->name }} ￥{{ number_format($product->price) }}</span>
                        </div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>
    </div>

    {{-- お気に入り --}}
    <div id="favorite_content" class="slider_div slider_div_hide">
        @auth
        <div class="triple_div_parent">
            @foreach ($favoriteProducts as $product)
                <div class="triple_div_child favorite_item">
                  <a class="product_link" href="{{ route('home.products.show', $product->id) }}">
                    <div class="product_list_div">
                        <div class="product_upper">
                            <img src="{{ asset('storage/' . $product->image_path) }}" 
                             class="product_img">
                        </div>
                        <div class="product_bottom">
                            <span class="product_text">{{ $product->name }} ￥{{ number_format($product->price) }}</span>
                        </div>
                    </div>
                  </a>
                </div>
            @endforeach
        </div>
        @endauth
    </div>

    {{-- カテゴリ --}}
    <div id="category_content" class="slider_div slider_div_hide">
    <div class="triple_div_parent">
        @foreach ($categories as $category)
            <div class="triple_div_child category_card">
                <a class="product_link_category" href="{{ route('categories.show', $category) }}">
                    <div class="product_upper category_upper">
                        <img src="{{ asset('img/category/' . $category->category_img_path) }}" 
                        class="category_img" 
                        alt="{{ $category->category }}">
                    </div>
                    <div class="category_bottom">
                        <span>{{ $category->category }}</span>
                    </div>
                </a>
            </div>
        @endforeach
    </div>
    </div>
</div>
    <script type="text/javascript" src="{{ asset('js/home_top.js') }}"></script>
</body>
</html>