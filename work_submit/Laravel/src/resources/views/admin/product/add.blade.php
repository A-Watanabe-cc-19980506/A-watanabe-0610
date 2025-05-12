<html>

<head>
    <title>商品追加</title>
    <link rel="stylesheet" href="{{ asset('/css/admin_product.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
    <div class="container">
        <form method="post" action="{{route('admin.product.list_p')}}" enctype="multipart/form-data">
            @csrf
            <label class="input_label" for="category_id">カテゴリ</label>
            <br>
            <select class="text_input_w100" name="category_id" required value="{{ old('category_id') }}">
                <option value="1">ファッション</option>
                <option value="2">ホビー</option>
                <option value="3">書籍</option>
            </select>
            <p style="color:red;">
                @error('category_id')
                    {{ $message }}
                @enderror
            </p>
            <br>
            <label class="input_label" for="name">商品名</label>
            <br>
            <input class="text_input_w100" type="text" name="name" required value="{{ old('name') }}">
            <p style="color:red;">
                @error('name')
                    {{ $message }}
                @enderror
            </p>
            <br>
            <label class="input_label" for="price">価格</label>
            <br>
            <input class="text_input_w100" type="number" name="price" required min="0" max="999999999"
                value="{{ old('price') }}">
            <p style="color:red;">
                @error('price')
                    {{ $message }}
                @enderror
            </p>
            <br>
            <label class="input_label" for="image_path">商品画像</label>
            <br>
            <input type="file" id="file" name="image_path" class="form-control" required
                value="{{ old('image_path') }}">
            <p style="color:red;">
                @error('image_path')
                    {{ $message }}
                @enderror
            </p>
            <br>
            <input class="submit_btn" type="submit" value="登録">
        </form>
        <div class="back_btn">
            <a href="{{ route('admin.index') }}">戻る</a>
        </div>
    </div>
</body>

</html>