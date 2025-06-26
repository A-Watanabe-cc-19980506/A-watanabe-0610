<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>No Name</title>
    <link rel="stylesheet" href="{{ asset('css/top.css') }}">
</head>

<body>
    <header class="top_area" style="height:3rem;">
        <div class="header_list" style="padding-top: 8px;">
            <div class="start-section">
                <a href="{{route('user.top')}}">
                    <img src="{{ asset('img/logo.png') }}" alt="ロゴ画像" class="logo">
                </a>
            </div>
            <div class="center-section">
            </div>
            <div class="end-section">
                <ul class="header_ul">
                    @if(!auth()->check())
                    <li class="header_li"><a class="li_a" href="">お知らせ</a></li>
                    <li class="header_li"><a class="li_a" href="{{route('login')}}">ログイン</a></li>
                    <li class="header_li"><a class="li_a" href="{{route('register.input')}}">会員登録</a></li>
                    @elseif(auth()->user()->role==1)
                    <li class="header_li"><a class="li_a" href="{{route('admin.notification.top')}}">お知らせ</a></li>
                    <li class="header_li"><a class="li_a" href="{{route('admin.index')}}">管理画面</a></li>
                    <li class="header_li"><a class="li_a" href="{{route('logout.exec')}}">ログアウト</a></li>
                    @elseif(auth()->user()->role==0)
                    <li class="header_li"><a class="li_a" href="">お知らせ</a></li>
                    <li class="header_li"><a class="li_a" href="{{route('logout.exec')}}">ログアウト</a></li>
                    @endif
                </ul>
            </div>
        </div>
    </header>
    <div id="container">
        <h1 style="text-align:center;">{{$category->category}}</h1>
        @foreach($products as $product)
        @if ($loop->index % 3 == 0)
        <div class="triple_div_parent">
            @endif
            <div class="triple_div_child">
                <a class="product_link" href="{{route('user.product.detail',$product->id)}}">
                    <div class="product_upper">
                        <div class="img_space"></div>
                        <img src="{{asset('storage/' . $product->image_path) }}" class="product_img">
                        <div class="img_space"></div>
                    </div>
                    <div class="product_bottom">
                        <div class="img_space"></div>
                        <span>{{Str::limit($product->name, 10, '...')}}</span>&nbsp;&nbsp;
                        <span class="product_price">&yen;{{number_format($product->getTaxedPriceAttribute())}}</span>
                        <div class="img_space"></div>
                    </div>
                </a>
            </div>
            @if ($loop->index % 3 == 2 || $loop->last)
        </div>
        @endif
        @endforeach

    </div>
</body>

</html>