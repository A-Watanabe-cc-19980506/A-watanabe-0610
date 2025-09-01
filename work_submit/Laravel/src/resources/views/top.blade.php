<html>

<head>
    <title>No Name</title>
    <link rel="stylesheet" href="{{asset('css/top.css')}}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0">
</head>

<body>
    @include('components.header')

    <div id="container">
        <!-- 一覧 -->
        <div id="list_content">
            <div class="triple_div_parent">
                @foreach($products as $product)
                <div class="triple_div_child">
                    <a class="product_link" href="{{ route('detail', $product) }}">
                        <div class="product_list_div">
                            <div class="product_upper">
                                @if($product -> image_path)
                                <img src="{{asset('storage/' . $product->image_path) }}" class="product_img">
                                @endif
                            </div>
                            <div class="product_bottom">
                                @if($product -> product_name)
                                <span class="product_name">{{ $product->product_name}}</span>
                                <span class="price">¥ {{ number_format(floor($product->price * 1.1))}}</span>
                                @endif
                            </div>
                        </div>
                    </a>
                </div>
                @endforeach
            </div>
        </div>

        <!-- お気に入り -->
        <div id="favorite_content">
            @auth
               <div class="triple_div_parent">
                   @forelse($favoriteProducts as $product)
                       <div class="triple_div_child">
                            <a class="product_link" href="{{ route('detail', $product) }}">
                               <div class="product_list_div">
                                   <div class="product_upper">
                                       @if($product -> image_path)
                                           <img src="{{asset('storage/' . $product->image_path) }}" class="product_img">
                                       @endif
                                   </div>
                                   <div class="product_bottom">
                                       @if($product -> product_name)
                                           <span class="product_name">{{ $product->product_name}}</span>
                                           <span class="price">¥ {{ $product->price}}</span>
                                       @endif
                                   </div>
                               </div>
                           </a>
                       </div>
                       @empty
                       <p>お気に入り登録されている商品はありません。</p>
                   @endforelse
               </div>
            @else
                <p class="favorite-message">お気に入り機能はログインするとご利用できます。</p>
            @endauth
        </div>

        <!--カテゴリ -->
        <div id="category_content">
            <div class="triple_div_parent">
                <div class="triple_div_child">
                    <a class="product_link" href="{{route('category',1) }}">
                        <div class="product_upper">
                            <div class="image_space"></div>
                            <img src="{{asset('img/category/fashion.jpg')}}" class=product_img>
                            <div class="image_space"></div>
                        </div>
                        <div class="product_bottom">
                            <div class="image_space"></div>
                            <span>ファッション</span>
                            <div class="image_space"></div>
                        </div>
                    </a>
                </div>
                <div class="triple_div_child">
                    <a class="product_link" href="{{route('category',2) }}">
                        <div class="product_upper">
                            <div class="image_space"></div>
                            <img src="{{asset('img/category/toys.jpg')}}" class=product_img>
                            <div class="image_space"></div>
                        </div>
                        <div class="product_bottom">
                            <div class="image_space"></div>
                            <span>ホビー</span>
                            <div class="image_space"></div>
                        </div>
                    </a>
                </div>
                <div class="triple_div_child">
                    <a class="product_link" href="{{route('category',3) }}">
                        <div class="product_upper">
                            <div class="image_space"></div>
                            <img src="{{asset('img/category/books.jpg')}}" class=product_img>
                            <div class="image_space"></div>
                        </div>
                        <div class="product_bottom">
                            <div class="image_space"></div>
                            <span>書籍</span>
                            <div class="image_space"></div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <script src="{{ asset('js/top.js') }}"></script>
</body>

</html>