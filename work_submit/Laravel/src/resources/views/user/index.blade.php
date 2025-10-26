<html>

<head>
    <title>No Name</title>
    <link rel="stylesheet" href="{{ asset('css/top.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
    @php
        $nameLimit = 8; // 商品名の最大表示文字数
    @endphp
    <header class="top_area">
        <div class="header_list">
            <div class="start-section">
                <a href="{{ route('user.index') }}">
                    <img src="{{ asset('img/laravel_shopping/logo.png') }}" alt="ロゴ画像" class="logo">
                </a>
            </div>
            <div class="center-section"></div>
            <div class="end-section">
                <ul class="header_ul">
                    <li class="header_li">
                        <a class="li_a" href="{{ route('user.notifications.index') }}">お知らせ</a>
                    </li>
                    @auth
                        {{-- ログインしているユーザー向けのメニュー --}}
                        @can('admin')
                            {{-- 管理ユーザーにのみ表示するメニュー --}}
                            <li class="header_li">
                                <a class="li_a" href="{{ route('admin.index') }}">管理画面</a>
                            </li>
                        @endcan
                        <li class="header_li">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit">ログアウト</button>
                            </form>
                        </li>
                    @endauth

                    @guest
                        {{-- ログインしていないユーザー向けのメニュー --}}
                        <li class="header_li">
                            <a class="li_a" href="{{ route('login.form') }}">ログイン</a>
                        </li>
                        <li class="header_li">
                            <a class="li_a" href="{{ route('register.form') }}">会員登録</a>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
        <div class="products_tub_list">
            <input id="list" type="radio" name="tab_item" checked="">
            <label class="tab_label" for="list" data-target="list_content">一覧</label>
            <input id="favorite" type="radio" name="tab_item">
            <label class="tab_label" for="favorite" data-target="favorite_content">お気に入り</label>
            <input id="category" type="radio" name="tab_item">
            <label class="tab_label" for="category" data-target="category_content">カテゴリ別</label>
        </div>
    </header>
    <div id="container" class="top_container">
        <!-- 一覧 -->
        <div id="list_content">
            @foreach ($products as $product)
                {{-- 3件ごとに親のdivを開始 --}}
                @if ($loop->index % 3 === 0)
                    <div class="triple_div_parent">
                @endif
                        <div class="triple_div_child">
                            <a class="product_link" href="{{ route('user.products.show', $product) }}">
                                <div class="product_list_div">
                                    <div class="product_upper">
                                        <img src="{{ Storage::url($product->image_path) }}" alt="{{ $product->name }}" class="product_img">
                                    </div>
                                    <div class="product_bottom">
                                        <span class="product_name">{{ \Illuminate\Support\Str::limit($product->name, $nameLimit, '…') }}</span>&nbsp;&nbsp;
                                        <span class="product_price">¥{{ number_format($product->taxed_price) }}</span>
                                    </div>
                                </div>
                            </a>
                        </div>
                    {{-- 3件ごと、または最後の要素で閉じる --}}
                @if ($loop->iteration % 3 === 0 || $loop->last)
                    </div>
                @endif
            @endforeach
        </div>

        <!-- お気に入り -->
        <div id="favorite_content" class="hidden">
            {{-- 未ログイン時 お気に入り一覧は非表示 --}}
            @guest
                <p>お気に入り機能はログインするとご利用できます。</p>
            @endguest

            {{-- ログイン時 お気に入り登録商品がある場合 --}}
            @foreach ($favoriteProducts as $favoriteProduct)
                {{-- 3件ごとに親のdivを開始 --}}
                @if ($loop->index % 3 === 0)
                    <div class="triple_div_parent">
                @endif
                        <div class="triple_div_child">
                            <a class="product_link" href="{{ route('user.products.show', $favoriteProduct) }}">
                                <div class="product_upper">
                                    <img src="{{ Storage::url($favoriteProduct->image_path) }}" alt="{{ $favoriteProduct->name }}" class="product_img">
                                </div>
                                <div class="product_bottom">
                                    <span>{{ \Illuminate\Support\Str::limit($favoriteProduct->name, $nameLimit, '…') }}</span>&nbsp;&nbsp;
                                    <span class="product_price">¥{{ number_format($favoriteProduct->taxed_price) }}</span>
                                </div>
                            </a>
                        </div>
                {{-- 3件ごと、または最後の要素で閉じる --}}
                @if ($loop->iteration % 3 === 0 || $loop->last)
                    </div>
                @endif
            @endforeach
        </div>

        <!-- カテゴリ -->
        <div id="category_content" class="hidden">
            @foreach ($categories as $category)
                {{-- 3件ごとに親のdivを開始 --}}
                @if ($loop->index % 3 === 0)
                    <div class="triple_div_parent">
                @endif
                        <div class="triple_div_child">
                            <a class="product_link" href="{{ route('user.categories.show', $category) }}">
                                <div class="product_upper">
                                    <img src="{{ asset($category->category_img_path) }}" alt="{{ $category->category }}" class="product_img">
                                 </div>
                                <div class="product_bottom">
                                    <span>{{ $category->category }}</span>&nbsp;&nbsp;
                                </div>
                            </a>
                        </div>
                {{-- 3件ごと、または最後の要素で閉じる --}}
                @if ($loop->iteration % 3 === 0 || $loop->last)
                    </div>
                @endif
            @endforeach
        </div>
    </div>
    <script type="text/javascript" src="{{ asset('js/top.js') }}"></script>
</body>

</html>
