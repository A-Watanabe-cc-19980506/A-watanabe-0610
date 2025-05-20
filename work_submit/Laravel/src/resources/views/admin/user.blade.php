<html>

<head>
    <title>No Name</title>
    <link rel="stylesheet" href="{{ asset('css/user.css') }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
    <header class="header">
        @include('admin.header')
        <div class="tab">
            <input id="list" class="input" type="radio" name="tab_item" checked>
            <label class="tab_label" for="list">一覧</label>
            <input id="favorite" class="input" type="radio" name="tab_item">
            <label class="tab_label" for="favorite">お気に入り</label>
            <input id="category" class="input" type="radio" name="tab_item">
            <label class="tab_label" for="category">カテゴリ別</label>
        </div>
    </header>
    <div class="container">
        <div id="list_content" class="display">
            @if($product->isNotEmpty())
                @foreach ($product as $val)
                    @if($loop->index % 3 === 0)
                        <div class="div_parent">
                    @endif
                            <div class="div_child">
                                <a class="product_detail" href="{{ route('product_detail', ($val->id)) }}">
                                    <div class="product_side">
                                        <div class="product_list">
                                            <img src="{{ Storage::url($val->image_path) }}" class="product_img">
                                        </div>
                                        <div class="product_title">
                                            <span>{{ Str::limit($val->name, 7) }}</span>
                                            &nbsp;&nbsp;
                                            <span>¥{{ number_format(floor($val->price*1.1)) }}</span>
                                        </div>
                                    </div>
                                </a>
                            </div>
                    @if($loop->index % 3 === 2)
                        </div>
                    @endif
                @endforeach
                    @if(count($product) % 3 !== 2)
                        </div>
                    @endif
            @endif
        </div>
        <div id="category_content" class="display_c category_content_n">
            <div class="div_parent">
                <div class="div_child">
                    <a class="product_detail" href="{{ route('category', [($category[0]) => 1]) }}">
                        <div class="product_list">
                            <div class="img_space"></div>
                            <img src="{{ asset('img/category/fashion.jpg') }}" class="product_img">
                            <div class="img_space"></div>
                        </div>
                        <div class="product_title">
                            <div class="img_space"></div>
                            <span>ファッション</span>
                            &nbsp;&nbsp;
                            <div class="img_space"></div>
                        </div>
                    </a>
                </div>
                <div class="div_child">
                    <a class="product_detail" href="{{ route('category', [($category[1]) => 2]) }}">
                        <div class="product_list">
                            <div class="img_space"></div>
                            <img src="{{ asset('img/category/toys.jpg') }}" class="product_img">
                            <div class="img_space"></div>
                        </div>
                        <div class="product_title">
                            <div class="img_space"></div>
                            <span>ホビー</span>
                            &nbsp;&nbsp;
                            <div class="img_space"></div>
                        </div>
                    </a>
                </div>
                <div class="div_child">
                    <a class="product_detail" href="{{ route('category', [($category[2]) => 3]) }}">
                        <div class="product_list">
                            <div class="img_space"></div>
                            <img src="{{ asset('img/category/books.jpg') }}" class="product_img">
                            <div class="img_space"></div>
                        </div>
                        <div class="product_title">
                            <div class="img_space"></div>
                            <span>書籍</span>
                            &nbsp;&nbsp;
                            <div class="img_space"></div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
        <div id="favorite_content" class="favorite_content_n display">
            @if(auth()->user())
                @if(!in_array(Auth::id(), $favorite))
                    <div>お気に入り登録されている商品はありません。</div>
                @endif
                @if($product->isNotEmpty())
                        @php
                            $count = 0
                        @endphp
                        @foreach ($product as $val)
                            @if(in_array($val->id, $favorite))
                                @if($count % 3 === 0)
                                    <div class="div_parent">
                                @endif
                                        <div class="div_child">
                                            <a class="product_detail" href="{{ route('product_detail', ($val->id)) }}">
                                                <div class="product_side">
                                                    <div class="product_list">
                                                        <img src="{{ Storage::url($val->image_path) }}" class="product_img">
                                                    </div>
                                                    <div class="product_title">
                                                        <span>{{ Str::limit($val->name, 7) }}</span>
                                                            &nbsp;&nbsp;
                                                        <span>¥{{ number_format(floor($val->price*1.1)) }}</span>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                @if($count % 3 === 2)
                                    </div>
                                @endif
                                @php
                                    $count++;
                                @endphp
                            @endif
                        @endforeach
                                @if(count($product) % 3 !== 2)
                                    </div>
                                @endif
                        @if ((count($product) == 0))
                            <div>お気に入り登録されている商品はありません。</div>                     
                        @endif
                    </div>
                @endif    
            @else    
                <div>お気に入り機能はログインするとご利用できます。</div>
            @endif
        </div>
    </div>
    <script src="{{ asset('tab.js') }}"></script>
</body>

</html>