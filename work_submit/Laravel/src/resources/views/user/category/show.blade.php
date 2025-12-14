<html>
    <head>
        <title>{{ $category->category }}</title>
        <link rel="stylesheet" href="{{ asset('css/top.css') }}">
        <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
    </head>
    <body>
        <header class="top_area short-header">
            <div class="header_list header-list-padding">
                <div class="start-section">
                    <a href="{{ route('top') }}">
                        <img src="{{ asset('img/logo.jpg') }}" alt="ロゴ画像" class="logo">
                    </a>
                </div>
                <div class="center-section"></div>
                <div class="end-section">
                    <ul class="header_ul">
                        <li class="header_li"><a class="li_a" href="#">お知らせ</a></li>
                        <li class="header_li"><a class="li_a" href="/login">ログイン</a></li>
                        <li class="header_li"><a class="li_a" href="/register">会員登録</a></li>
                    </ul>
                </div>
            </div>
        </header>

        <div id="container">
            <h1 class="category-title">{{ $category->category }}</h1>

            <div id="list_content">
                @foreach ($products as $index => $product)
                    @if ($index % 3 == 0)
                        <div class="triple_div_parent">
                    @endif

                    <div class="triple_div_child">
                        <a class="product_link" href="{{ route('products.show', $product->id) }}">
                            <div class="product_list_div">
                                <div class="product_upper">
                                    <img src="{{ asset('storage/' . $product->image_path) }}" class="product_img">
                                </div>
                                <div class="product_bottom">
                                    <span class="product_name">{{ Str::limit($product->name, 8, '…') }}</span>
                                    <span class="product_price">¥{{ number_format($product->getTaxedPriceAttribute()) }}</span>
                                </div>
                            </div>
                        </a>
                    </div>

                    @if ($index % 3 == 2 || $loop->last)
                        </div>
                    @endif
                @endforeach
            </div>
        </div>
    </body>
</html>