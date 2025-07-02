<html>
    <head>
        <meta charset="UTF-8">
        <title>商品詳細</title>
        <link rel="stylesheet" href="{{ asset('css/admin_product.css') }}">
    </head>
    <body>
        <div id="container">
            <form class="edit_form" action="{{ route('admin.product.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="form_section">
                    <label for="name" class="input_label">商品名</label><br>
                    <input class="text_input_w100" type="text" name="name" value="{{ old('name', $product->name) }}" required>
                    @error('name')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form_section">
                    <label for="price" class="input_label" >値段</label><br>
                    <input class="text_input_w100" type="number" name="price" value="{{ old('price', $product->price) }}" required>
                    @error('price')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form_section">
                    <label class="input_label">カテゴリ</label><br>
                    <div>
                        @switch($product->category_id)
                            @case(1)
                                ファッション
                                @break
                            @case(2)
                                ホビー
                                @break
                            @case(3)
                                書籍
                                @break
                            @default
                                その他
                        @endswitch
                    </div>
                    <input type="hidden" name="category_id" value="{{ $product->category_id }}">
                </div>
                <div class="form_section">
                    <p class="input_label" id="product_img_div">商品画像</p>
                    <!--画像は表示するだけにする-->
                    <div class="product_img">
                        <img src="{{ asset('storage/' . $product->image_path) }}" alt="現在の商品画像" class="current-image">
                    </div>
                    @error('image_path')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                    <div class="update_button">
                        <button type="submit" class="update_btn">更新</button>
                    </div>
                </div>
            </form>
            <form method=GET action="{{route('admin.product.index')}}">
                <button class="back_btn" type="button" onclick="history.back()">戻る</button>
            </form>
        </div>
    </body>
</html>