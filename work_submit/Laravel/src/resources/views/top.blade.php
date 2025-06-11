<html>

<head>
    <title>No Name</title>
    <link rel="stylesheet" href="{{ asset('css/top.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
    <header class="top_area">
        <div class="header_list">
            <div class="start-section">
                <a href="{{ Route('top') }}"><img src="img/logo.png" alt="ロゴ画像" class="logo"></a>
            </div>
            <div class="center-section">
            </div>
            <div class="end-section">
                <ul class="header_ul">
                    <li class="header_li"><a class="li_a" href="{{ Route('top_notice') }}">お知らせ</a></li>
                    @if (!Gate::denies('access-admin'))
                        <li class="header_li"><a class="li_a" href="{{ Route('admin.index') }}">管理画面</a></li>
                    @endif
                    @if(Auth::check())
                        <li class="header_li"><a class="li_a" href="{{ URL('logout') }}">ログアウト</a></li>
                    @else
                        <li class="header_li"><a class="li_a" href="{{ Route('login.form')}}">ログイン</a></li>
                        <li class="header_li"><a class="li_a" href="{{ URL('register') }}">会員登録</a></li>
                    @endif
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
        <!-- 一覧 -->
        <div id="list_content" style="display: block;">
            @foreach ($products->chunk(3) as $productChunk)
                <div class="triple_div_parent">
                    @foreach ($productChunk as $product)
                        <div class="triple_div_child" style="">
                            <a class="product_link" href="{{ Route('Top_product_detail', $product->id)}}">
                                <div class="product_list_div">
                                    <div class="product_upper">
                                        <img src="{{ asset('storage/' . $product->image_path) }}" class="product_img">
                                    </div>
                                    <div class="product_bottom">
                                        <span class="product_name">{{ $product->name }}</span>&nbsp;&nbsp;
                                        <span>
                                            <div id="product_price{{ $product->id }}">
                                                ¥{{ number_format($product->getTaxedPriceAttribute()) }}
                                            </div>
                                        </span>
                                    </div>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
            @endforeach
        </div>

        <!-- お気に入り -->
        <div id="favorite_content" style="display: none;">
            @foreach (collect($favorites)->chunk(3) as $favoritChunk)
                <div class="triple_div_parent">
                    @foreach ($favoritChunk as $favorit)
                        <div class="triple_div_child">
                            <a class="product_link" href="{{ route('Top_product_detail', ['product' => $favorit->id]) }}">
                                <div class="product_upper">
                                    <div class="img_space"></div>
                                    <img src="{{ asset('storage/' . $favorit->image_path) }}" class="product_img">
                                    <div class="img_space"></div>
                                </div>
                                <div class="product_bottom">
                                    <div class="img_space"></div>
                                    <span class="product_name">{{ $favorit->name }}</span>&nbsp;&nbsp;
                                    <span class="product_price{{ $favorit->id }}">
                                        ¥{{ number_format($favorit->getTaxedPriceAttribute()) }}
                                    </span>
                                    <div class="img_space"></div>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
            @endforeach
            @if(!Auth::check())
                お気に入り機能はログインするとご利用できます。
            @endif
        </div>
        <!-- カテゴリ -->
        <div id="category_content" style="display: none;">
            <div class="triple_div_parent">
                <div class="triple_div_child">
                    <a class="product_link" href="{{ Route('Top_product_category', 1) }}">
                        <div class="product_upper">
                            <div class="img_space"></div>
                            <img src=" img/category/toys.jpg" class="product_img">
                            <div class="img_space"></div>
                        </div>
                        <div class="product_bottom">
                            <div class="img_space"></div>
                            <span>ファッション</span>&nbsp;&nbsp;
                            <div class="img_space"></div>
                        </div>
                    </a>
                </div>
                <div class="triple_div_child">
                    <a class="product_link" href="{{ Route('Top_product_category', 2) }}">
                        <div class="product_upper">
                            <div class="img_space"></div>
                            <img src="img/category/fashion.jpg" class="product_img">
                            <div class="img_space"></div>
                        </div>
                        <div class="product_bottom">
                            <div class="img_space"></div>
                            <span>ホビー</span>&nbsp;&nbsp;
                            <div class="img_space"></div>
                        </div>
                    </a>
                </div>
                <div class="triple_div_child">
                    <a class="product_link" href="{{ Route('Top_product_category', 3) }}">
                        <div class="product_upper">
                            <div class="img_space"></div>
                            <img src="img/category/books.jpg" class="product_img">
                            <div class="img_space"></div>
                        </div>
                        <div class="product_bottom">
                            <div class="img_space"></div>
                            <span>書籍</span>&nbsp;&nbsp;
                            <div class="img_space"></div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <script type="text/javascript" src="{{ asset('js/top.js') }}"></script>

</body>

</html>