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
                            <a class="li_a" href="{{ route('logout') }}">お知らせ</a>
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
                            <a class="li_a" href="">お知らせ</a>
                        </li>
                        <li>
                            <a class="li_a" href="{{ route('logout') }}">ログアウト</a>
                        </li>
                        @endcan
                        @guest
                        <li>
                            <a class="li_a" href="">お知らせ</a>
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
                <input id="list" type="radio" name="tab_item" checked>
                <label class="tab_label" for="list">一覧</label>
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
                                        <img src="{{ asset($product['image_path']) }}" class="product_img">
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
                <div id="favorite_list">
                </div>
                <!-- カテゴリ別 -->
                <div id="category_list">
                    <div class="product_line">
                        @foreach($categories as $category)
                            <div class="product_id">
                                <a href="{{ route('category' , $category['id']) }}" class="product_link">
                                    <div class="category_box">
                                        <img src="{{ asset($category['category_img_path']) }}" class="product_img">
                                    </div>
                                    <div class="category_text">
                                        <span>{{ $category['category'] }}</span>
                                    </div>
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>>
            </div>
        </main>
    </body>
</html>