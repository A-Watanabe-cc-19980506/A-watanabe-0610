<html>

<head>
    <title>商品追加</title>
    <link rel="stylesheet" href="{{ asset('/css/admin_product.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
    <div id="container">
        <form method="POST" action={{ route('admin.productAdd') }} enctype="multipart/form-data">
            @csrf
            <label class="input_label" for="category_id">カテゴリ</label>
            <br>
            <select class="text_input_w100" name="category_id" value="{{ old('category_id') }}" required>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->category }}</option>
                @endforeach
            </select>
            @error('category_id')
                <div>
                    <li class="error_msg">{{ $errors->first('category_id') }}</li>
                </div>
            @enderror
            <br>
            <label class="input_label" for="name">商品名</label>
            <br>
            <input class="text_input_w100" type="text" name="name" maxlength="255" value="{{ old('name') }}"
                required>
            @error('name')
                <div>
                    <li class="error_msg">{{ $errors->first('name') }}</li>
                </div>
            @enderror
            <br>
            <label class="input_label" for="price">価格</label>
            <br>
            <input class="text_input_w100" type="number" name="price" min="0" max="999999999"
                value="{{ old('price') }}" required>
            @error('price')
                <div>
                    <li class="error_msg">{{ $errors->first('price') }}</li>
                </div>
            @enderror
            <br>
            <label class="input_label" for="image_path">商品画像</label>
            <br>
            <input type="file" id="file" name="image_path" class="form-control" value="{{ old('image_path') }}"
                required>
            @error('image_path')
                <div>
                    <li class="error_msg">{{ $errors->first('image_path') }}</li>
                </div>
            @enderror
            <br>
            <input class="submit_btn" type="submit" value="登録">
        </form>
        <div class="back_btn">
            <a href="{{ route('admin.showIndex') }}">戻る</a>
        </div>
    </div>
</body>

</html>
