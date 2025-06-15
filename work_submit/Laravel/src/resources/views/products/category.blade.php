<html>
<head>
    <title>No Name</title>
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0 minimum-scale=1.0">
</head>
<body>
      <header class="top_area">
        <div class="header_list">
            <div class="start-section">
                <a href="{{ route('home') }}">
                <img src="{{ asset('img/category/logo.png') }}" alt="ロゴ画像" class="logo">
                </a>
            </div>
        <div class="center-section"></div>
        <div class="end-section">
            <ul class="header_ul">
                <li class="header_li">
                    <a class="li_a" href="{{ route('admin.notifications.index') }}">お知らせ</a>
                </li>
                <li class="header_li">
                    <a class="li_a" href="{{ route('admin.index') }}">管理画面</a>
                </li>
                <li class="header_li">
        <form method="POST" action="{{ route('logout') }}" style="display:inline;">
        @csrf
        <button type="submit" class="li_a" style="background:none; border:none; padding:0; color:inherit; cursor:pointer;">
            ログアウト
        </button>
    </form>
</li>
            </ul>
        </div>
    </div>
    </header>
    <div id="container">
        <h1 style="text-align: center;">{{ $category->category ?? '未設定' }}</h1>
        <div class="triple_div_parent">
            @forelse($products as $product)
                <div class="triple_div_child">
                    <a class="product_link" href="{{ route('product.show', $product->id) }}">
                        <div class="product_upper">
                            <div class="img_space"></div>
                            @if($product->image_path)
                                <img src="{{ asset($product->image_path) }}" class="product_img">
                                <div class="img_space"></div>
                            @endif
                        </div>
                        <div class="product_bottom">
                            <div class="img_space"></div>
                            <span>{{ $product->name }}</span>
                            <span class="product_price">¥{{ number_format($product->price) }}</span>
                            <div class="img_space"></div>
                        </div>
                    </a>
                </div>
            @empty
            @endforelse
         </div>
    </div>
</body>
</html>