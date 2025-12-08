<html>
<head>
    <title>{{ $category->name }}の商品一覧</title>
    <link rel="stylesheet" href="{{ asset('css/top.css') }}">
</head>

<body>
    @include('components.header')

    <div id="container">
        <h1 class="category_title">{{ $category->name }}</h1>

        <div id="list_content">
            <div class="triple_div_parent">
                @foreach($products as $product)
                    <div class="triple_div_child">
                        <a class="product_link" href="{{ route('products.show', $product) }}">
                            <div class="product_list_div">
                                <div class="product_upper">
                                    @if($product->image_path)
                                        <img src="{{asset('storage/' . $product->image_path) }}" class="product_img">
                                    @endif
                                </div>
                                <div class="product_bottom">
                                    <span class="product_name">{{ $product->product_name }}</span>
                                    <span class="price">¥ {{ number_format($product->taxed_price) }}</span>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</body>
</html>

