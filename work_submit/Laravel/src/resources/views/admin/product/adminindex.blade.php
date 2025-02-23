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
            <img src="https://work.code-strategy.app/img/laravel_shopping/logo.png" alt="ロゴ画像" class="logo">
            <div class="end_section">
                <ul class="header_url_ul">
                    <li class="header_url_li"><a href="/information" class="li_link">お知らせ</a></li>
                    <li class="header_url_li"><a href="/admin" class="li_link">管理画面</a></li>
                    <li class="header_url_li">
                        <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                            @csrf
                            <button type="submit" class="li_link" style="background: none; border: none; cursor: pointer;">
                                ログアウト
                            </button>
                        </form>
                    </li>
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

    @foreach ($products as $product)
            <li>{{ $product->name }}</li>
        
        <a href="{{ route('admin.product.productdetail', $product->id) }}">test</a>
        @endforeach
    </div>
    <div class="content">タブ2の内容</div>
    <div class="content">タブ3の内容</div>
    <script src="{{ asset('js/Laravel.js') }}"></script>
</body>

</html>