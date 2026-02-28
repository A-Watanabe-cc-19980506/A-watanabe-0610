<html>

<head>
    <title>No Name</title>
    <link rel="stylesheet" href="{{ asset('css/top.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
    @csrf

    <header class="top_area">
        <div class="header_list">
            <div class="start-section">
                <a href="{{ route('user.top') }}">
                    <img src="https://work.code-strategy.app/img/laravel_shopping/logo.png" alt="ロゴ画像" class="logo">
                </a>
            </div>

            <div class="center-section"></div>

            <div class="end-section">
                <ul class="header_ul">

                    <li class="header_li">
                        <a class="li_a" href="#">お知らせ</a>
                    </li>

                    @auth
                        <li class="header_li">
                            <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                                @csrf
                                <button type="submit" class="li_a"
                                    style="background:none;border:none;padding:0;">ログアウト</button>
                            </form>
                        </li>
                    @else
                        <li class="header_li">
                            <a class="li_a" href="{{ route('login.form') }}">ログイン</a>
                        </li>
                        <li class="header_li">
                            <a class="li_a" href="{{ route('register') }}">会員登録</a>
                        </li>
                    @endauth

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
        <div id="list_content">
            <div class="triple_div_parent">

                <div class="triple_div_child">
                    <a class="product_link" href="#">
                        <div class="product_list_div">
                            <div class="product_upper">
                                <img src="{{ asset('img/category/books.jpg') }}" class="product_img">
                            </div>
                            <div class="product_bottom">
                                <span class="product_name">サンプル商品1</span>&nbsp;&nbsp;
                                <span class="product_price">¥13,580</span>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="triple_div_child">
                    <a class="product_link" href="#">
                        <div class="product_list_div">
                            <div class="product_upper">
                                <img src="{{ asset('img/category/toys.jpg') }}" class="product_img">
                            </div>
                            <div class="product_bottom">
                                <span class="product_name">サンプル商品2</span>&nbsp;&nbsp;
                                <span class="product_price">¥12</span>
                            </div>
                        </div>
                    </a>
                </div>

            </div>
        </div>

        <!-- お気に入り -->
        <div id="favorite_content">
            お気に入り機能はログインするとご利用できます。
        </div>

        <!-- カテゴリ -->
        <div id="category_content">
            <div class="triple_div_parent">

                <div class="triple_div_child">
                    <a class="product_link" href="#">
                        <div class="product_upper">
                            <img src="{{ asset('img/category/fashion.jpg') }}" class="product_img">
                        </div>
                        <div class="product_bottom">
                            <span>ファッション</span>
                        </div>
                    </a>
                </div>

                <div class="triple_div_child">
                    <a class="product_link" href="#">
                        <div class="product_upper">
                            <img src="{{ asset('img/category/toys.jpg') }}" class="product_img">
                        </div>
                        <div class="product_bottom">
                            <span>ホビー</span>
                        </div>
                    </a>
                </div>

                <div class="triple_div_child">
                    <a class="product_link" href="#">
                        <div class="product_upper">
                            <img src="{{ asset('img/category/books.jpg') }}" class="product_img">
                        </div>
                        <div class="product_bottom">
                            <span>書籍</span>
                        </div>
                    </a>
                </div>

            </div>
        </div>

    </div>

    <script src="{{ asset('js/top.js') }}"></script>
</body>

</html>