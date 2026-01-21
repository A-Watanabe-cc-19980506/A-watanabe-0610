<html>

<head>
    <title>商品追加</title>
    <link rel="stylesheet" href="{{ asset('/css/admin_product.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
    <div id="container">
        <form method="post" action="{{ route('admin.products.store') }}" enctype="multipart/form-data">
            @csrf
            <label class="input_label" for="category_id">カテゴリ</label>
            <br>

            <select class="text_input_w100" name="category_id" required>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}">
                        {{ $category->category }}
                    </option>
                @endforeach
            </select>
            @error('category_id')
                <p class="error_msg">{{ $message }}</p>
            @enderror
            <br>

            {{-- 名前 --}}
            <div class="error_msg">

            </div>
            <label class="input_label" for="name">商品名</label>
            <br>
            <input class="text_input_w100" type="text" value="{{ old('name') }}" name="name" required maxlength="255">

            @error('name')
                <p class="error_msg">{{ $message }}</p>
            @enderror
            <br>
            {{-- 値段 --}}

            <label class="input_label" for="price">価格</label>
            <br>
            <input class="text_input_w100" type="number" value="{{ old('price') }}" name="price" required max="999999999">

            @error('price')
                <p class="error_msg">{{ $message }}</p>
            @enderror
            <br>
            {{-- 画像 --}}
            <div class="error_msg">

            </div>
            <label class="input_label" value="{{ old('image_path') }}" for="image_path">商品画像</label>
            <br>
            <input type="file" id="file" name="image_path" required class="form-control">

            @error('image_path')
                <p class="error_msg">{{ $message }}</p>
            @enderror
            <br>
            <input class="submit_btn" type="submit" value="登録">
        </form>
        <div class="back_btn">
            <a href="{{ route('admin.index') }}">戻る</a>
        </div>
    </div>
</body>

</html>
