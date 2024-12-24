<html>

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('/css/admin_product.css') }}">
    <title>商品詳細</title>
</head>

<body>
    <div id="container">
        <form method="post" action="{{ route('admin.productUpdate') }}" enctype="multipart/form-data">
            @csrf
            <label class="input_label" for="name">商品名</label>
            <input type="text" class="text_input_w100" name="name" value="{{ $product->name }}" required
                maxlength="255">
            @error('name')
                <div>
                    <li class="error_msg">{{ $errors->first('name') }}</li>
                </div>
            @enderror
            <br>
            <label class="input_label" for="price">値段</label>
            <input type="number" class="text_input_w100" name="price" value="{{ $product->price }}" required
                min="0" max="999999999">
            @error('price')
                <div>
                    <li class="error_msg">{{ $errors->first('price') }}</li>
                </div>
            @enderror
            <br>
            <p class="label">カテゴリ</p>
            <span>{{ $product->category }}</span>
            <input type="hidden" name="id" value="{{ $product->id }}">
            <br>
            <p class="label" style="margin-top:30px">商品画像</p>
            <img src="{{ asset('storage/' . $product->image_path) }}" alt="{{ $product->name }}" class="product_div">
            <br>
            <input class="submit_btn" type="submit" value="更新">
        </form>
        <div class="back_btn">
            <a href="{{ route('admin.showProductIndex') }}">戻る</a>
        </div>
    </div>
</body>

</html>
