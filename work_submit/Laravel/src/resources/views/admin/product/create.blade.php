<html>

<head>
    <title>商品追加</title>
    <link rel="stylesheet" href="{{ asset('/css/admin_common.css') }}">
    <link rel="stylesheet" href="{{ asset('/css/admin_product.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
    <div id="container">
        <form method="post" action="{{ route('admin.products.store') }}" enctype="multipart/form-data">
            @csrf
            {{-- カテゴリ --}}
            <label class="input_label" for="category_id">カテゴリ</label>
            <br>
            <select class="text_input_w100" name="category_id" required>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->category }}</option>
                @endforeach
            </select>
            @if ($errors->has('category_id'))
                <li class="error_msg">{{ $errors->first('category_id') }}</li>
            @endif
            <br>
            {{-- 商品名 --}}
            <label class="input_label" for="name">商品名</label>
            <br>
            <input class="text_input_w100" type="text" name="name" value="{{ old('name') }}" required
                maxlength="255">
            @if ($errors->has('name'))
                <li class="error_msg">{{ $errors->first('name') }}</li>
            @endif
            <br>
            {{-- 価格 --}}
            <label class="input_label" for="price">価格</label>
            <br>
            <input class="text_input_w100" type="number" name="price" value="{{ old('price') }}" required
                min="0" max="999999999">
            @if ($errors->has('price'))
                <li class="error_msg">{{ $errors->first('price') }}</li>
            @endif
            <br>
            {{-- 商品画像 --}}
            <label class="input_label" for="image_path">商品画像</label>
            <br>
            <input type="file" id="file" name="image_path" class="form-control" required>
            @if ($errors->has('image_path'))
                <li class="error_msg">{{ $errors->first('image_path') }}</li>
            @endif
            <br>
            <input class="submit_btn" type="submit" value="登録">
        </form>
        <div class="back_btn">
            <a href="{{ route('admin.index') }}">戻る</a>
        </div>
    </div>
</body>

</html>
