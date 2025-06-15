<html>
<head>
    <title>商品詳細</title>
    <link rel="stylesheet" href="{{ asset('/css/admin_product.css') }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0">
</head>
<body>
    <div id="container">
    
        <form method="post" action="{{ route('admin.products.show', $product->id) }}" enctype="multipart/form-date">
        @method('PUT')
        @csrf
        <label class="input_label" for="name">商品名</label>
        <input type="text" class="text_input_w100" name="name" value="{{ $product->name }}" required maxlength="255">
        @error('name')
    <div style="color:red;">{{ $message }}</div>
        @enderror
        <br>
        <label class="input_label" for="price">値段</label>
        <input type="number" class="text_input_w100" name="price" value="{{ $product->price }}" required min="0" max="999999999">
        @error('price')
    <div style="color:red;">{{ $message }}</div>
        @enderror
        <br>
        <p class="label">カテゴリ</p>
        <span>ファッション</span>
        <input type="hidden" name="category_id" value="{{ $product->category_id }}">
        <br>
        <p class="label" style="margin-top: 30px;">商品画像</p>
        @if($product->image_path)
            <img src="{{ asset($product->image_path) }}" class="product_div">
        @endif
        <br>
        <input type="submit" class="submit_btn" value="更新">
        </form>
        <div class="back_btn">
            <a href="{{ route('admin.products.index') }}">戻る</a>
</body>
</html>