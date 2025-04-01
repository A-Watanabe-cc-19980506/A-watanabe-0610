<html>

<head>
    <title>No Name</title>
    <link rel="stylesheet" href="{{ asset('css/category.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
    <header class="header">
        <div class="top_area">
            <div class="top">
                <a href="{{ route('user.top') }}">
                    <img src="{{asset ('img/logo.png')}}" alt="ロゴ画像" class="logo">
                </a>
            </div>
            <div class="center"></div>
            @guest
            <div class="header_menu">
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
        </div>
    </header>

    <div class="main">
        <h1>{{$categories->category}}</h1>

        <div class="products_list">
            @foreach($products as $row => $value)
            <div class="product">
                <a class="product_link" href="{{ route ('user.product.detail',['id'=> $value['id'] ] ) }}">
                    <div class="product_top">
                        <img src="{{asset ('storage/product_image'. $value->image_path)}}" alt="{{$value->image_path}}" class="product_img">
                    </div>
                    <div class="product_under">
                        <span>{{$value['name']}}</span>
                        &nbsp;&nbsp;
                        <span>¥{{ number_format($value['price']) }}</span>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
    </div>
</body>

</html>