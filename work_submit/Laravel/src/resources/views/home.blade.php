<html>

<head>
    <meta charset="UTF-8">
    <title>No Name</title>
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
    <link rel="stylesheet" href="{{ asset('css/header.css') }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0 minimum-scale=1.0">
</head>

<body>
    @include('layouts.header')
    <div id="container">
        <div id="list_content">
            <div class="triple_div_parent">
                @foreach ($products as $product)
                    <div class="triple_div_child">
                        <a class="product_link" href="{{ route('products.show', $product->id) }}">
                            <div class="product_list_div">
                                <div class="product_upper">
                                    @if ($product->image_path)
                                        <img src="{{ asset($product->image_path) }}" class="product_img">
                                    @endif
                                </div>
                                <div class="product_bottom">
                                    <span class="product_name">{{ $product->name }}</span>
                                    <span class="product_price">¥{{ number_format($product->price) }}</span>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
        <div id="favorite_content" style="display: none;">
            @guest
                <div style="text-align:center; color:gray; padding:30px 0;">
                    お気に入り機能はログインするとご利用できます。
                </div>
            @else
                <div class="triple_div_parent">
                    @forelse ($favorite_products as $product)
                        <div class="triple_div_child">
                            <a class="product_link" href="{{ route('products.show', $product->id) }}">
                                <div class="product_list_div">
                                    <div class="product_upper">
                                        @if ($product->image_path)
                                            <img src="{{ asset($product->image_path) }}" class="product_img">
                                        @else
                                            <img src="{{ asset('img/category/no-image.png') }}" class="product_img">
                                        @endif
                                    </div>
                                    <div class="product_bottom">
                                        <span class="product_name">{{ $product->name }}</span>
                                        <span class="product_price">¥{{ number_format($product->price) }}</span>
                                    </div>
                                </div>
                            </a>
                        </div>
                    @empty
                        <div style="text-align:center; color:gray; padding:30px 0;">
                            お気に入り商品はありません。
                        </div>
                    @endforelse
                </div>
            @endguest
        </div>
        <div id="category_content" style="display: none;">
            <div class="triple_div_parent">
                @foreach($categories as $category)
                    <div class="triple_div_child">
                        <a class="product_link" href="{{ route('products.category', $category->id) }}">
                            <div class="product_upper">
                                <div class="img_space"></div>
                                <img src="{{ asset($category->category_img_path) }}" alt="商品画像" class="product_img">
                                <div class="img_space"></div>
                            </div>
                            <div class="product_bottom">
                                <div class="img_space"></div>
                                <span>{{ $category->category }}</span>
                                <div class="img_space"></div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
        </div>


        <script src="{{ asset('js/home.js') }}"></script>
</body>

</html>
