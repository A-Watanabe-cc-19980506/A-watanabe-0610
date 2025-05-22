<html>

<head>
    <title>商品詳細</title>
    <link rel="stylesheet" href="{{ asset('/css/admin_product.css') }}">
    <meta name="viewport" contet="width=device-width, initial-scale=1.0, minimum-scale=1.0">
</head>

<body>
    <div class="container">
        <form method="post" action="{{route('admin.product.update', ($products->id)) }}" enctype="multipart/form-data">
            @csrf
            <label class="input_label" for="name">商品名</label>
            <input type="text" class="text_input_w100" name="name" id="name" value="{{ $products['name'] }}" required
                maxlength="255">
            <p style="color:red;">
                @error('name')
                    {{ $message }}
                @enderror
            </p>
            <br>
            <label class="label" for="price">値段</label>
            <input type="number" class="text_input_w100" name="price" id="price" value="{{ $products['price'] }}"
                required min="0" max="999999999">
            <p style="color:red;">
                @error('price')
                    {{ $message }}
                @enderror
            </p>
            <br>
            <p class="label">カテゴリ</p>
            <span>{{ $products['category'] }}</span>
            <br>
            <p class="label" style="margin-top:30px">商品画像</p>
            <img src="{{ Storage::url($products->image_path) }}" alt="" class="product_div"><br>
            <input class="submit_btn" type="submit" value="更新">
        </form>
        <div class="back_btn">
            <a href="{{ route('admin.product.list_p.redirect') }}">戻る</a>
        </div>
    </div>
</body>

</html>