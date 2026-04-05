<html>

<head>
    <title>商品編集</title>

    <link rel="stylesheet" href="{{ asset('css/admin_product.css') }}">

    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>

    <div id="container">

        <form method="POST" action="{{ route('admin.product.update', $product->id) }}">
            @csrf

            <!-- カテゴリ -->
            <label class="input_label">カテゴリ</label>
            <br>

            <select class="text_input_w100" name="category_id" required>
                @foreach ($categories as $category)
                <option value="{{ $category->id }}"
                    @if($product->category_id == $category->id) selected @endif>
                    {{ $category->name }}
                </option>
                @endforeach
            </select>

            @error('category_id')
            <p style="color:red">・{{ $message }}</p>
            @enderror

            <br>

            <!-- 商品名 -->
            <label class="input_label">商品名</label>
            <br>

            <input class="text_input_w100"
                type="text"
                name="name"
                value="{{ old('name', $product->name) }}"
                required>

            @error('name')
            <p style="color:red">・{{ $message }}</p>
            @enderror

            <br>

            <!-- 価格 -->
            <label class="input_label">価格</label>
            <br>

            <input class="text_input_w100"
                type="number"
                name="price"
                value="{{ old('price', $product->price) }}"
                required
                min="1"
                max="999999999">

            @error('price')
            <p style="color:red">・{{ $message }}</p>
            @enderror

            <br>

            <!-- 商品画像-->
            <label class="input_label">商品画像</label>
            <br>

            @if($product->image_path)
            <img src="{{ asset('storage/' . $product->image_path) }}" width="200">
            @endif

            <br><br>

            <input type="file" name="image">

            @error('image')
            <p style="color:red">・{{ $message }}</p>
            @enderror

            <!-- 更新ボタン -->
            <input class="submit_btn"
                type="submit"
                value="更新">

        </form>

        <div class="back_btn">
            <a href="{{ route('admin.product.index') }}">戻る</a>
        </div>

    </div>

</body>

</html>