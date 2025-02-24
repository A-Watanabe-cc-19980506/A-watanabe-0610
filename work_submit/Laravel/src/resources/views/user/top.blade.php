@php
use App\Models\User;
@endphp
<html>

<head>
    <title>No Name</title>
    <link rel="stylesheet" href="{{ asset('css/user/top.css') }}">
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
        <!-- タブ -->
        <div class="products_tub_list">
            <input id="list" type="radio" name="tab_item" checked="">
            <label class="tab_label" for="list">一覧</label>
            <input id="favorite" type="radio" name="tab_item">
            <label class="tab_label" for="favorite">お気に入り</label>
            <input id="category" type="radio" name="tab_item">
            <label class="tab_label" for="category">カテゴリ別</label>
        </div>
    </header>
    <div id="product_containers">
        <!-- 一覧 -->
        <div id="content_list">
            @foreach ($products->chunk(3) as $productChunk)
            <div class="tab_content">
                @foreach ($productChunk as $product)
                <div class="three_containers">
                    <!-- 商品情報 -->
                    <a class="product_link" href="{{ route('product.detail', $product->id) }}">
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
        <!-- お気に入り -->
        <div id="content_favorite" style="display: none;">
            <!-- ログインしていない場合 -->
            @guest
            <div>お気に入り機能はログインするとご利用できます。</div>
            @endguest
            <!-- ログインしている場合 -->
            @auth
            <!-- お気に入りがない場合 -->
            @if ($favoriteList->isEmpty())
            <div>お気に入り登録されている商品はありません。</div>
            @else
            <!-- お気に入りがある場合 -->
            <div id="content_list">
                @foreach ($favoriteList->chunk(3) as $favoriteChunk)
                <div class="tab_content">
                    @foreach ($favoriteChunk as $favorite)
                    <div class="three_containers">
                        <!-- お気に入りした商品の商品情報 -->
                        <a class="product_link" href="{{ route('product.detail', $favorite->id) }}">
                            <div class="product_info">
                                <div class="product_top">
                                    <img src="{{ asset('storage/' . $favorite->image_path) }}"
                                        alt="{{ $favorite->name }}" class="product_img">
                                </div>
                                <div class="product_bottom">
                                    <span class="product_name">{{ Str::limit($favorite->name,8,'…') }}</span>
                                    <span class="product_price">¥{{ $favorite->formatted_taxed_price }}</span>
                                </div>
                            </div>
                        </a>
                    </div>
                    @endforeach
                </div>
                @endforeach
            </div>
            @endif
            @endauth
        </div>
        <!-- カテゴリ -->
        <div id="content_category">
            @foreach ($categories->chunk(3) as $categoryChunk)
            <div class="tab_content">
                @foreach ($categoryChunk as $category)
                <div class="three_containers">
                    <!-- カテゴリごとの商品情報 -->
                    <a class="product_link" href="{{ route('category', $category['id']) }}">
                        <div class="product_top">
                            <div class="img_space"></div>
                            <!-- assetで画像パス参照するためpublic除去 str_replace-->
                            <img src="{{ asset(str_replace('public/', '', $category->category_img_path)) }}"
                                class="product_img">
                            <div class="img_space"></div>
                        </div>
                        <div class="product_bottom">
                            <div class="img_space"></div>
                            <span>{{ $category['category']}}</span>
                            <div class="img_space"></div>
                        </div>
                    </a>
                </div>
                @endforeach
            </div>
            @endforeach
        </div>
    </div>
    <script src="{{ asset('js/top.js') }}"></script>
</body>

</html>