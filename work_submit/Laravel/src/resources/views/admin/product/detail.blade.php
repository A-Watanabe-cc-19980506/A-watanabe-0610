<html>

<head>
    <title>商品詳細</title>
    <link rel="stylesheet" href="{{ asset('/css/admin/product/admin_product_detail.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
    <div id="container">
        <!-- 商品詳細フォーム -->
        <form method="POST" action="{{ route('admin.product.update', $product->id) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <!-- 商品名 -->
            <label class="label_item" for="name">商品名</label>
            <input class="entry_item" type="text" name="name" value="{{ $product['name']}}" maxlength="255" required>
            @error('name')
            <li class="alert alert_danger">{{$message}}</li>
            @enderror
            <br>
            <!-- 値段 -->
            <label class="label_item" for="price">値段</label>
            <input class="entry_item" type="number" name="price" value="{{ $product['price']}}" min="0" max="999999999"
                required>
            @error('price')
            <li class="alert alert_danger">{{$message}}</li>
            @enderror
            <br>
            <!-- カテゴリ -->
            <label class="label_item" for="category_id">カテゴリ</label>
            <div>{{ $product['category']}}</div>
            <br>
            <!-- 商品画像 -->
            <label class="label_item" for="image_path">商品画像</label><br>
            <img src="{{ asset('storage/' . $product['image_path'])}}" alt="{{$product['name']}}" class="img">
            <!-- 更新ボタン -->
            <input class="button" type="submit" value="更新">
        </form>
        <!-- 戻るボタン -->
        <div class="back">
            <a href="{{route('admin.product.list')}}" class="back_link">戻る</a>
        </div>
    </div>
</body>

</html>