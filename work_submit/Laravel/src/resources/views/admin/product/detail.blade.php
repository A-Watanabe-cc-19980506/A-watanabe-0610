<html>

<head>
    <title>商品詳細</title>
    <link rel="stylesheet" href="{{ asset('/css/admin_product.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
    <div id="container">
        <form method="post" action="{{ route('admin.product.update', $products->id) }}" enctype="multipart/form-data">
            {{ csrf_field() }}
            <label class="input_label" for="name">商品名</label>
            <br>
            <input class="text_input_w100" type="text" name="name" value="{{$products->name}}" maxlength="255" required>
            <div>
                @if($errors->has('name'))
                <li class=error>{{$errors->first('name')}}</li>
                @endif
            </div>
            <br>
            <label class="input_label" for="price">値段</label>
            <br>
            <input class="text_input_w100" type="number" name="price" min="0" max="999999999" value="{{$products->price}}" required>
            <div>
                @if($errors->has('price'))
                <li class=error>{{$errors->first('price')}}</li>
                @endif
            </div>
            <br>
            <label class="input_label" for="category_id">カテゴリ</label>
            <br>
            <p>{{$products->category}}</p>
            <br>
            <label class="input_label" for="image_path" style="margin-top:30px;">商品画像</label>
            <br>
            <img src="{{asset ('storage/product_image'. $products->image_path)}}" alt="{{$products->image_path}}" class="product_div">
            <br>
            <input class="submit_btn" type="submit" value="更新">
        </form>
        <div class="back_btn">
            <a href="{{ route('admin.product') }}">戻る</a>
        </div>
    </div>
</body>

</html>