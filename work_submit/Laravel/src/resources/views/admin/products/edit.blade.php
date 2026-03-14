<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>商品詳細</title>
    <link rel="stylesheet" href="{{ asset('css/admin/product_edit.css') }}">
</head>
<body>
    <div class="container">
        <form action="{{ route('admin.products.update', $product->id) }}" method="post" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="input_name">
                <label class="input_label">商品名</label>
                <input class="input_text" type="text" name="name" value="{{ old('name', $product->name) }}" required maxlength="255">
                @error('name')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>
            <div class="input_price">
                <label class="input_label">価格</label>
                <input class="input_text" type="number" name="price" value="{{ old('price', $product->price) }}" required min="1" max="999999999">
                @error('price')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>
            <div class="input_category">
                <label class="input_label">カテゴリ</label>
                <p>{{ $product->category->category }}</p>
            </div>
            <div class="input_image">
                <label class="input_label">商品画像</label>
                <img class="product_image" src="{{ asset('storage/'.$product->image_path) }}" alt="テスト">
            </div>
            <div class="btn_area">
                <input class="btn btn_submit" type="submit" value="更新">
            </div>
        </form>
        <a href="{{ route('admin.products.index') }}" class="btn btn_back">戻る</a>
    </div>
</body>
</html> 