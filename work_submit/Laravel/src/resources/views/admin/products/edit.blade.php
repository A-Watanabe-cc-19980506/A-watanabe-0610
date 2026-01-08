<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>商品編集</title>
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
                   value="{{ old('name', $product->name) }}" required maxlength="255">
            <br>

            <label class="input_label" for="price">値段</label>
            <input type="number" class="text_input_w100" name="price" id="price"
                   value="{{ old('price', $product->price) }}" required min="0" max="999999999">
            <br>

            <label class="input_label" for="category_id">カテゴリ</label>
            <select class="text_input_w100" name="category_id" required>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}"
                        {{ $category->id == old('category_id', $product->category_id) ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            <br>

            <p class="label" style="margin-top:30px;">現在の画像</p>
            @if($product->image_path)
                <img src="{{ asset('storage/' . $product->image_path) }}" alt="商品画像" class="product_div">
            @else
                <p>画像なし</p>
            @endif
            <br>

            <label class="input_label" for="image">新しい画像（任意）</label>
            <input type="file" name="image" id="image" class="text_input_w100">
            <br>

            <input class="submit_btn" type="submit" value="更新">
        </form>

        <div class="back_btn">
            <a href="{{ route('admin.products.index') }}">戻る</a>
        </div>

    </div>
</body>
</html>

