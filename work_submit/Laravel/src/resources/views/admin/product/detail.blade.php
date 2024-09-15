<html lang="ja">
  <head>
    <title>商品詳細</title>
    <link rel="stylesheet" href="{{ asset('/css/admin/admin_product.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
  </head>
  <body>
    <div id="container">
      <form method="post" action="{{ route('admin.product.update') }}" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="id" value="{{ $product->id }}">
        <input type="hidden" name="category_id" value="{{ $product->category_id }}">
        <input type="hidden" name="image_path" value="{{ $product->image_path }}">
        <label class="input_label" for="name">商品名</label>
        <br>
        <input class="text_input_w100" type="text" name="name" value="{{ $product->name }}" maxlength="255" required>
        @error('name')
          <li class="error">{{ $message }}</li>
        @enderror
        <br>
        <label class="input_label" for="price">値段</label>
        <br>
        <input class="text_input_w100" type="number" name="price" value="{{ intval($product->price) }}" step="1" min="0" max="999999999" required>
        @error('price')
          <li class="error">{{ $message }}</li>
        @enderror
        <br>
        <label class="label" for="name">カテゴリ</label>
        <p>{{ $product->category }}</p>
        <p class="label" style="margin-top: 30px;">商品画像</p>
        <img class="product_div" src="{{ asset('storage/product_image/'. $product->image_path) }}" alt="{{ $product->image_path }}">
        <input class="submit_btn" type="submit" value="更新">
      </form>
      <div class="back_btn">
        <a href="{{ route('admin.product.list') }}">戻る</a>
      </div>
    </div>
  </body>
</html>