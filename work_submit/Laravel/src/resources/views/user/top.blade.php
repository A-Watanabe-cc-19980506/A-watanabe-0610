<html>
    <head>
        <title>No Name</title>
        <link rel="stylesheet" href="{{ asset('css/user/top.css') }}">
        <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
    </head>
    <body>
        <header class="top">
            <div class="header_list">
                <div class="header_logo">
                    <a href="{{ route('top') }}">
                        <img src="{{ asset('img/logo.png') }}" alt="トップロゴ" class="logo">
                    </a>
                </div>
                <div class="center_space"></div>
                <div class="header_menu">
                    <ul class="menu_ul">
                        @can('admin')
                        <li>
                            <a class="li_a" href="{{ route('notification') }}">お知らせ</a>
                        </li>
                        <li>
                            <a class="li_a" href="{{ route('admin.index') }}">管理画面</a>
                        </li>
                        <li>
                            <a class="li_a" href="{{ route('logout') }}">ログアウト</a>
                        </li>
                        @endcan
                        @can('user')
                        <li>
                            <a class="li_a" href="{{ route('notification') }}">お知らせ</a>
                        </li>
                        <li>
                            <a class="li_a" href="{{ route('logout') }}">ログアウト</a>
                        </li>
                        @endcan
                        @guest
                        <li>
                            <a class="li_a" href="{{ route('notification') }}">お知らせ</a>
                        </li>
                        <li>
                            <a class="li_a" href="{{ route('login') }}">ログイン</a>
                        </li>
                        <li>
                            <a class="li_a" href="{{ route('registration') }}">会員登録</a>
                        </li>
                        @endguest
                    </ul>
                </div>
            </div>
            <div class="product_tab">
                <input id="product" type="radio" name="tab_item" checked>
                <label class="tab_label" for="product">一覧</label>
                <input id="favorite" type="radio" name="tab_item">
                <label class="tab_label" for="favorite">お気に入り</label>
                <input id="category" type="radio" name="tab_item">
                <label class="tab_label" for="category">カテゴリ別</label>
            </div>
        </header>
        <main>
            <div class="container">
                <!-- 一覧 -->
                <div id="product_list">
                    <div class="product_line">
                        @foreach($products as $product)
                            <div class="product_id">
                                <a href="{{ route('product.detail' , $product['id']) }}" class="product_link">
                                    <div class="product_main">
                                        <div class="product_box">
                                            <img src="{{ asset($product['image_path']) }}" class="product_img">
                                        </div>
                                    </div>
                                    <div class="product_text">
                                        <span class="product_name">{{ $product['name'] }}</span>
                                        <span class="product_price">¥{{ number_format($product['taxed_price']) }}</span>
                                    </div>
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
                <!-- お気に入り -->
                <div class="hide" id="favorite_list">
                @canany(['user','admin'])
                @empty($favorites)
                    <span>
                        お気に入り登録されている商品はありません。
                    </span>
                @else
                    <div class="product_line">
                        @foreach($favorites as $favorite)
                            <div class="product_id">
                                <a href="{{ route('product.detail' , $favorite['id']) }}" class="product_link">
                                    <div class="product_box">
                                        <img src="{{ asset($favorite['image_path']) }}" class="product_img">
                                    </div>
                                    <div class="product_text">
                                        <span class="product_name">{{ $favorite['name'] }}</span>
                                        <span class="product_price">¥{{ number_format($favorite['taxed_price']) }}</span>
                                    </div>
                                </a>
                            </div>
                        @endforeach
                    </div>
                @endempty
                @endcanany
                @guest
                    <span>
                        お気に入り機能はログインするとご利用できます。
                    </span>
                @endguest
                </div>
                <!-- カテゴリ別 -->
                <div class="hide" id="category_list">
                    <div class="product_line">
                        @foreach($categories as $category)
                            <div class="product_id">
                                <a href="{{ route('category' , $category['id']) }}" class="product_link">
                                    <div class="product_main">
                                        <div class="product_box">
                                            <img src="{{ asset($category['category_img_path']) }}" class="product_img">
                                        </div>
                                    </div>
                                    <div class="product_text">
                                        <span>{{ $category['category'] }}</span>
                                    </div>
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </main>
        <script src="{{ asset('/js/top.js') }}"></script>
    </body>
</html>