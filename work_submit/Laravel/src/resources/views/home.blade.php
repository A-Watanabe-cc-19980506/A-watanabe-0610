<html>
    <head>
        <title>No Name</title>
        <link href="{{ asset('css/home.css') }}" rel="stylesheet">
        <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
    </head>
    <body>
        <header class="top_area">
            <div class="header_list">
                <div class="start-section">
                    <a href="{{ route('home') }}"><img src="{{ asset('img/category/logo.png') }}" alt="ロゴ画像" class="logo"></a>
                </div>
                <div class="center-section"></div>
                <div class="end-section">
                    <ul class="header_ul">
                    @auth {{-- ユーザーがログインしている場合 --}}
                        <li class="header_li"><a class="li_a" href="{{ route('notification.index') }}">お知らせ</a></li>
                        @if(isset($is_admin) && $is_admin)
                            <li class="header_li"><a class="li_a" href="{{ route('admin.index') }}">管理画面</a></li>
                        @endif
                        <li class="logout_li">
                            <form method="POST" action="{{ route('logout') }}" class="inline">
                                @csrf
                                <button type="submit" class="logout-button-style">ログアウト</button>
                            </form>
                        </li>
                    @else {{-- ユーザーがログインしていない場合 --}}
                        <li class="header_li"><a class="li_a" href="{{ route('notification.index') }}">お知らせ</a></li> 
                        <li class="header_li"><a class="li_a" href="{{ route('login') }}">ログイン</a></li>
                        <li class="header_li"><a class="li_a" href="{{ route('register') }}">会員登録</a></li>
                    @endauth
                    </ul>  
                </div>
            </div>
            <div class="products_tub_list">
                <input id="list" type="radio" name="tab_item">
                <label class="tab_label" for="list">一覧</label>
                <input id="favorite" type="radio" name="tab_item">
                <label class="tab_label" for="favorite">お気に入り</label>
                <input id="category" type="radio" name="tab_item">
                <label class="tab_label" for="category">カテゴリ別</label>
            </div>
        </header>

        <div id="container">
        <!-- 一覧 -->
        <div id="list_content">
            @foreach($chunkedProducts as $productGroup)
                <div class="triple_div_parent">
                @foreach($productGroup as $product)
                    <div class="triple_div_child">
                        <a class="product_link" href="{{ route('product.show', $product->id) }}">
                            <div class="product_list_div">
                                <div class="product_upper">
                                    <img src="{{ $product->image_path }}" class="product_img">
                                </div>
                                <div class="product_bottom">
                                    <span class="product_name">{{ mb_strimwidth($product->name, 0, 12, "...") }}</span>&nbsp;&nbsp;
                                    <span class="product_price">&yen;{{ number_format(floor($product->taxed_price)) }}</span>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
                </div>
            @endforeach
        </div>
        <!-- お気に入り -->
        <div id="favorite_content">
                @auth
                    @if($favorites->isEmpty())
                        お気に入り商品はありません。
                    @else
                        @foreach($favorites->chunk(3) as $productGroup)
                            <div class="triple_div_parent">
                                @foreach($productGroup as $product)
                                    <div class="triple_div_child">
                                        <a class="product_link" href="{{ route('product.show', $product->id) }}">
                                            <div class="product_list_div">
                                                <div class="product_upper">
                                                    <img src="{{ $product->image_path }}" class="product_img">
                                                </div>
                                                <div class="product_bottom">
                                                    <span class="product_name">{{ mb_strimwidth($product->name, 0, 12, "...") }}</span>&nbsp;&nbsp;
                                                    <span class="product_price">&yen;{{ number_format(floor($product->taxed_price)) }}</span>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                        @endforeach
                    @endif
                @else
                    お気に入り機能はログインするとご利用できます。
                @endauth
            </div>
        <!-- カテゴリ別 -->
        <div id="category_content">
            <div class="triple_div_parent">
                <!-- カテゴリボタン -->
                <div class="triple_div_child">
                    <a class="product_link" href="{{ route('product.category', 1) }}">
                        <div class="product_list_div">
                            <div class="product_upper">
                                <img src="{{ asset('img/category/fashion.jpg') }}" class="product_img">
                            </div>
                            <div class="product_bottom">
                                <span class="product_name">ファッション</span>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="triple_div_child">
                    <a class="product_link" href="{{ route('product.category', 2) }}">
                        <div class="product_list_div">
                            <div class="product_upper">
                                <img src="{{ asset('img/category/toys.jpg') }}" class="product_img">
                            </div>
                            <div class="product_bottom">
                                <span class="product_name">ホビー</span>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="triple_div_child">
                    <a class="product_link" href="{{ route('product.category', 3) }}">
                        <div class="product_list_div">
                            <div class="product_upper">
                                <img src="{{ asset('img/category/books.jpg') }}" class="product_img">
                            </div>
                            <div class="product_bottom">
                                <span class="product_name">書籍</span>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script type="text/javascript" src="{{ asset('js/home.js') }}"></script>
</body>
</html>