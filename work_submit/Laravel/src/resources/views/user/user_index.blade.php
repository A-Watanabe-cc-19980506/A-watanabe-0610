<!DOCTYPE html>
<html lang="ja">
    <head>
        <title>No Name</title>
        <link rel="stylesheet" href="{{ asset('/css/top.css') }}">
        <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
    </head>
    <body>
        <header class="top_area">

            <div class="header_list">

                <div class="start-section">
                <a href=""><img src="" alt="ロゴ画像" class="logo"></a>
                </div>

                <div class="center-section">
                </div>

                <div class="end-section">
                    @include('user.header')
                </div>

            </div>

            <div class="products_tub_list">
                <input id="list" type="radio" name="tab_item" checked="">
                <label class="tab_label" for="list">一覧</label>

                <input id="favorite" type="radio" name="tab_item">
                <label class="tab_label" for="favorite">お気に入り</label>

                <input id="category" type="radio" name="tab_item">
                <label class="tab_label" for="category">カテゴリ別</label>
            </div>
        </header>
        <div id="list_content">
            @foreach ($products as $product)
            <div>
                <a href="{{ route('product.show', $product->id) }}">
                    {{ $product->name }}（￥{{ $product->price }}）
                </a>
            </div>
            @endforeach
        </div>
        
        <script type="text/javascript" src="s"></script>
    
    </body>
</html>