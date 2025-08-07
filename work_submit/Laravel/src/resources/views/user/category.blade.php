<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
    <title>{{ $category->category }}</title>
    <link rel="stylesheet" href="{{ asset('css/home.css')}}?v={{ time() }}">
</head>

<body>
    <header class="top_area">
        <div class="header_list">
            <div class="start-section">
                <a href="{{route('home')}}">
                    <img src="{{ asset('img/logo.png') }}" alt="ロゴ画像" class="logo">
                </a>
            </div>
            <div class="center-section"></div>
            <div class="end-section">
                <ul class="header_ul">
                    <li class="header_li">
                        <a class="li_a" href="{{ route('notification.index') }}">お知らせ</a>
                    </li>
                    @auth
                    @if(auth()->user()->role === 1)
                    <li class="header_li">
                        <a class="li_a" href="{{ route('admin.index') }}">管理画面</a>
                    </li>
                    @endif
                    <li class="header_li">
                        <a class="li_a" href="{{ route('logout') }}">ログアウト</a>
                    </li>
                    @else
                    <li class="header_li"><a class="li_a" href="{{ route('login')}}">ログイン</a></li>
                    <li class="header_li"><a class="li_a" href="{{route('register')}}">会員登録</a></li>
                    @endauth
                </ul>
            </div>
        </div>
    </header>
    <div id="container">
        <h1 style="text-align:center;">{{ $category->category }}</h1>

        <div class="triple_div_parent">
            @foreach($products as $product)
            <div class="triple_div_child">
                <a class="product_link" href="{{ route('product.detail', $product->id) }}">
                    <div class="product_upper">
                        <div class="img_space"></div>
                        <img src="{{ asset('storage/product/' . $product->image_path) }}" class="product_img">
                        <div class="img_space"></div>
                    </div>
                    <div class="product_bottom">
                        <div class="img_space"></div>
                        <span>{{ \Illuminate\Support\Str::limit($product->name, 15, '…') }}</span>&nbsp;&nbsp;
                        <span class="product_price">¥{{ number_format($product->price * 1.1) }}</span>
                        <div class="img_space"></div>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
    </div>
</body>

</html>