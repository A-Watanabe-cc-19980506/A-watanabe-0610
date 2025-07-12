<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>No Name</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/shop.css') }}">
</head>
<body>
    <header id="top_area_product">
        <div id="header_list_product">
            <div class="logo_section">
                <p>No name</p>
            </div>
            <div class="null_section"></div>
            <div class="nav_section">
                <ul class="nav_list">
                    <li class="header_li"><a class="li_a" href="{{ route('notification.list') }}">お知らせ</a></li>
                    @auth
                        @if (Auth::user()->role === \App\Models\User::ROLE_ADMIN)
                            <li class="header_li"><a class="li_a" href="{{ route('admin.index') }}">管理画面</a></li>
                            <li class="header_li"><a class="li_a" href="{{ route('logout.shop') }}">ログアウト</a></li>
                        @else                                
                            <li class="header_li"><a class="li_a" href="{{ route('logout.shop') }}">ログアウト</a></li>
                        @endif
                    @else
                        <li class="header_li"><a class="li_a" href="{{ route('login') }}">ログイン</a></li>
                        <li class="header_li"><a class="li_a" href="{{ route('register.form') }}">会員登録</a></li>
                    @endauth
                </ul>
            </div>
        </div>
    </header>
    <main>
        <div class="container" >  
            <h1 class="category_title">{{$category->category}}</h1>
            <div class="list_section" id="favorite_section">
                @foreach($products as $product)
                    <div class="product_content">
                        <a class="product_link" href="{{route('shop.show', ['product' => $product->id])}}">
                            <div class="product_link_div">
                                <div class="product_img">
                                    <img src="{{ asset('storage/' . $product->image_path) }}" alt="現在の商品画像" class="current-image">
                                </div>
                                <div class="product_info">
                                    <div class="product_name">{{ $product->name }}</div>
                                    <div class="product_price">¥{{round($product->price * 1.1)}}</div>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </main>


</body>
</html>