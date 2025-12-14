<html>
    <head>
        <title>No Name</title>
        <link rel="stylesheet" href="{{ asset('css/top.css') }}">
        <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
    </head>
    <body>
        @include('layouts.header', ['isTopPage' => true])

        <div id="container">
            <div id="list_content">
                @foreach ($products as $index => $product)
                    @if ($index % 3 == 0)
                        <div class="triple_div_parent">
                    @endif

                    <div class="triple_div_child">
                        <a class="product_link" href="{{ route('products.show', $product) }}">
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

            <div id="favorite_content" class="favorite-content">
                @auth
                    <div class="triple_div_parent">
                        @forelse($favoriteProducts as $product)
                            <div class="triple_div_child">
                                <a class="product_link" href="{{ route('products.show', $product) }}">
                                    <div class="product_list_div">
                                        <div class="product_upper">
                                            <img src="{{ asset('storage/' . $product->image_path) }}" class="product_img">
                                        </div>

                                        <div class="product_bottom">
                                            <span class="product_name">{{ $product->name }}</span>
                                            <span class="product_price">¥{{ number_format($product->price) }}</span>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        @empty
                            <p class="info_text">お気に入り登録されている商品はありません。</p>
                        @endforelse
                    </div>
                @else
                    <p class="info_text">お気に入り機能はログインするとご利用できます。</p>
                @endauth
            </div>

            <div id="category_content" class="category-content">
                <div class="triple_div_parent">
                    @foreach($categories as $category)
                        <div class="triple_div_child">
                            <a class="product_link" href="{{ route('categories.show', $category) }}">
                                <div class="product_upper">
                                    <img src="{{ asset('img/category/' . $category->category_img_path) }}">
                                </div>

                                <div class="product_bottom">
                                    <span>{{ $category->category }}</span>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>

        </div>

        <script src="{{ asset('js/top.js') }}"></script>
    </body>
</html>
