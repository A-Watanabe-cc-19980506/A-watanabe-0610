<html>

<head>
    <title>No Name</title>
    <link rel="stylesheet" href="https://work.code-strategy.app/CSS/laravel/index/top.css">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>

    <header class="top_area">

        <div class="header_list">

            <!-- ロゴ -->
            <div class="start-section">
                <a href="{{ route('top') }}">
                    <img src="https://work.code-strategy.app/img/laravel_shopping/logo.png" class="logo">
                </a>
            </div>

            <div class="center-section"></div>

            <div class="end-section">
                <ul class="header_ul">

                    <li class="header_li">
                        <a class="li_a" href="{{ route('notification.index') }}">
                            お知らせ
                        </a>
                    </li>

                    @auth
                    @if((int)auth()->user()->role === \App\Models\User::ROLE_ADMIN)
                    <li class="header_li">
                        <a class="li_a" href="{{ route('admin.index') }}">管理画面</a>
                    </li>
                    @endif
                    <li class="header_li">
                        <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                            @csrf
                            <a class="li_a" href="#"
                                onclick="event.preventDefault(); this.closest('form').submit();">
                                ログアウト
                            </a>
                        </form>
                    </li>
                    @endauth

                </ul>
            </div>

        </div>

        <!-- タブ -->
        <div class="products_tub_list">

            <input id="list" type="radio" name="tab_item">
            <label class="tab_label" for="list">
                <a href="{{ route('top') }}">一覧</a>
            </label>

            <input id="favorite" type="radio" name="tab_item" checked>
            <label class="tab_label" for="favorite">お気に入り</label>

            <input id="category" type="radio" name="tab_item">
            <label class="tab_label" for="category">
                <a href="{{ route('category.show', 1) }}">カテゴリ別</a>
            </label>

        </div>

    </header>

    <!-- お気に入り一覧 -->
    <div class="products_list">
        @foreach ($favorites as $favorite)
        <div class="product_card">
            <a href="{{ route('product.show', $favorite->product->id) }}">
                <img src="{{ asset('storage/' . $favorite->product->image_path) }}" alt="{{ $favorite->product->name }}">
                <p>{{ $favorite->product->name }}　¥{{ number_format($favorite->product->price) }}</p>
            </a>
        </div>
        @endforeach
    </div>

</body>

</html>