<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>カテゴリ</title>
    <link rel="stylesheet" href="{{ asset('css/category.css') }}">
</head>

<body>

    <header class="top_area header_small">
        <div class="header_list header_small_inner">
            <div class="start-section">
                <a href="{{ url('/') }}">
                    <img src="{{ asset('img/category/logo.png') }}" alt="ロゴ画像" class="logo">
                </a>
            </div>
            <div class="center-section"></div>
            <div class="end-section">
                <ul class="header_ul">
                    <li class="header_li"><a class="li_a" href="{{ route('notifications.index') }}">お知らせ</a></li>
                    <li class="header_li"><a class="li_a" href="{{ route('login') }}">ログイン</a></li>
                    <li class="header_li"><a class="li_a" href="{{ route('register') }}">会員登録</a></li>
                </ul>
            </div>
        </div>
    </header>

    <div id="container">

        @if(isset($categories))
        <h1 class="page_title">カテゴリ一覧</h1>

        <div class="triple_div_parent">
            @foreach($categories as $cat)
            <div class="triple_div_child">
                <a class="product_link" href="{{ route('categories.products', $cat->id) }}">
                    <div class="product_upper">
                        <div class="img_space"></div>
                        <img src="{{ asset('img/category/' . $cat->category_img_path) }}" class="product_img">
                        <div class="img_space"></div>
                    </div>
                    <div class="product_bottom">
                        <div class="img_space"></div>
                        <span>{{ $cat->category }}</span>
                        <div class="img_space"></div>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
        @endif

        @if(isset($products))
        <h1 class="page_title">{{ $category->category }}</h1>

        <div class="triple_div_parent">
            @foreach($products as $product)
            <div class="triple_div_child">
                <a class="product_link" href="{{ route('products.show', $product->id) }}">
                    <div class="product_upper">
                        <div class="img_space"></div>
                        <img src="{{ asset('storage/' . $product->image_path) }}" class="product_img">
                        <div class="img_space"></div>
                    </div>
                    <div class="product_bottom">
                        <div class="img_space"></div>
                        <span class="ellipsis">{{ $product->name }}</span>
                        <span class="product_price">¥{{ number_format($product->taxed_price) }}</span>
                        <div class="img_space"></div>
                    </div>
                </a>
            </div>
            @endforeach
        </div>

        <div class="pagination_area">
            {{ $products->links() }}
        </div>
        @endif

    </div>

</body>

</html>