<html>
    <head>
        <title>商品詳細</title>
        <link rel="stylesheet" href="{{ asset('/css/admin_product.css') }}">
        <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
    </head>
    <body>
        <div id="container">
            <form method="post" action="{{ route('admin.products.update', $product->id) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
                <label class="input_label" for="name">商品名</label>
                <input type="text" class="text_input_w100" name="name" id="name" value="{{ $product->name }}" required maxlength="255">
                @error('name')
                    <li class="error_msg">{{ $message }}</li>
                @enderror
                <br>
                <label class="input_label" for="price">値段</label>
                <input type="number" class="text_input_w100" name="price" id="price" value="{{ $product->price }}" required min="0" max="999999999">
                @error('price')
                    <li class="error_msg">{{ $message }}</li>
                @enderror
                <br>
                <p class="label">カテゴリ</p>
                <span>ファッション</span>
                <input type="hidden" name="id" value="{{ $product->category_id }}">
                <br>
                <p class="label" style="margin-top:30px;">商品画像</p>
                    <img src="{{ asset('storage/' . $product->image_path) }}" alt="{{ $product->name }}" class="product_div">
                <br>
                <input class="submit_btn" type="submit" value="更新">
            </form>
            <div class="back_btn">
                <a href="{{ route('admin.products.index') }}">戻る</a>
            </div>
        </div>
    </body>
</html>