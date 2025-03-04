<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="/css/style.css" rel="stylesheet">

    <title>No Name</title>
</head>

<body>
    <header>
        <div class="header_list">
            <a href="index">
            <img src="https://work.code-strategy.app/img/laravel_shopping/logo.png" alt="ロゴ画像" class="logo">
                </a>
            <div class="end_section">
                <ul class="header_url_ul">
                    <li class="header_url_li"><a href="information" class="li_link">お知らせ</a></li>

                    @if(Auth::check())
                    @if(Auth::user()->role === 1)
                    <li class="header_url_li"><a href="/admin" class="li_link">管理画面</a></li>
                    @endif
                    <li class="header_url_li"><a href="/logout" class="li_link">
                            <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                                @csrf
                                <button type="submit" class="li_link" style="background: none; border: none; cursor: pointer;">
                                    ログアウト
                                </button>
                            </form>
                        </a></li>
                    @else
                    <li class="header_url_li"><a href="/login" class="li_link">ログイン</a></li>
                    <li class="header_url_li"><a href="/register" class="li_link">会員登録</a></li>
                    @endif
                </ul>

            </div>
        </div>
    </header>
    <div class="tabs">
        <div class="tab active" onclick="changeTab(0)">一覧</div>
        <div class="tab" onclick="changeTab(1)">お気に入り</div>
        <div class="tab" onclick="changeTab(2)">カテゴリ別</div>
    </div>
    <div class="content active">
        <div class="product_list">
            @foreach ($products as $product)
            <div class="product_view">
                <a href="{{ route('productinfo', ['id' => $product->id]) }}">
                    <img src="{{ asset('storage/' . str_replace('public/', '', $product->image_path)) }}" alt="{{ $product->name }}" class="home_img">
                </a>
                <p>{{ $product->name }} \{{ number_format($product->price) }}</p>
            </div>
            @endforeach
        </div>
    </div>
    <div class="content">
        <div class="product_list">
            @if(auth()->user() && $favoriteProducts)
            @foreach ($favoriteProducts as $product)
            <div class="product_view">
                <a href="{{ route('productinfo', ['id' => $product->id]) }}">
                    <img src="{{ asset('storage/' . str_replace('public/', '', $product->image_path)) }}"
                        alt="{{ $product->name }}" class="home_img">
                </a>
                <p>{{ $product->name }} ¥{{ number_format($product->price) }}</p>
            </div>
            @endforeach
            @else
            <p>お気に入り機能はログインするとご利用できます。</p>
            @endif
        </div>
    </div>


    <div class="content">
        <div class="product_list">
            <div class="product_view_category">
                <a href="{{ route('category.fashion') }}">
                    <img src="{{ asset('img/category/fashion.jpg') }}" class="home_img">
                </a>
                <p>ファッション</p>
            </div>
            <div class="product_view_category">
                <a href="{{ route('category.hobby') }}">
                    <img src="{{ asset('img/category/toys.jpg') }}" class="home_img">
                </a>
                <p>ホビー</p>
            </div>
            <div class="product_view_category">
                <a href="{{ route('category.books') }}">
                    <img src="{{ asset('img/category/books.jpg') }}" class="home_img">
                </a>
                <p>書籍</p>
            </div>
        </div>
    </div>
    <script src="{{ asset('js/Laravel.js') }}"></script>
</body>

</html>