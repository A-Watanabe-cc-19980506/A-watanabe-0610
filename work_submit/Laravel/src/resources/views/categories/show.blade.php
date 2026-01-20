<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>{{ $category->category }}の商品一覧</title>
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
</head>
<body>
    <header class="top_area">
    <div class="header_list header_list_2">
        {{--ロゴ--}}
        <div class="start-section">
            <a href="{{ route('home.index') }}">
                <img src="{{ asset('img/category/logo.png') }}" alt="ロゴ画像" class="logo">
            </a>
        </div>

        <div class="center-section"></div>

        {{--右--}}
        <div class="end-section">
            <ul class="header_ul">
                <li class="header_li">
                    <a class="li_a" href="{{ route('home.notifications.list') }}">お知らせ</a>
                </li>
                @auth
                   @if (auth()->user()->email === 'admin000@sample.com')
                      <li class="header_li">
                        <a class="li_a" href="{{ route('admin.index') }}">管理画面</a>
                      </li>
                   @endif
                   
                    <li class="header_li">
                      <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="li_a" id="logout_btn">ログアウト</button>
                      </form>
                    </li>
                @else
                    <li class="header_li">
                        <a class="li_a" href="{{ route('login') }}">ログイン</a>
                    </li>
                    <li class="header_li">
                        <a class="li_a" href="{{ route('register.index') }}">会員登録</a>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
    <div id="container">
        
     <h1>{{ $category->category }} </h1>

        <div id="list_content" class="slider_div">
            <div class="triple_div_parent">
                @foreach ($products as $product)
                <div class="triple_div_child">
                <a class="product_link" href="{{ route('home.products.show', $product) }}">
                    <div class="product_list_div">
                        <div class="product_upper">
                            <img src="{{ asset('storage/' . $product->image_path) }}" 
                             class="product_img">
                        </div>
                        <div class="product_bottom">
                            <span class="product_text">{{ $product->name }} ￥{{ number_format($product->price) }}</span>
                        </div>
                    </div>
                </a>
                </div>
               @endforeach
            </div>
        </div>
    </div>
</body>
</html>

