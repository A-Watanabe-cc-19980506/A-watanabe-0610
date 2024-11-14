<html>
    <head>
        <link rel="stylesheet" href="{{ asset('css/admin_product.css') }}">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>商品詳細</title>
    </head>
    <body>
        <div id="container">
            <form method="POST" action="{{ route('admin.product.update', ['id' => $product->id]) }}" enctype="multipart/form-data">
                {{ csrf_field() }}
                <label class="input_label" for="name">商品名</label>
                <input id="name" class="text_input_w100" type="text" name="name" required maxlength="255" value="{{ old('name', $product->name) }}">
                @error('name')
                    <li class="error_message">{{ $message }}</li>
                @enderror
                <br>
                <label class="input_label" for="price">値段</label>
                <input id="price" class="text_input_w100" type="number" name="price" required min="0" max="999999999" value="{{ old('price', $product->price) }}">
                @error('price')
                    <li class="error_message">{{ $message }}</li>
                @enderror
                <br>
                <label class="input_label" for="category_id">カテゴリ</label>
                <br>
                <span>{{ $product->category }}</span>
                <input type="hidden" id="category_id" name="category_id" value="{{ $product->category_id }}" required>
                @error('category_id')
                    <li class="error_message">{{ $message }}</li>
                @enderror
                <br>
                <p class="label" style="margin-top: 30px">商品画像</p>
                <img class="product_div" src="{{ asset('storage/' . $product->image_path) }}" alt="商品画像">
                <br>
                <input class="submit_btn" type="submit" value="更新">
            </form>
            <div class="back_btn">
                <a href="{{ route('admin.product.list')}}">戻る</a>
            </div>  
        </div>
    </body>
</html>
