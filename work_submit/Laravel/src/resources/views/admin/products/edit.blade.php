{{-- resources/views/admin/products/edit.blade.php --}}
<html>

<head>
    <title>商品編集</title>
    <link rel="stylesheet" href="{{ asset('/css/admin_product.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
    <div id="container">
        {{-- 編集フォーム --}}
        <form method="post" action="{{ route('admin.products.update', $product->id) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            {{-- 商品名 --}}
            <label class="input_label" for="name">商品名</label>
            <input type="text" class="text_input_w100" name="name" id="name" value="{{ old('name', $product->name) }}" required maxlength="255">
            @error('name')
            <div class="error_msg">{{ $message }}</div>
            @enderror
            <br>

            {{-- 価格 --}}
            <label class="input_label" for="price">値段</label>
            <input type="number" class="text_input_w100" name="price" id="price" value="{{ old('price', $product->price) }}" required min="0" max="999999999">
            @error('price')
            <div class="error_msg">{{ $message }}</div>
            @enderror
            <br>

            {{-- カテゴリ（表示だけ） --}}
            <p class="label">カテゴリ</p>
            <span>{{ $product->category->category }}</span>
            <input type="hidden" name="category_id" value="{{ $product->category_id }}">
            <br>

            {{-- 商品画像（表示だけ） --}}
            <p class="label">商品画像</p>
            <img src="{{ asset('storage/' . $product->image_path) }}" alt="{{ $product->name }}" class="product_div">
            <br>

            {{-- 更新ボタン --}}
            <input class="submit_btn" type="submit" value="更新">
        </form>

        {{-- 戻るボタン --}}
        <div class="back_btn">
            <a href="{{ route('admin.products.index') }}">戻る</a>
        </div>
    </div>
</body>

</html>