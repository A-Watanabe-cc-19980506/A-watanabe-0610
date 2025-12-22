<html>
<head>
    <title>パイレーツ・オブ・カリビアン</title>
    <link rel="stylesheet" href="{{ asset('top.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>
<body>
@include('layouts.header')
<div id="container">
    {{-- 商品一覧タブ --}}
    <div id="list_content">
        <div class="triple_div_parent">
            @foreach($products as $product)
                <div class="triple_div_child">
                    <a class="product_link" href="{{ route('product.detail', $product->id) }}">
                        <div class="product_list_div">
                            <div class="product_upper">
                                <img src="{{ asset('storage/' . $product->image_path) }}" class="product_img">
                            </div>
                            <div class="product_bottom">
                                <span class="product_name">{{ Str::limit($product->name, 15) }}</span>&nbsp;&nbsp;
                                <span class="tax_price">¥{{ number_format($product->price_incl_tax) }}</span>
                            </div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>

    {{-- お気に入りタブ --}}
    <div id="favorite_content">
        @auth
        @if($favorites->isEmpty())
        <p>お気に入り登録されている商品はありません。</p>
        @else
            <div class="triple_div_parent">
        @foreach($favorites as $favorite)
        @php $product = $favorite->product; @endphp
        @if($product)
         <div class="triple_div_child">
            <div class="product_list_div">
                <div class="product_upper" style="position: relative;">
                    <a class="product_link" href="{{ route('product.detail', $product->id) }}">
                        <img src="{{ asset('storage/' . $product->image_path) }}" class="product_img">
                    </a>
                    <span class="fav_icon fav_on" data-product-id="{{ $product->id }}"></span>
                </div>
                <div class="product_bottom">
                    <span class="product_name">{{ Str::limit($product->name, 15) }}</span>&nbsp;&nbsp;
                    <span class="tax_price">
                    ¥<span class="price_number">{{ number_format($product->price_incl_tax) }}</span>
                    <span class="tax_text"></span>
                    </span>
                </div>
            </div>
         </div>
        @endif
        @endforeach
            </div>
        @endif
    @else
        <p>お気に入り機能はログインするとご利用できます。</p>
    @endauth
    </div>

    {{-- カテゴリ別タブ --}}
    <div id="category_content">
        <div class="triple_div_parent">
            @foreach($categories as $category)
                <div class="triple_div_child">
                    <a class="product_link" href="{{ route('product.category', $category->id) }}">
                        <div class="product_upper">
                            <div class="img_space"></div>
                            <img src="{{ asset('img/categories/' . $category->category_img_path) }}" alt="{{ $category->category }}">
                            <div class="img_space"></div>
                        </div>
                        <div class="product_bottom">
                            <div class="img_space"></div>
                            <span>{{ $category->category }}</span>&nbsp;&nbsp;
                            <div class="img_space"></div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</div>

<script type="text/javascript" src="{{ asset('top.js') }}"></script>
</body>
</html>