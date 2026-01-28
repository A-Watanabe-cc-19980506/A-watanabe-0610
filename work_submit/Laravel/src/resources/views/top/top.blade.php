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
                <a href="{{ route('top') }}"><img
                        src="https://work.code-strategy.app/img/laravel_shopping/logo.png" alt="ロゴ画像"
                        class="logo"></a>
            </div>
            <div class="center-section">
            </div>
            <div class="end-section">


                <ul class="header_ul">
                    <li class="header_li">
                        <a class="li_a" href="{{ route('notification.list') }}">お知らせ</a>
                    </li>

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
                @foreach ($products as $product)
                  
                    <div class="triple_div_child">
                        <a class="product_link" href="{{ route('showDetail', $product->id) }}">
                            <div class="product_list_div">
                                <div class="product_upper">
                                    <img src="{{ asset('storage/' . $product->image_path) }}" class="product_img">
                                </div>
                                <div class="product_bottom">
                                    <span class="product_name overflow">{{ $product->name }}</span>&nbsp;&nbsp;
                                    <span class="product_price">&yen;{{ $product->taxed_price }}</span>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach

            </div>
        </div>

        <!-- お気に入り -->
        <div id="favorite_content">
            @guest
                お気に入り機能はログインするとご利用できます。
            @endguest
            @auth
                <div class="triple_div_parent">
                    @foreach ($favoriteProducts as $product)
                        <div class="triple_div_child">
                            <a class="product_link" href="{{ route('showDetail', $product->id) }}">
                                <div class="product_list_div">
                                    <div class="product_upper">
                                        <img src="{{ asset('storage/' . $product->image_path) }}" class="product_img">
                                    </div>
                                    <div class="product_bottom">
                                        <span class="product_name">{{ $product->name }}</span>&nbsp;&nbsp;
                                        <span class="product_price">&yen;{{ $product->taxed_price }}</span>
                                    </div>
                                </div>
                            </a>
                        </div>
                    @endforeach
                @endauth

            </div>
        </div>
        <!-- カテゴリ -->
        <div id="category_content">

            <div class="triple_div_parent">
                @foreach ($categories as $category)
                    <div class="triple_div_child">
                        <a class="product_link" href="{{ route('top.category', $category->id) }}">
                            <div class="product_upper">
                                <div class="img_space"></div>
                                <img src="{{ asset($category->category_img_path) }}" class="product_img">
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


        <script type="text/javascript" src="https://work.code-strategy.app/JS/laravel/top.js"></script>
</body>

</html>
