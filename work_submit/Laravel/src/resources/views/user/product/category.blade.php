<html>
    <head>
        <title>No Name</title>
        <link rel="stylesheet" href="{{ asset('css/user/top.css') }}">
        <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
    </head>
    <body>
        <header class="top" style="height: 3rem;">
            <div class="header_list" style="padding-top: 8px;">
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
        </header>
        <main>
            <div class="container">
                <!-- カテゴリ別商品一覧 -->
                    <h1 style="text-align:center;">{{ $categories['category'] }}</h1>
                        <div class="product_line">
                            @foreach($products as $product)
                                <div class="product_id">
                                    <a href="{{ route('product.detail' , $product['id']) }}" class="product_link">
                                        <div class="category_box">
                                            <img src="{{ asset($product['image_path']) }}" class="category_img">
                                        </div>
                                        <div class="category_text">
                                            <span class="product_name">{{ $product['name'] }}</span>
                                            <span class="product_price">¥{{ number_format($product['taxed_price']) }}</span>
                                        </div>
                                    </a>
                                </div>
                            @endforeach
                        </div>
            </div>
        </main>
    </body>
</html>