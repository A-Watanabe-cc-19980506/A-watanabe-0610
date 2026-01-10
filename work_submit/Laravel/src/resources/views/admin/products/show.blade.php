<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>商品更新</title>
    <link rel="stylesheet" href="{{ asset('/css/admin_show.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>
<body>
<div id="container">

    <form method="POST" action="{{ route('admin.products.update', $product) }}">
        @csrf
        @method('PUT')

        {{-- 商品名 --}}
        <label class="input_label">商品名</label>
        <input class="text_input_w100" type="text" name="name"
        value="{{ old('name', $product->name) }}" required maxlength="255">

        {{-- 値段 --}}
        <label class="input_label">値段</label>
        <input class="text_input_w100" type="number" name="price"
        value="{{ old('price', $product->price) }}" required min='0' max="999999999">

        {{-- カテゴリ（表示のみ） --}}
        <label class="input_label">カテゴリ</label>
        <p>{{ $product->category->category }}</p>
        <br>

        {{-- 商品画像（表示のみ） --}}
        <label class="input_label">商品画像</label>
        <div class="product_div">
            <img src="{{ asset('storage/' . $product->image_path) }}" 
            alt="商品画像" width="200">
        </div>
        <input class="submit_btn" type="submit" value="更新">
    </form>
    <div class="back_btn">
        <a href="{{ route('admin.products.index') }}">戻る</a>
    </div>
</div>
</body>
</html>