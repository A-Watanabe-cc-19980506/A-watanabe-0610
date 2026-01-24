<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>{{ $category->category }}の商品一覧</title>
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
</head>
<body>

    @include('layouts.header')

    <div id="container"> 
        <div class="top_line">
            <h1>{{ $category->category }} </h1>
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
        </div>
    </div>
</body>
</html>

