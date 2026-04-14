<!DOCTYPE html>
<html>

<head>
    <title>No Name</title>
    <link rel="stylesheet" href="{{ asset('css/top.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>

    <header class="top_area">

        <div class="header_list">

            <!-- ロゴ -->
            <div class="start-section">
                <a href="{{ route('top') }}">
                    <img src="https://work.code-strategy.app/img/laravel_shopping/logo.png" class="logo">
                </a>
            </div>

            <div class="center-section"></div>

            <div class="end-section">
                <ul class="header_ul">

                    <li class="header_li">
                        <a class="li_a" href="{{ route('notification.index') }}">
                            お知らせ
                        </a>
                    </li>

                    {{-- 未ログイン --}}
                    @guest
                    <li class="header_li">
                        <a class="li_a" href="{{ route('login') }}">ログイン</a>
                    </li>
                    <li class="header_li">
                        <a class="li_a" href="{{ route('register') }}">会員登録</a>
                    </li>
                    @endguest

                    {{-- ログイン済 --}}
                    @auth
                    @if((int)auth()->user()->role === \App\Models\User::ROLE_ADMIN)
                    <li class="header_li">
                        <a class="li_a" href="{{ route('admin.index') }}">管理画面</a>
                    </li>
                    @endif
                    <li class="header_li">
                        <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                            @csrf
                            <a class="li_a" href="#"
                                onclick="event.preventDefault(); this.closest('form').submit();">
                                ログアウト
                            </a>
                        </form>
                    </li>
                    @endauth

                </ul>
            </div>

        </div>

        <!-- タブ -->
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

        {{-- 一覧 --}}
        <div id="list_content">
            @foreach ($products->chunk(3) as $chunk)
            <div class="triple_div_parent">
                @foreach ($chunk as $product)
                <div class="triple_div_child">
                    <a class="product_link" href="{{ route('product.show', $product->id) }}">
                        <div class="product_list_div">
                            <div class="product_upper">
                                <img src="{{ asset('storage/' . $product->image_path) }}" class="product_img">
                            </div>
                            <div class="product_bottom">
                                <span class="product_name">{{ Str::limit($product->name, 10, '…') }}</span>&nbsp;&nbsp;
                                <span class="product_price">¥{{ number_format($product->taxed_price) }}(税込)</span>
                            </div>
                        </div>
                    </a>
                </div>
                @endforeach
            </div>
            @endforeach
        </div>

        {{-- お気に入り --}}
        <div id="favorite_content">
            @auth
            @foreach ($favorites->chunk(3) as $chunk)
            <div class="triple_div_parent">
                @foreach ($chunk as $favorite)
                <div class="triple_div_child">
                    <a class="product_link" href="{{ route('product.show', $favorite->product->id) }}">
                        <div class="product_list_div">
                            <div class="product_upper">
                                <img src="{{ asset('storage/' . $favorite->product->image_path) }}" class="product_img">
                            </div>
                            <div class="product_bottom">
                                <span>{{ Str::limit($favorite->product->name, 10, '…') }}</span>&nbsp;&nbsp;
                                <span class="product_price">¥{{ number_format($favorite->product->taxed_price) }}(税込)</span>
                            </div>
                        </div>
                    </a>
                </div>
                @endforeach
            </div>
            @endforeach
            @endauth
        </div>

        {{-- カテゴリ --}}
        <div id="category_content">
            @foreach ($categories->chunk(3) as $chunk)
            <div class="triple_div_parent">
                @foreach ($chunk as $category)
                <div class="triple_div_child">
                    <a class="product_link" href="{{ route('category.show', $category->id) }}">
                        <div class="product_list_div">
                            <div class="product_upper">
                                <img src="https://work.code-strategy.app/img/laravel_shopping/category/fashion.jpg" class="product_img">
                            </div>
                            <div class="product_bottom">
                                <span>{{ $category->name }}</span>
                            </div>
                        </div>
                    </a>
                </div>
                @endforeach
            </div>
            @endforeach
        </div>
        <script type="text/javascript" src="https://work.code-strategy.app/JS/laravel/top.js"></script>

</body>

</html>