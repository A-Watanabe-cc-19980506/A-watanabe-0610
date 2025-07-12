<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>No name</title>
    <link rel="stylesheet" href="{{ asset('css/shop.css') }}">
</head>
<body>
    <header class="top_area">
        <div class="header_list">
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
        <div class="header_tub">
            <input id="product" type="radio" name="list" checked>
            <label for="product" class="list_label">一覧</label>
            <input id="favorite" type="radio" name="list">
            <label for="favorite" class="list_label">お気に入り</label>
            <input id="category" type="radio" name="list">
            <label for="category" class="list_label">カテゴリ別</label>
        </div>
    </header>
    <main>
        <div class="container">
            <!-- 一覧画面 -->
            <div class="list_section" id="product_section">
                @foreach ($products as $product)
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
            <!-- お気に入り画面 -->
            <div class="list_section" id="favorite_section">
                @auth
                    @forelse ($favorites as $favorite)
                        <div class="product_content">
                            <a class="product_link" href="{{route('shop.show', ['product' => $favorite->product->id])}}">
                                <div class="product_link_div">
                                    <div class="product_img">
                                        <img src="{{ asset('storage/' . $favorite->product->image_path) }}" alt="現在の商品画像" class="current-image">
                                    </div>
                                    <div class="product_info">
                                        <div class="product_name">{{ $favorite->product->name }}</div>
                                        <div class="product_price">¥{{round($favorite->product->price * 1.1)}}</div>
                                    </div>
                                </div>
                            </a>
                        </div>
                    @empty
                        <p>お気に入り登録されている商品はありません。</p>
                    @endforelse
                @endauth
                @guest
                <div>お気に入り機能はログインするとご利用できます。</div>
                @endguest
            </div>
            <!-- カテゴリ別画面 -->
            <div class="list_section" id="category_section">
                @foreach ($categories as $category)
                    <div class="product_content">
                        <a class="product_link" href="{{route('category.list', ['category' => $category->id])}}">
                            <div class="product_link_div">
                                <div class="product_img">
                                    <img src="{{ asset($category->category_img_path) }}" alt="現在の商品画像" class="current-image">
                                </div>
                                <div class="product_info">
                                    <div>{{ $category->category }}</div>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </main>
<script src="{{ asset ('js/shop.js') }}"></script>
</body>
</html>

