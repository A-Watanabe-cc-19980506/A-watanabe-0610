<html>
    <head>
        <title>商品詳細</title>
        <link rel="stylesheet" href="{{ asset('/css/admin/product.css') }}">
        <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
    </head>
    <body>
        <div id="container">
            <lavel class="input_label" for="name">商品名</lavel>
            <input class="text_input_w100" type="text" id="name" value="{{ $products['name']}}">
            <lavel class="input_label" for="price">値段</lavel>
            <input class="text_input_w100" type="text" id="price" value="{{ $products['price']}}">
            <p class="label">カテゴリ</p>
            <span>{{ $products['category']}}</span>
            <p class="label" style="margin-top: 30px;">商品画像</p>
            <img src="{{ asset($products['image_path']) }}">
            </div>
    </body> 
</html>