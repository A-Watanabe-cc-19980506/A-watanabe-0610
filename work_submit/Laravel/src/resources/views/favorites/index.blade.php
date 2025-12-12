<html>
<head>
    <title>お気に入り一覧</title>
    <link rel="stylesheet" href="{{ asset('css/top.css') }}">
</head>

<body>

    <h1>お気に入り商品一覧</h1>

    <div class="triple_div_parent">
        @forelse ($favoriteProducts as $product)
            <div class="triple_div_child">
                <a class="product_link" href="{{ route('detail', $product) }}">
                    <div class="product_list_div">
                        <div class="product_upper">
                            @if ($product->image_path)
                                <img src="{{ asset('storage/' . $product->image_path) }}" class="product_img">
                            @endif
                        </div>
                        <div class="product_bottom">
                            <span class="product_name">{{ $product->product_name }}</span>
                            <span class="price">¥ {{ number_format($product->price) }}</span>
                        </div>
                    </div>
                </a>
            </div>
        @empty
            <p>お気に入りは登録されていません。</p>
        @endforelse
    </div>

</body>
</html>




