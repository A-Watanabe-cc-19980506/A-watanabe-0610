<html>
  <head>
    <title>商品詳細</title>
    <link rel="stylesheet" href="{{ asset('/css/admin_product.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
  </head>
  <body>
    <div id="container">
      <form method="post" action="{{ route('admin.product.update', ['productId' => $product->id]) }}" enctype="multipart/form-data">
        @csrf
        @method('PATCH')

        <label class="input_label" for="name">商品名</label>
        <br>
        <input class="text_input_w100" type="text" name="name" required maxlength="255" value="{{ $product->name }}">
        @error('name')
          <div class="error-message">{{ $message }}</div>
        @enderror
        <br>
        <label class="input_label" for="price">価格</label>
        <br>
        <input class="text_input_w100" type="number" name="price" required min="0" max="999999999" value="{{ $product->price }}">
        @error('price')
          <div class="error-message">{{ $message }}</div>
        @enderror
        <br>
        <p class="input_label" for="category_id">カテゴリ</p>
        <span>{{ $product->categoryName }}</span>
        <br>
        <p style="margin-top: 30px;" class="input_label" for="image_path">商品画像</p>
        <br>
        <img src="{{ asset($product->image_path) }}" alt="{{ $product->name }}" class="product_div">
        <input class="submit_btn" type="submit" value="更新">
      </form>
      <div class="back_btn">
        <a href="{{ route('admin.product.list') }}">戻る</a>
      </div>  
    </div>
  </body>
</html>