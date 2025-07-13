<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>No Name</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/shop.css') }}">
</head>
<body>
   @include('header')
    <main>
        <div class="container" >  
            <h1 class="category_title">{{$category->category}}</h1>
            <div class="list_section" id="favorite_section">
                @foreach($products as $product)
                    <div class="product_content">
                        <a class="product_link" href="{{route('shop.show', ['product' => $product->id])}}">
                            <div class="product_link_div">
                                <div class="product_img">
                                    <img src="{{ asset('storage/' . $product->image_path) }}" alt="現在の商品画像" class="current-image">
                                </div>
                                <div class="product_info">
                                    <div class="product_name">{{ $product->name }}</div>
                                    <div class="product_price">¥{{round($product->price * 1.1)}}</div>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </main>


</body>
</html>