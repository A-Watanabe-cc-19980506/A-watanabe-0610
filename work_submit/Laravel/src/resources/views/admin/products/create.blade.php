<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <title>商品追加</title>
    <link rel="stylesheet" href="{{ asset('css/admin_product.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
    <div id="container">
        <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data">
            @csrf

            <label class="input_label" for="category_id">カテゴリ</label>
            <br>
            <select class="text_input_w100" name="category_id">
                @foreach($categories as $category)
                <option value="{{ $category->id }}">{{ $category->category }}</option>
                @endforeach
            </select>
            @error('category_id')
            <p class="error_msg">{{ $message }}</p>
            @enderror
            <br>

            <label class="input_label" for="name">商品名</label>
            <br>
            <input class="text_input_w100" type="text" name="name" value="{{ old('name') }}" maxlength="255">
            @error('name')
            <p class="error_msg">{{ $message }}</p>
            @enderror
            <br>

            <label class="input_label" for="price">価格</label>
            <br>
            <input class="text_input_w100" type="number" name="price" value="{{ old('price') }}">
            @error('price')
            <p class="error_msg">{{ $message }}</p>
            @enderror
            <br>

            <label class="input_label" for="image_path">商品画像</label>
            <br>
            <input type="file" id="file" name="image_path" class="form-control">
            @error('image_path')
            <p class="error_msg">{{ $message }}</p>
            @enderror
            <br>

            <input class="submit_btn" type="submit" value="登録">
        </form>
        <div class="back_btn">
            <a href="{{ route('admin.dashboard') }}">戻る</a>
        </div>
    </div>

</body>

</html>