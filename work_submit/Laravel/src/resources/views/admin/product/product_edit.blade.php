<!DOCTYPE html>
<html lang="ja">
    <head>
        <title>商品詳細</title>
        <link rel="stylesheet" href="{{ asset('css/admin_product.css') }}">
        <meta charset="UTF-8" name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
    </head>
    <body>
        <div id="container">
            <form method="post" action="{{ route('admin.products.update', $product->id) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <label class="input_label" for="name">商品名</label>
                <input type="text" class="text_input_w100" name="name" id="name" value="{{ old('name', $product->name) }}" required maxlength="255">
                <br>
                @error('name')
                    <p class="error">{{ $message }}</p>
                @enderror

                <label class="input_label" for="price">値段</label>
                <input type="number" class="text_input_w100" name="price" id="price" value="{{ old('price', $product->price) }}" required min="0" max="999999999">
                @error('price')
                    <p class="error">{{ $message }}</p>
                @enderror

                <br>
                <p class="label">カテゴリ</p>
                <span>{{ $product->category->category }}</span>
            
                <br>

                <p class="label" style="margin-top:30px;">商品画像</p>
                <img
                    src="{{ asset('storage/' . $product->image_path) }}"
                    alt="{{ $product->name }}"
                    class="product_div"
                >

                <br>
                <input class="submit_btn" type="submit" value="更新">
            </form>
        <div class="back_btn">
            <a href="{{ route('admin.products.index') }}">戻る</a>
        </div>
        </div>
    
    </body>
</html>
