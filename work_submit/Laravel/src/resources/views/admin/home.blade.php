<html>
    <head>
        <meta charset="UTF-8">
        <title>No Name</title>
        <link rel="stylesheet" href="{{ asset('css/home.css') }}">
        <meta name="viewport" content="width=device-width, initial-scale=1.0 minimum-scale=1.0">
    </head>
    <body>
       <header class="top_area">
        <div class="header_list">
            <div class="start-section">
                <a href="{{ route('home') }}">
                    <img src="{{ asset('img/category/logo.png') }}" alt="ロゴ画像" class="logo">
                </a>
            </div>
            <div class="center-section"></div>
            <div class="end-section">
                <ul class="header_ul">
                    @auth
                        @if(Auth::user()->is_admin)
                            <!-- 管理者 -->
                              <li class="header_li">
                                <a class="li_a" href="{{ route('admin.notice.index') }}">お知らせ</a>
                            </li>
                            <li class="header_li">
                                <a class="li_a" href="{{ route('admin.index') }}">管理画面</a>
                            </li>
                        @else
                            <!-- 一般 -->
                            <li class="header_li">
                                <a class="li_a" href="{{ route('notice.user.index') }}">お知らせ</a>
                            </li>
                        @endif
                        <!-- ログアウト-->
                        <li class="header_li">
                            <form method="post" action="{{ route('logout') }}" style="display:inline;">
                                @csrf
                                <button type="submit" class="li_a" style="background:none; border:none; cursor:pointer;">ログアウト</button>
                            </form>
                        </li>
                    @endauth
                    @guest
                        <li class="header_li">
                            <a class="li_a" href="{{ route('notice.user.index') }}">お知らせ</a>
                        </li>
                        <li class="header_li">
                            <a class="li_a" href="{{ route('login') }}">ログイン</a>
                        </li>
                        <li class="header_li">
                            <a class="li_a" href="{{ route('register') }}">会員登録</a>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
        <div class="products_tub_list">
            <input id="list" type="radio" name="tab_item" checked>
            <label class="tab_label" for="list">一覧</label>
            <input id="favorite" type="radio" name="tab_item">
            <label class="tab_label" for="favorite">お気に入り</label>
            <input id="category" type="radio" name="tab_item">
            <label class="tab_label" for="category">カテゴリ別</label>
        </div>
       </header>
       <div id="container">
        <div id="list_content" style="display: block;">
            <div class="triple_div_parent">
                @foreach($products as $product)
                <div class="triple_div_child">
                    <a class="product_link" href="{{ route('admin.product.detail', $product->id) }}">
                        <div class="product_list_div">
                            <div class="product_upper">
                                @if($product->image_path)
                            <img src="{{ asset($product->image_path) }}" class="product_img">
                                 @endif
                            </div>
                            <div class="product_bottom">
                                <span class="product_name">{{ $product->name }}</span>
                                <span class="product_price">¥{{ number_format($product->price) }}</span>
                            </div>
                        </div>
                    </a>
                </div>
                @endforeach
            </div>
        </div>
        <div id="favorite_content" style="display: none;">
        </div>
        <div id="category_content" style="display: none;">
            <div class="triple_div_parent">
                @foreach($categories as $category)
                    <div class="triple_div_child">
                        <a class="product_link" href="{{ route('product.category', $category->id) }}">
                            <div class="product_upper">
                                <div class="img_space"></div>
                                <img src="{{ asset($category->category_img_path) }}" alt="商品画像" class="product_img">
                                <div class="img_space"></div>
                            </div>
                            <div class="product_bottom">
                                <div class="img_space"></div>
                                <span>{{ $category->category }}</span>
                                <div class="img_space"></div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
       <script src="{{ asset('js/home.js') }}"></script>
</body>
</html>
