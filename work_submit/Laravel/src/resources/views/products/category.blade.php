<html>
<head>
    <title>No Name</title>
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
    <link rel="stylesheet" href="{{ asset('css/header.css') }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0 minimum-scale=1.0">
</head>
<body>
    @include('layouts.header')
    <div id="container">
        <h1 style="text-align: center;">{{ $category->category ?? '未設定' }}</h1>
        <div class="triple_div_parent">
            @forelse($products as $product)
                <div class="triple_div_child">
                    <a class="product_link" href="{{ route('products.show', $product->id) }}">
                        <div class="product_upper">
                            <div class="img_space"></div>
                            @if($product->image_path)
                                <img src="{{ asset($product->image_path) }}" class="product_img">
                                <div class="img_space"></div>
                            @endif
                        </div>
                        <div class="product_bottom">
                            <div class="img_space"></div>
                            <span>{{ $product->name }}</span>
                            <span class="product_price">¥{{ number_format($product->price) }}</span>
                            <div class="img_space"></div>
                        </div>
                    </a>
                </div>
            @empty
            @endforelse
        </div>
    </div>
</body>
</html>