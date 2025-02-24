@php
use App\Models\User;
@endphp

<html>

<head>
    <title>No Name</title>
    <link rel="stylesheet" href="{{ asset('css/user/product/category.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
    <!-- ヘッダー -->
    <header class="header_area">
        <div class="header_all">
            <!-- NoName -->
            <div class="no_name">
                <a href="{{route('top')}}">
                    <img src="{{ asset('img/logo.png') }}" alt="NoName画像" class="logo_img">
                </a>
            </div>
            <!-- ヘッダー中央 -->
            <div class="header_center"></div>
            <!-- ヘッダー右側 -->
            <div class="header_right">
                <ul class="header_ul">
                    <li class="header_li"><a class="header_item" href="{{ route('notification') }}">お知らせ</a></li>
                    @auth
                    @if (auth()->user()->role == User::ROLE_ADMIN)
                    <!-- 管理者でログインしている場合 -->
                    <li class="header_li">
                        <a class="header_item" href="{{ route('admin.index') }}">管理画面</a>
                    </li>
                    <li class="header_li">
                        <a class="header_item" href="{{ route('logout') }}">ログアウト</a>
                    </li>
                    @else
                    <!-- ユーザーでログインしている場合 -->
                    <li class="header_li">
                        <a class="header_item" href="{{ route('logout') }}">ログアウト</a>
                    </li>
                    @endif
                    @endauth
                    @guest
                    <!-- ログインしていない場合 -->
                    <li class="header_li"><a class="header_item" href="{{ route('getLogin') }}">ログイン</a></li>
                    <li class="header_li"><a class="header_item" href="{{ route('register') }}">会員登録</a></li>
                    @endguest
                </ul>
            </div>
        </div>
    </header>
    <!-- カテゴリごとの商品一覧 -->
    <div id="product_containers">
        <div id="content_list">
            <!-- カテゴリ名 -->
            <h1>{{$category->category}}</h1>
            <!-- 該当するカテゴリごとに商品を表示 -->
            @foreach ($products->chunk(3) as $productChunk)
            <div class="tab_content">
                @foreach ($productChunk as $product)
                <div class="three_containers">
                    <!-- 商品情報 -->
                    <a class="product_link" href="{{ route('product.detail', $product['id']) }}">
                        <div class="product_info">
                            <div class="product_top">
                                <img src="{{ asset('storage/' . $product->image_path) }}" alt="{{ $product->name }}"
                                    class="product_img">
                            </div>
                            <div class="product_bottom">
                                <span class="product_name">{{ Str::limit($product->name,8,'…') }}</span>
                                <span class="product_price">¥{{ $product->formatted_taxed_price }}</span>
                            </div>
                        </div>
                    </a>
                </div>
                @endforeach
            </div>
            @endforeach
        </div>
    </div>
</body>

</html>