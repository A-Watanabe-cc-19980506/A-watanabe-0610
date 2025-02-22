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
            <div class="products_tub_list">
            <input id="list" type="radio" name="tab_item" checked="">
                <label for="list">一覧</label>
                <input id="favorite" type="radio" name="tab_item">
                <label for="favorite">お気に入り</label>
                <input id="category" type="radio" name="tab_item">
                <label for="category">カテゴリ別</label>
            </div>
        </div>
    </header>
    <script src="{{ asset('js/Laravel.js') }}"></script>
</body>

</html>