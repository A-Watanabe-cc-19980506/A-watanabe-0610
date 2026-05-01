<!DOCTYPE html>
<html>
    <head>
        <title>No Name</title>
        <link rel="stylesheet" href="{{ asset('css/home.css') }}">
        <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
    </head>
    <body>
        
        @include('layouts.header', ['showExtra' => true])

        <div id="container">
            <!-- 一覧 -->
                <div class="tab_content active" id="list_content">
                    <div class="triple_div_parent">
                        @foreach($products as $product)
                        <div class="triple_div_child" style>
                            <a class="product_link" href="{{ route('products.show', $product->id) }}">
                                <div class="product_list_div">
                                    <div class="product_upper">
                                        <img src="{{ asset('storage/' . $product->image_path) }}" class="product_img">
                                    </div>
                                    <div class="product_bottom">
                                        <span class="product_name">{{ $product->name }}</span>
                                        <span class="product_price">&yen;{{ $product->taxed_price }}</span>
                                    </div>
                                </div>
                            </a>
                        </div>
                        @endforeach
                    </div>
                </div>
            <!-- お気に入り -->
            <div class="tab_content" id="favorite_content">
                @guest
                お気に入り機能はログインするとご利用できます。 
                @endguest

                @auth  
                <div class="triple_div_parent">
                    @forelse ($favorites as $favorite)
                    <div class="triple_div_child">
                        <a class="product_link" href="{{ route('products.show', $favorite->product->id) }}">
                            <div class="product_upper">
                                <div class="img_space"></div>
                                <img src="{{ asset('storage/' . $favorite->product->image_path) }}" class="product_img">
                                <div class="img_space"></div>
                            </div>
                            <div class="product_bottom">
                                <div class="img_space"></div>
                                <span class="product_name">{{ $favorite->product->name }}</span>&nbsp;&nbsp;
                                <span class="product_price">&yen;{{ $favorite->product->taxed_price }}</span>
                                <div class="img_space"></div>
                            </div>
                        </a>
                    </div>
                    @empty
                        <p>お気に入り登録されている商品はありません。</p>
                    @endforelse
                </div>
                @endauth
            </div>
            <!-- カテゴリー -->
            <div class="tab_content" id="category_content">
                <div class="triple_div_parent">
                    @foreach ($categories as $category)
                    <div class="triple_div_child">
                        <a class="product_link" href="{{ route('category.show', $category->id) }}">
                            <div class="product_upper">
                                <div class="img_space"></div>
                                <img src="{{ asset('img/category/'. $category->category_img_path) }}" alt="{{ $category->category }}" class="product_img">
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
    </body>
    <script src="{{ asset('js/home.js') }}"></script>
</html>