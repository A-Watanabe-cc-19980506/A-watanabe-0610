<html>
    <head>
        <link rel="stylesheet" href="{{ asset('css/top.css') }}">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>No Name</title>
    </head>
    <body>
        <header class="top_area">
            @auth
                @if(Auth::user()->role === 1)
                    <div class="header_list">
                        <div class="start_section">
                            <a href="{{ route('user.top') }}"><img src="{{ asset('img/logo/logo.jpg') }}" class="logo"></a>
                        </div>
                        <div class="center_section"></div>
                        <div class="end_section">
                            <ul class="header_ul">
                                <li class="header_link"><a class="link_text" href="{{ route('user.notification.list') }}">お知らせ</a></li>
                                <li class="header_link"><a class="link_text" href="{{ route('admin.top') }}">管理画面</a></li>
                                <li class="header_link">
                                    <a class="link_text_logout" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">ログアウト</a>
                                    <form id="logout-form" action="{{ route('auth.logout') }}" method="POST" style="display: none;">
                                        @csrf
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </div>
                @else
                    <div class="header_list">
                        <div class="start_section">
                            <a href="{{ route('user.top') }}"><img src="{{ asset('img/logo/logo.jpg') }}" class="logo"></a>
                        </div>
                        <div class="center_section"></div>
                        <div class="end_section">
                            <ul class="header_ul">
                                <li class="header_link"><a class="link_text" href="{{ route('user.notification.list') }}">お知らせ</a></li>
                                <li class="header_link">
                                    <a class="link_text_logout" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">ログアウト</a>
                                    <form id="logout-form" action="{{ route('auth.logout') }}" method="POST" style="display: none;">
                                        @csrf
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </div>
                @endif
            @endauth
            @guest
                <div class="header_list">
                    <div class="start_section">
                        <a href="{{ route('user.top') }}"><img src="{{ asset('img/logo/logo.jpg') }}" class="logo"></a>
                    </div>
                    <div class="center_section"></div>
                    <div class="end_section">
                        <ul class="header_ul">
                            <li class="header_link"><a class="link_text" href="{{ route('user.notification.list') }}">お知らせ</a></li>
                            <li class="header_link"><a class="link_text" href="{{ route('auth.login') }}">ログイン</a></li>
                            <li class="header_link"><a class="link_text" href="{{ route('auth.register') }}">会員登録</a></li>
                        </ul>
                    </div>
                </div>
            @endguest
            <div class="products_tub_list">
                <input id="list" type="radio" name="radio" class="tab_item" checked>
                <label class="tab_label" for="list">一覧</label>
                <input id="favorite" type="radio" name="radio" class="tab_item">
                <label class="tab_label" for="favorite">お気に入り</label>
                <input id="category" type="radio" name="radio" class="tab_item">
                <label class="tab_label" for="category">カテゴリ別</label>
            </div>
        </header>
        <div class="container">
            <div id="list_content" class="content">
                <div class="triple_div_parent">
                    @foreach ($product_list as $product)
                        <div class="triple_div_child">
                            <a href="{{ route('user.product.detail',['id'=>$product->id]) }}" class="product_link">
                                <div class="product_list_div">
                                    <div class="product_upper">
                                        <img src="{{ asset('storage/' . $product->image_path) }}" class="product_img" alt="{{ $product->name }}">
                                    </div>
                                    <div class="product_bottom">
                                        <span class="product_name">{{ Str::limit($product->name, 9,'…') }}</span>
                                        <span class="product_price">&nbsp;&nbsp;¥{{ number_format($product->taxed_price)}}</span>
                                    </div>
                                </div>
                            </a>
                        </div>
                    @endforeach    
                </div>
            </div>
            <div id="favorite_content" class="content">
                @auth
                    <div class="triple_div_parent">
                        @foreach ($favorite_list as $favorite)
                            @if ($favorite->product)
                                <div class="triple_div_child">
                                    <a href="{{ route('user.product.detail', ['id' => $favorite->product_id]) }}" class="product_link">
                                        <div class="category_list_div">
                                            <div class="product_upper">
                                                <img src="{{ asset('storage/' . $favorite->product->image_path) }}" class="product_img" alt="{{ $favorite->product->name }}">
                                            </div>
                                            <div class="product_bottom">
                                                <span class="product_name">{{ Str::limit($favorite->product->name, 9,'…') }}</span>
                                                <span class="product_price">&nbsp;&nbsp;¥{{ number_format($favorite->product->taxed_price) }}</span>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            @else
                                <div class="triple_div_child"></div>
                            @endif
                        @endforeach
                    </div>
                @endauth
                @guest
                    お気に入り機能はログインするとご利用できます。
                @endguest
            </div>
            <div id="category_content" class="content">
                <div class="triple_div_parent">
                    @foreach ($category_list as $category)
                        <div class="triple_div_child">
                            <a href="{{ route('user.category.detail',['id'=>$category->id]) }}" class="product_link">
                                <div class="category_list_div">
                                    <div class="product_upper">
                                        <img src="{{ asset('img/category/' . $category->category_img_path) }}" class="product_img" alt="{{ $category->name }}">
                                        <div></div>
                                    </div>
                                    <div class="product_bottom">
                                        <span class="product_name">{{ $category->category }}</span>
                                    </div>
                                </div>
                            </a>
                        </div>
                    @endforeach    
                </div>
            </div>
        </div>
        <script src="{{ asset('/js/top.js') }}"></script>
    </body>
</html>
