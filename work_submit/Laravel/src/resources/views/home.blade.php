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
                            <a class="li_a" href="{{ route('notifications.index') }}">お知らせ</a>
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
                <label class="tab_label" for="category">カテゴリ別</labesl>
            </div>
        </header>
        <div id="container">
            <!-- 一覧 -->
                <div class="tab_content active" id="list_content">
                    <div class="triple_div_parent">
                        @foreach($products as $product)
                        <div class="triple_div_child" style>
                            <a class="product_link" href="{{ route('products.show', $product->id) }}">
                                <div class="product_list_div">
                                    <div class="product_upper">
                                        <img src="{{ asset('storage/' . $product->image_path) }}" class="product_img">
                                    </div>
                                    <div class="product_bottom">
                                        <span class="product_name">{{ $product->name }}</span>
                                        <span class="product_price">&yen;{{ $product->taxed_price }}</span>
                                    </div>
                                </div>
                            </a>
                        </div>
                        @endforeach
                    </div>
                </div>
            <!-- お気に入り -->
            <div class="tab_content" id="favorite_content">
                @guest
                お気に入り機能はログインするとご利用できます。 
                @endguest

                @auth  
                <div class="triple_div_parent">
                    @foreach ($favorites as $favorite)
                    <div class="triple_div_child">
                        <a class="product_link" href="{{ route('products.show', $favorite->product->id) }}">
                            <div class="product_upper">
                                <div class="img_space"></div>
                                <img src="{{ asset('storage/' . $favorite->product->image_path) }}" class="product_img">
                                <div class="img_space"></div>
                            </div>
                            <div class="product_bottom">
                                <div class="img_space"></div>
                                <span class="product_name">{{ $favorite->product->name }}</span>&nbsp;&nbsp;
                                <span class="product_price">&yen;{{ $favorite->product->taxed_price }}</span>
                                <div class="img_space"></div>
                            </div>
                        </a>
                    </div>
                    @endforeach
                </div>
                @endauth
            </div>
            <!-- カテゴリー -->
            <div class="tab_content" id="category_content">
                <div class="triple_div_parent">
                    <div class="triple_div_child">
                        <a class="product_link" href="/categories/1">
                            <div class="product_upper">
                                <div class="img_space"></div>
                                <img src="{{ asset('img/category/fashion.jpg') }}" class="product_img">
                                <div class="img_space"></div>
                            </div>
                            <div class="product_bottom">
                                <div class="img_space"></div>
                                <span>ファッション</span>
                                <div class="img_space"></div>
                            </div>
                        </a>
                    </div>
                    <div class="triple_div_child">
                        <a class="product_link" href="/categories/2">
                            <div class="product_upper">
                                <div class="img_space"></div>
                                <img src="{{ asset('img/category/toys.jpg') }}" class="product_img">
                                <div class="img_space"></div>
                            </div>
                            <div class="product_bottom">
                                <div class="img_space"></div>
                                <span>ホビー</span>
                                <div class="img_space"></div>
                            </div>
                        </a>
                    </div>
                    <div class="triple_div_child">
                        <a class="product_link" href="/categories/3">
                            <div class="product_upper">
                                <div class="img_space"></div>
                                <img src="{{ asset('img/category/books.jpg') }}" class="product_img">
                                <div class="img_space"></div>
                            </div>
                            <div class="product_bottom">
                                <div class="img_space"></div>
                                <span>書籍</span>
                                <div class="img_space"></div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </body>
    <script src="{{ asset('js/home.js') }}"></script>
</html>