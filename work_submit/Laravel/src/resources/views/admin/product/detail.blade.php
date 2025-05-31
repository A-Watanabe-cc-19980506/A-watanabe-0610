<html>

<head>
    <title>商品詳細</title>
    <link rel="stylesheet" href="{{ asset('css/admin_product.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
    <div id="container">
        <form method="post" action="{{ route("admin.product.update", $products->id) }}" enctype="multipart/form-data">
            @csrf
            <label class="input_label" for="name">商品名</label>
            <input type="text" class="text_input_w100" name="name" id="name" value="{{ $products->name }}" required=""
                maxlength="255">
            @error('name')
                <li class="error_msg">
                    {{ $message }}
                </li>
            @enderror
            <br>
            <label class="input_label" for="price">値段</label>
            <input type="number" class="text_input_w100" name="price" id="price" value="{{ $products->price }}"
                required="" min="0" max="999999999">
            @error('price')
                <li class="error_msg">
                    {{ $message }}
                </li>
            @enderror
            <br>
            <p class="label">カテゴリ</p>
            <span>ファッション</span>
            <input type="hidden" name="category_id" value="{{$products->category_id}}">
            <input type="hidden" name="image_path" value="{{$products->image_path}}">
            <br>
            <p class="label" style="margin-top:30px;">商品画像</p>
            <img src="{{ asset('storage/' . $products->image_path) }}" alt="{{ $products->image_path }}"
                class="product_div">
            <br>
            <input class="submit_btn" type="submit" value="更新">
        </form>
        <div class="back_btn">
            <a href="{{ route('admin.product.list') }}">戻る</a>
        </div>
    </div>
</body>

</html>