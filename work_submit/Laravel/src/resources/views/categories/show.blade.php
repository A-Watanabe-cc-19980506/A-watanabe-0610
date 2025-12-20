<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>{{ $category->category ?? 'No Name' }}</title>
    <link rel="stylesheet" href="{{ asset('top.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>
<body>
@include('layouts.header')
<div id="container">
    <h1 style="text-align:center;">{{ $category->category }}</h1>

    @if($category->products->isEmpty())
        <p style="text-align:center;">このカテゴリには商品がありません。</p>
    @else
        <div class="triple_div_parent">
            @foreach($category->products as $product)
                <div class="triple_div_child">
                    <a class="product_link" href="{{ route('product.detail', $product->id) }}">
                        <div class="product_upper">
                            <div class="img_space"></div>
                             <img src="{{ asset('storage/' . $product->image_path) }}" class="product_img">
                            <div class="img_space"></div>
                        </div>
                        <div class="product_bottom">
                            <div class="img_space"></div>
                            <span>{{ $product->name }}</span>&nbsp;&nbsp;
                            <span class="product_price">
                              <span class="tax_price">¥{{ number_format($product->price_incl_tax) }}</span>
                            </span>
                            <div class="img_space"></div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    @endif
</div>
</body>
</html>