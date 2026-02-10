<!DOCTYPE html>
<html lang="ja">

<head>
    <title>No Name</title>
    <link rel="stylesheet" href="{{ asset('css/top.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
    <header class="top_area">
        <div class="header_list">
            <div class="start-section">
                <a href="{{ route('user.index') }}">
                    <img src="/img/category/logo.png" alt="ロゴ画像" class="logo">
                </a>
            </div>
            <div class="center-section"></div>
            <div class="end-section">
                <ul class="header_ul">
                    <li class="header_li">
                        <a class="li_a" href="{{ route('notices.index') }}">お知らせ</a>
                    </li>
                    @auth
                    @if(Auth::user()->role === \App\Models\User::ADMIN)

                    <li class="header_li">
                        <a class="li_a" href="{{ route('admin.index') }}">管理画面</a>
                    </li>
                    @endif
                    <li class="header_li">
                        <a class="li_a" href="{{ route('logout') }}">ログアウト</a>
                    </li>
                    @endauth
                    @guest
                    <li class="header_li">
                        <a class="li_a" href="{{ route('login') }}">ログイン</a>
                    </li>
                    <li class="header_li">
                        <a class="li_a" href="{{ route('register.index') }}">会員登録</a>
                    </li>
                    @endguest
                </ul>
            </div>
        </div>
    </header>
    <div id="container">
        <h1 class="center">{{ $category->category }}</h1>
        <div class="triple_div_parent">
            @foreach ($products as $product)
            <div class="triple_div_child">
                <a class="product_link" href="{{ route('products.show', $product->id) }}">
                    <div class="product_upper">
                        <div class="img_space"></div>
                        <img src="{{ asset('storage/' . $product->image_path) }}" class="product_img">
                        <div class="img_space"></div>
                    </div>
                    <div class="product_bottom">
                        <div class="img_space"></div>
                        <span>{{ $product->name }}</span>&nbsp;&nbsp;
                        <span class="product_price">¥{{ number_format($product->price) }}</span>
                        <div class="img_space"></div>
                    </div>
                </a>
            </div>
            @endforeach
        </div>

    </div>
</body>

</html>