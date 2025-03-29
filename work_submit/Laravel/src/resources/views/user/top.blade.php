<html>

<head>
    <title>No Name</title>
    <link rel="stylesheet" href="{{ asset('css/user.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
    <div class="header">
        <div class="top_area">
            <div class="top">
                <a href="{{ route('user.top') }}">
                    <img src="{{asset ('img/logo.png')}}" alt="ロゴ画像" class="logo">
                </a>
            </div>
            <div class="center"></div>
            @guest
            <ul class="header_list">
                <a href="{{ route('user.notification')}}">お知らせ</a>
                <a href="{{ route('login') }}">ログイン</a>
                <a href="{{ route('login.registration') }}">会員登録</a>
            </ul>
            @endguest

            @auth
            <ul class="header_list">
                <a href="{{ route('user.notification')}}">お知らせ</a>

                @can('admin')
                <a href="{{ route('admin.index') }}">管理画面</a>
                @endcan

                <a href="{{ route('logout') }}">ログアウト</a>
            </ul>
            @endauth
        </div>

        <ul class="tub_list">
            <input type="radio" id="all" name="tab_item" checked>
            <label class="tab_label" for="all">一覧</label>
            <input type="radio" id="favorite" name="tab_item">
            <label class="tab_label" for="favorite">お気に入り</label>
            <input type="radio" id="category" name="tab_item">
            <label class="tab_label" for="category">カテゴリ別</label>
        </ul>
    </div>

    <div class="products">
        <div id="product_all">
            <div class="products_list">
                @foreach($products as $row => $value)
                <div class="product">
                    <a class="product_link" href="{{ route ('user.product.detail',['id'=> $value['id'] ] ) }}">
                        <div class="product_menu">
                            <div class="product_top">
                                <img src="{{asset ('storage/product_image'. $value->image_path)}}" alt="{{$value->image_path}}" class="product_img">
                            </div>
                            <div class="product_under">
                                <span>{{Str::limit($value['name'], 10, '…')}}</span>
                                &nbsp;&nbsp;
                                <span>¥{{ number_format($value['price']) }}</span>
                            </div>
                        </div>
                    </a>
                </div>
                @endforeach
            </div>
        </div>

        <div id="product_favorite">
            @guest
            <div class="product_favorite_logout">
                <p>お気に入り機能はログインするとご利用できます。</p>
            </div>
            @endguest

            @auth
            <div class="products_list">
                @forelse($productsFavorite as $row => $value)
                <div class="product">
                    <a class="product_link" href="{{ route ('user.product.detail',['id'=> $value->product_id] ) }}">
                        <div class="product_top">
                            <img src="{{asset ('storage/product_image'. $value->image_path)}}" alt="{{$value->image_path}}" class="product_img">
                        </div>
                        <div class="product_under">
                            <span>{{$value->name}}</span>
                            &nbsp;&nbsp;
                            <span>¥{{ number_format($value->price) }}</span>
                        </div>
                    </a>
                </div>
                @empty
                <div class="product_favorite_logout">
                    <p>お気に入り登録されている商品はありません。</p>
                </div>
                @endforelse
            </div>
            @endauth
        </div>


        <div id="product_category">
            <div class="products_list">
                @foreach($categories as $category => $value)
                <div class="product">
                    <a class="product_link" href="{{ route ('user.product.category',['id'=> $value['id'] ] ) }}">
                        <div class="product_top">
                            <img src="{{asset ($value->category_img_path) }}" alt="{{$value['category']}}" class="product_img">
                        </div>
                        <div class="product_under">
                            <span>{{$value['category']}}</span>
                        </div>
                    </a>
                </div>
                @endforeach
            </div>
        </div>
        <script src=" {{ asset('js/top.js') }} "></script>
</body>

</html>