<!DOCTYPE html>
<html lang="ja">
<head>
    <title>ユーザートップ</title>
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
    <meta name="viewport">
</head>
<body>
    @include('layouts.header')

    <div class="products_tub_list">
        <input id="list" type="radio" name="tab_item" checked>
        <label class="tab_label select_button" for="list">一覧</label>

        <input id="favorite" type="radio" name="tab_item">
        <label class="tab_label select_button" for="favorite">お気に入り</label>

        <input id="category" type="radio" name="tab_item">
        <label class="tab_label select_button" for="category">カテゴリ別</label>
    </div>

    <div id="container">

    {{-- 一覧 --}}
    <div id="list_content" class="slider_div">
    <div class="triple_div_parent">
        @foreach ($products as $product)
            <div class="triple_div_child">
                <a class="product_link" href="{{ route('home.products.show', $product) }}">
                    <div class="product_list_div">
                        <div class="product_upper">
                            <img src="{{ asset('storage/' . $product->image_path) }}" 
                             class="product_img">
                        </div>
                        <div class="product_bottom">
                            <span class="product_text">{{ $product->name }}</span>
                            <span>￥{{ number_format($product->price_with_tax) }}</span>
                        </div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>
    </div>

    {{-- お気に入り --}}
    <div id="favorite_content" class="slider_div slider_div_hide">
        @auth
        <div class="triple_div_parent">
            @foreach ($favoriteProducts as $product)
                <div class="triple_div_child favorite_item">
                  <a class="product_link" href="{{ route('home.products.show', $product->id) }}">
                    <div class="product_list_div">
                        <div class="product_upper">
                            <img src="{{ asset('storage/' . $product->image_path) }}" 
                             class="product_img">
                        </div>
                        <div class="product_bottom">
                            <span class="product_text">{{ $product->name }}</span> 
                            <span>￥{{ number_format($product->price_with_tax) }}</span>
                        </div>
                    </div>
                  </a>
                </div>
            @endforeach
        </div>
        @endauth
    </div>

    {{-- カテゴリ --}}
    <div id="category_content" class="slider_div slider_div_hide">
    <div class="triple_div_parent">
        @foreach ($categories as $category)
            <div class="triple_div_child category_card">
                <a class="product_link_category" href="{{ route('categories.show', $category) }}">
                    <div class="product_upper category_upper">
                        <img src="{{ asset('img/category/' . $category->category_img_path) }}" 
                        class="category_img" 
                        alt="{{ $category->category }}">
                    </div>
                    <div class="category_bottom">
                        <span>{{ $category->category }}</span>
                    </div>
                </a>
            </div>
        @endforeach
    </div>
    </div>
</div>
    <script type="text/javascript" src="{{ asset('js/home_top.js') }}"></script>
</body>
</html>