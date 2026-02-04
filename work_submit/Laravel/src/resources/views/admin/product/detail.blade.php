<html>

<head>
  <title>商品詳細</title>
  <link rel="stylesheet" href="{{ asset('/css/admin_product.css') }}">
  <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
  <div id="container">
    <form method="post" action="{{ route('admin.product.update', ['product' => $product->id]) }}"
      enctype="multipart/form-data">
      @csrf
      @method('PUT')
      <label class="input_label" for="name">商品名</label>
      <input class="text_input_w100" type="text" name="name" required maxlength="255"
        value="{{ old('name', $product->name) }}">
      <br>
      @error('name')
        <p class="error_msg">{{$message}}</p>
      @enderror
      <br>
      <label class="input_label" for="price">価格</label>
      <br>
      <input class="text_input_w100" type="number" name="price" required min="0" max="999999999"
        value="{{ old('price', $product->price ?? '') }}">
      <br>
      @error('price')
        <p class="error_msg">{{$message}}</p>
      @enderror
      <br>
      <label class="input_label">カテゴリー</label>
      <br>
      <input type="hidden" name="category_id" value="{{ $product->category_id }}">
      <p>{{ $product->category->category }}</p>
      <br>
      <label class="input_label">カテゴリー画像</label>
      <br>
      <input type="hidden" name="category_id" value="{{ $product->category_id }}">
      <img class="product_div" src="{{ asset('img/category/' . $product->category->category_img_path) }}">
      <img>

      <br>
      <input class="submit_btn" type="submit" value="更新">
    </form>
    <div class="back_btn">
      <a href="{{ route('admin.product.index')}}">戻る</a>
    </div>
  </div>
</body>

</html>