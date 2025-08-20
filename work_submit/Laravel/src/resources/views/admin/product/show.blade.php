<html>

<head>
    <title>商品詳細一覧</title>
    <link rel="stylesheet" href="{{ asset('/css/admin_product.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
    <div id="container">
        <form method="post" action="{{ route('admin.product.update',$product->id)}}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <label class="input_label" for="product_name">商品名</label>
            <br>
            <input class="text_input_w100" type="text" name="product_name" value="{{old('product_name', $product->product_name)}}"  required maxlength="255">
            <br>
            <label class="input_label" for="price">値段</label>
            <br>
            <input class="text_input_w100" type="number" name="price" min="0" max="999999999" value="{{old('price', $product->price)}}">
            <br>
            <label class="input_label" for="category_id">カテゴリ</label>
            <br>
            <p>{{ $product->category->name }}</p>
            <input type="hidden" name="category_id" value="{{ $product->category_id }}">
            <br>
            <label class="input_label" for="image_path">商品画像</label>
            <br>
            @if($product->image_path)
            <img src="{{asset('storage/' . $product->image_path) }}" class="product_div" alt="商品画像">
            @endif
            <br>
            <input class="submit_btn" type="submit" value="更新">
        </form>
        <div class="back_btn">
            <a href="{{ route('admin.product.index') }}">戻る</a>
        </div>
    </div>
</body>

</html>