<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>{{ $category->category ?? 'No Name' }}</title>
    <link rel="stylesheet" href="{{ asset('top.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>
<body>

<header class="top_area" style="height: 3rem;">
    <div class="header_list" style="padding-top: 8px;">
        <div class="start-section">
          <a href="{{ url('/') }}"><img src="https://work.code-strategy.app/img/laravel_shopping/logo.png"alt="ロゴ画像" class="logo"></a>
        </div>
        <div class="center-section"></div>
        <div class="end-section">
            <ul class="header_ul">
               　   <li class="header_li">
                      <a class="li_a" href="{{ route('notifications.list') }}">お知らせ</a>
                    </li>
                　@guest
                    <li class="header_li">
                      <a class="li_a" href="{{ route('login') }}">ログイン</a>
                    </li>
                    <li class="header_li">
                      <a class="li_a" href="{{ route('register') }}">会員登録</a>
                    </li>
                　@else
                     @if(Auth::user()->isAdmin()) 
                    <li class="header_li">
                    　<a class="li_a" href="{{ route('admin.index') }}">管理画面</a>
                    </li>
                　@endif
                    <li class="header_li">
                    　<form action="{{ route('logout') }}" method="POST" style="display:inline;">
                　@csrf
                    <button type="submit" class="li_a" style="background:none;border:none;padding:0;">ログアウト</button>
                    　</form>
            　　　   </li>
                　@endguest
            </ul>
        </div>
    </div>
</header>

<div id="container">
    <h1 style="text-align:center;">{{ $category->category }}</h1>

    @if($category->products->isEmpty())
        <p style="text-align:center;">このカテゴリには商品がありません。</p>
    @else
        <div class="triple_div_parent">
            @foreach($category->products as $product)
                <div class="triple_div_child">
                    <a class="product_link" href="{{ route('product.detail', $product->id) }}">
                        <div class="product_upper">
                            <div class="img_space"></div>
                             <img src="{{ asset('img/categories/' . $category->category_img_path) }}"class="product_img" alt="{{$category->category }}">
                            <div class="img_space"></div>
                        </div>
                        <div class="product_bottom">
                            <div class="img_space"></div>
                            <span>{{ $product->name }}</span>&nbsp;&nbsp;
                            <span class="product_price">
                               <span class="price">&yen;{{ number_format($product->price) }}</span>
                            </span>
                            <div class="img_space"></div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    @endif
</div>
</body>
</html>