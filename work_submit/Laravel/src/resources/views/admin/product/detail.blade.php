<html>
    <head>
        <title>商品詳細</title>
        <link rel="stylesheet" href="{{ asset('/css/admin/product.css') }}">
        <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
    </head>
    <body>
        <div id="container">
            <form method="post" action="{{ route('admin.product.update', $products['id']) }}"> 
                @csrf
                <label class="input_label" for="name">商品名</label>
                <input class="text_input_w100" type="text" name="name" id="name" required maxlength="255" value="{{ $products['name'] }}">
                <label class="input_label" for="price">値段</label>
                <input class="text_input_w100" type="text" name="price" id="price" required minlength="1" maxlength="9" value="{{ $products['price'] }}">
                <p class="label">カテゴリ</p>
                <span>{{ $products['category'] }}</span>
                <p class="label" style="margin-top: 30px;">商品画像</p>
                <img src="{{ asset($products['image_path']) }}" class="product_div">
                <input class="submit_btn" type="submit" value="更新">
            </form>
            <div class="back_btn">
                <a href="{{ route('admin.product.list') }}">戻る</a>
            </div>
        </div>
    </body>
</html>