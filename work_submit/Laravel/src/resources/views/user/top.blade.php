<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>No Name</title>
    <link rel="stylesheet" href="{{ asset('css/top.css') }}">
</head>

<body>
    <header class="top_area">
        <div class="header_list">
            <div class="start-section">
                <a href="{{route('user.top')}}">
                    <img src="{{ asset('img/logo.png') }}" alt="ロゴ画像" class="logo">
                </a>
            </div>
            <div class="center-section"></div>
            <div class="end-section">
                <ul class="header_ul">
                    @if(!auth()->check())
                    <li class="header_li"><a class="li_a" href="{{route('user.notification.list')}}">お知らせ</a></li>
                    <li class="header_li"><a class="li_a" href="{{route('login')}}">ログイン</a></li>
                    <li class="header_li"><a class="li_a" href="{{route('register.input')}}">会員登録</a></li>
                    @elseif(auth()->user()->role==1)
                    <li class="header_li"><a class="li_a" href="{{route('user.notification.list')}}">お知らせ</a></li>
                    <li class="header_li"><a class="li_a" href="{{route('admin.index')}}">管理画面</a></li>
                    <li class="header_li"><a class="li_a" href="{{route('logout.exec')}}">ログアウト</a></li>
                    @elseif(auth()->user()->role==0)
                    <li class="header_li"><a class="li_a" href="{{route('user.notification.list')}}">お知らせ</a></li>
                    <li class="header_li"><a class="li_a" href="{{route('logout.exec')}}">ログアウト</a></li>
                    @endif
                </ul>
            </div>
        </div>
        <div class="products_tub_list">
            <input id="list" type="radio" name="tab_item" checked>
            <label class="tab_label" for="list">一覧</label>
            <input id="favorite" type="radio" name="tab_item">
            <label class="tab_label" for="favorite">お気に入り</label>
            <input id="category" type="radio" name="tab_item">
            <label class="tab_label" for="category">カテゴリ別</label>
        </div>
    </header>
    <div id="container">
        <!-- 一覧 -->
        <div id="list_content">
            @foreach($products as $product)
            @if ($loop->index % 3 == 0)
            <div class="triple_div_parent">
                @endif
                <div class="triple_div_child">
                    <a class="product_link" href="{{route('user.product.detail',$product->id)}}">
                        <div class="product_list_div">
                            <div class="product_upper">
                                <img src="{{asset('storage/' . $product->image_path) }}" class="product_img">
                            </div>
                            <div class="product_bottom">
                                <span class="product_name">{{Str::limit($product->name, 10, '...')}}</span>
                                <span class="product_price">&yen;{{number_format($product->getTaxedPriceAttribute())}}</span>
                            </div>
                        </div>
                    </a>
                </div>
                @if ($loop->index % 3 == 2 || $loop->last)
            </div>
            @endif
            @endforeach
        </div>
        <!-- お気に入り -->
        <div id="favorite_content" class="display_none">
            @auth
            @if($favorites->isEmpty())

            <p>お気に入り登録されている商品はありません。</p>

            @else
            @foreach($favorites as $favorite)
            @if ($loop->index % 3 == 0)
            <div class="triple_div_parent">
                @endif
                <div class="triple_div_child">
                    <a class="product_link" href="{{route('user.product.detail',$favorite->product->id)}}">
                        <div class="product_list_div">
                            <div class="product_upper">
                                <img src="{{asset('storage/' . $favorite->product->image_path) }}" class="product_img">
                            </div>
                            <div class="product_bottom">
                                <span class="product_name">{{Str::limit($favorite->product->name, 10, '...')}}</span>
                                <span class="product_price">&yen;{{number_format($favorite->product->getTaxedPriceAttribute())}}</span>
                            </div>
                        </div>
                    </a>
                </div>
                @if ($loop->index % 3 == 2 || $loop->last)
            </div>
            @endif
            @endforeach
            @endif
            @endauth
            @guest

            <p>お気に入り機能はログインするとご利用できます。</p>

            @endguest
        </div>
        <!-- カテゴリ別 -->
        <div id="category_content" class="display_none">
            <div class="triple_div_parent">
                @foreach($categories as $category)
                <div class="triple_div_child">
                    <a class="product_link" href="{{route('user.product.category',$category->id)}}">
                        <div class="product_upper">
                            <img src="{{ asset($category->category_img_path) }}" alt="{{$category->category}}" class="product_img">
                        </div>
                        <div class="product_bottom">
                            <span class="product_name">{{$category->category}}</span>
                        </div>
                    </a>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <script src="{{ asset('/js/top.js') }}"></script>
</body>

</html>