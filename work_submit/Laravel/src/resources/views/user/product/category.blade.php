<html>
<head>
    <title>No Name</title>
    <link rel="stylesheet" href="{{asset('/css/user/category.css')}}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
    @include('components.header')
    <div id="container">
        <h1 class="title_top">{{$category->category}}</h1>
        <div class="triple_div_parent">
            @foreach ($products as $product)
            <div class="triple_div_child">
                <a class="product_link" href="{{ route('details', $product->id) }}">
                    <div class="product_upper">
                        <div class="img_space"></div>
                        <img src="{{ asset('storage/' . $product->image_path) }}" class="product_img">
                        <div class="img_space"></div>
                    </div>
                    <div class="product_bottom">
                        <div class="img_space"></div>
                        <span>{{ Str::limit($product->name,8,'...') }}</span>&nbsp;&nbsp;
                        <span class="product_price">¥{{ number_format($product->getTaxedPriceAttribute()) }}</span>
                        <div class="img_space"></div>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
    </div>
</body>
</html>