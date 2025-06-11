<html>

<head>
    <title>No Name</title>
    <link rel="stylesheet" href="{{ asset('css/top.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>

    <body>
        <header class="top_area" style="height: 3rem;">
            <div class="header_list" style="padding-top: 8px;">
                <div class="start-section">
                    <a href="{{ Route('top') }}"><img src="{{asset('img/logo.png')}}" alt="ロゴ画像" class="logo"></a>
                </div>
                <div class="center-section">
                </div>
                <div class="end-section">
                    <ul class="header_ul">
                        <li class="header_li"><a class="li_a" href="{{ Route('top_notice') }}">お知らせ</a></li>
                        @if (!Gate::denies('access-admin'))
                            <li class="header_li"><a class="li_a" href="{{ Route('admin.index') }}">管理画面</a></li>
                        @endif
                        @if(Auth::check())
                            <li class="header_li"><a class="li_a" href="{{ URL('logout') }}">ログアウト</a></li>
                        @else
                            <li class="header_li"><a class="li_a" href="{{ Route('login.form')}}">ログイン</a></li>
                            <li class="header_li"><a class="li_a" href="{{ URL('register') }}">会員登録</a></li>
                        @endif
                    </ul>
                </div>
            </div>
        </header>
        <div id="container">
            <h1 style="text-align:center;">{{$categorys->category}}</h1>
            @foreach ($products->chunk(3) as $favoritChunk)
                <div class="triple_div_parent">
                    @foreach ($favoritChunk as $product)
                        @if($categorys->id == $product->category_id)
                            <div class="triple_div_child">
                                <a class="product_link" href="{{ Route('Top_product_detail', $product->id)}}">
                                    <div class="product_upper">
                                        <div class="img_space"></div>
                                        <img src="{{ asset('storage/' . $product->image_path) }}" class="product_img">
                                        <div class="img_space"></div>
                                    </div>
                                    <div class="product_bottom">
                                        <div class="img_space"></div>
                                        <span class="product_name">{{ $product->name }}</span>&nbsp;&nbsp;
                                        <span>
                                            <div id="product_price{{ $product->id }}">
                                                ¥{{ number_format($product->getTaxedPriceAttribute()) }}
                                            </div>
                                        </span>
                                        <div class="img_space"></div>
                                    </div>
                                </a>
                            </div>
                        @endif
                    @endforeach
                </div>
            @endforeach
        </div>
    </body>
</body>

</html>