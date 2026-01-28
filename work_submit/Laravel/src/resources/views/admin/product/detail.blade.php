<html>

<head>
  <title>商品商品詳細</title>
  <link rel="stylesheet" href="{{ asset('/css/admin_product.css') }}">
  <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
  <div id="container">
    <form method="post" action="{{ route('admin.product.store') }}" enctype="multipart/form-data">
      {{ csrf_field() }}
      <label class="input_label" for="name">商品名</label>
      <input class="text_input_w100" type="text" name="name" required value="{{ old('name', $product->name ?? '') }}">
      <br>
      <label class="input_label" for="price">価格</label>
      <br>
      <input class="text_input_w100" type="number" name="price" required
        value="{{ old('price', $product->price ?? '') }}">
      <br>
      <label class="input_label" for="category_id">カテゴリー</label>
      <>
      </>
      <br>
      <label class="input_label" for="image_path">商品画像</label>
      <>
      </>
      <br>
      <input class="submit_btn" type="submit" value="更新">
    </form>
    <div class="back_btn">
      <a href="{{ route('admin.product.index')}}">戻る</a>
    </div>
  </div>
</body>

</html>