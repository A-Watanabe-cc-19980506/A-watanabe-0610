<!-- resources/views/user/top.blade.php -->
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
                    <a href="{{ route('top') }}">
                        <img src="{{ asset('img/logo.jpg') }}" alt="ロゴ画像" class="logo">
                    </a>
                </div>
                <div class="center-section">
                </div>
                <div class="end-section">
                    <ul class="header_ul">
                        <li class="header_li">
                            <a class="li_a" href=" ">お知らせ</a>
                        </li>
                        @if (Auth::check())
                            {{-- ログインしているとき --}}
                            <li class="header_li">
                                <form method="POST" action="{{ route('logout') }}" id="logout-form">
                                    @csrf
                                    <a class="li_a" href="#" 
                                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        ログアウト
                                    </a>
                                </form>
                            </li>
                        @else
                            {{-- ログインしていないとき --}}
                            <li class="header_li"><a class="li_a" href="{{ route('login.show') }}">ログイン</a></li>
                            <li class="header_li"><a class="li_a" href="{{ route('register.show') }}">会員登録</a></li>
                        @endif
                    </ul>  
                </div>
            </div>
    <!-- ここから下、実装１では見本をもとにレイアウト作成 -->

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
                        <a class="product_link" href=" ">
                            <div class="product_list_div">
                                <div class="product_upper">
                                    <img src=" " class="product_img">
                                </div>
                                <div class="product_bottom">
                                    <span class="product_name">あ</span>&nbsp;&nbsp;
                                    <span class="product_price">&yen;2,916</span>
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
                        <a class="product_link" href=" ">
                            <div class="product_upper">
                                <div class="img_space"></div>
                                <img src=" " class="product_img">
                                <div class="img_space"></div>
                            </div>
                            <div class="product_bottom">
                                <div class="img_space"></div>
                                <span>ファッション</span>&nbsp;&nbsp;
                                <div class="img_space"></div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <script type="text/javascript" src=" "></script>
    </body>
</html>
