<!DOCTYPE html>
<html>
    <head>
        <title>No Name</title>
        <link rel="stylesheet" href="{{ asset('css/home.css') }}">
        <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
    </head>
    <body>
        <header class="top_area">
            <div class="header_list">
                <div class="start-section">
                    <a href="#">
                        <img src="{{ asset('img/logo.png') }}" alf="ロゴ画像" class="logo">
                    </a>
                </div>
                <div class="center-section"> </div>
                <div class="end-section">
                    <ul class="header_ul">
                        <li class="header_li">
                            <a class="li_a" href="">お知らせ</a>
                        </li>
                        @guest
                            <li class="header_li">
                                <a class="li_a" href="{{ route('login') }}">ログイン</a>
                            </li>
                            <li class="header_li">
                                <a class="li_a" href="{{ route('sign-up.showSignupForm') }}">会員登録</a>
                            </li>
                        @endguest

                        @auth
                            @if(Auth::user()->role === \App\Models\User::ROLE_ADMIN)
                                <li class="header_li">
                                    <a class="li_a" href="{{ url('/admin') }}">管理画面</a>
                                </li>
                            @endif
                            <li class="header_li">
                                <a class="li_a" href="{{ route('logout') }}"
                                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">ログアウト</a>
                                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                    @csrf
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
            <div id="list_content" style="display: block;">
                <div class="triple_div_parent">
                    <div class="triple_div_child" style>
                        <a class="product_link" href="">
                            <div class="product_list_div">
                                <div class="product_upper">
                                    <img src="{{ asset('img/category/fashion.jpg') }}" class="product_img">
                                </div>
                                <div class="product_bottom">
                                    <span class="product_name">aaaaaaaaa…</span>
                                        "&nbsp;&nbsp; "
                                    <span class="product_price">¥122</span>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="triple_div_child" style>
                        <a class="product_link" href="">
                            <div class="product_list_div">
                                <div class="product_upper">
                                    <img src="{{ asset('img/category/toys.jpg') }}" class="product_img">
                                </div>
                                <div class="product_bottom">
                                    <span class="product_name">1</span>
                                        "&nbsp;&nbsp; "
                                    <span class="product_price">¥12</span>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="triple_div_child" style>
                        <a class="product_link" href="">
                            <div class="product_list_div">
                                <div class="product_upper">
                                    <img src="{{ asset('img/category/books.jpg') }}" class="product_img">
                                </div>
                                <div class="product_bottom">
                                    <span class="product_name">aaaa</span>
                                        "&nbsp;&nbsp; "
                                    <span class="product_price">¥1,222</span>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
                <div class="triple_div_parent">
                    <div class="triple_div_child" style>
                        <a class="product_link" href="">
                            <div class="product_list_div">
                                <div class="product_upper">
                                    <img src="" class="product_img">
                                </div>
                                <div class="product_bottom">
                                    <span class="product_name">ネクタイ</span>
                                    "&nbsp;&nbsp; "
                                    <span class="product_price">¥880</span>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
            <!-- お気に入り -->
            <div id="favorite_content" style="display: none;">
                お気に入り機能はログインするとご利用できます。 </div>
            <!-- カテゴリー -->
            <div id="category_content" style="display: block;">
                <div class="triple_div_parent">
                    <div class="triple_div_child">
                        <a class="product_link" href="">
                            <div class="product_upper">
                                <div class="img_space"></div>
                                <img src="{{ asset('img/category/fashion.jpg') }}" class="product_img">
                                <div class="img_space"></div>
                            </div>
                            <div class="product_bottom">
                                <div class="img_space"></div>
                                <span>ファッション</span>
                                "&nbsp;&nbsp; "
                                <div class="img_space"></div>
                            </div>
                        </a>
                    </div>
                    <div class="triple_div_parent">
                    <div class="triple_div_child">
                        <a class="product_link" href="">
                            <div class="product_upper">
                                <div class="img_space"></div>
                                <img src="{{ asset('img/category/toys.jpg') }}" class="product_img">
                                <div class="img_space"></div>
                            </div>
                            <div class="product_bottom">
                                <div class="img_space"></div>
                                <span>ホビー</span>
                                "&nbsp;&nbsp; "
                                <div class="img_space"></div>
                            </div>
                        </a>
                    </div>
                    <div class="triple_div_parent">
                    <div class="triple_div_child">
                        <a class="product_link" href="">
                            <div class="product_upper">
                                <div class="img_space"></div>
                                <img src="{{ asset('img/category/booksS.jpg') }}" class="product_img">
                                <div class="img_space"></div>
                            </div>
                            <div class="product_bottom">
                                <div class="img_space"></div>
                                <span>書籍</span>
                                "&nbsp;&nbsp; "
                                <div class="img_space"></div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>