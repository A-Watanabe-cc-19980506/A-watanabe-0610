<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <title>商品詳細</title>
    <link rel="stylesheet" href="{{ asset('css/admin_product.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
    <div id="container">

        <form method="POST" action="{{ route('admin.products.update', $product->id) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <label class="input_label" for="name">商品名</label>
            <input type="text" class="text_input_w100" name="name" id="name"
                value="{{ old('name', $product->name) }}" maxlength="255" required>
            @error('name')
            <p class="error_msg">{{ $message }}</p>
            @enderror
            <br>

            <label class="input_label" for="price">値段</label>
            <input type="number" class="text_input_w100" name="price" id="price"
                value="{{ old('price', $product->price) }}" required>
            @error('price')
            <p class="error_msg">{{ $message }}</p>
            @enderror
            <br>

            <p class="label">カテゴリ</p>
            <span>{{ $product->category->category ?? '未設定' }}</span>
            <input type="hidden" name="category_id" value="{{ $product->category_id }}">
            @error('category_id')
            <p class="error_msg">{{ $message }}</p>
            @enderror
            <br>

            <p class="label" style="margin-top:30px;">商品画像</p>

            @if($product->image_path)
            <img src="{{ asset('storage/' . $product->image_path) }}"
                alt="{{ $product->name }}" class="product_div">
            @else
            <p>画像なし</p>
            @endif

            <input type="file" id="file" name="image_path" class="form-control" style="margin-top:10px;" accept="image/*">
            @error('image_path')
            <p class="error_msg">{{ $message }}</p>
            @enderror
            <br>
            <img id="preview" style="max-width: 200px; display: none; margin-top: 10px;">
            <input class="submit_btn" type="submit" value="更新">
        </form>

        <div class="back_btn">
            <a href="{{ route('admin.products.index') }}">戻る</a>
        </div>

    </div>
</body>

</html>