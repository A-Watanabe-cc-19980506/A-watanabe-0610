<html>
    <head>
        <title>商品追加</title>
        <link rel="stylesheet" href="{{ asset('/css/admin_product.css') }}">
        <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
    </head>
    <body>
        <div id="container">
            <form method="post" action="{{ route('admin.product.store') }}" enctype="multipart/form-data">
                {{ csrf_field() }}      
                <label class="input_label" for="category_id">カテゴリ</label>
                <br>
                <select id="category_id" class="text_input_w100" name="category_id" required>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->category }}</option>
                    @endforeach
                </select>
                @error('category_id')
                    <li class="error_message">{{ $message }}</li>
                @enderror
                <br>
                <label class="input_label" for="name">商品名</label>
                <input id="name" class="text_input_w100" type="text" name="name" required maxlength="255" value="{{ old('name')}}">
                @error('name')
                    <li class="error_message">{{ $message }}</li>
                @enderror
                <br>
                <label class="input_label" for="price">価格</label>
                <br>
                <input id="price" class="text_input_w100" type="number" name="price" required min="0" max="999999999" value="{{ old('price')}}">
                @error('price')
                    <li class="error_message">{{ $message }}</li>
                @enderror
                <br>
                <label class="input_label" for="image_path">商品画像</label>
                <br>
                <input id="image_path" type="file" name="image_path" class="form-control" required>
                @error('image_path')
                    <li class="error_message">{{ $message }}</li>
                @enderror
                <br>
                <input class="submit_btn" type="submit" value="登録">
            </form>
            <div class="back_btn">
                <a href="{{ route('admin.top')}}">戻る</a>
            </div>  
        </div>
    </body>
</html>
