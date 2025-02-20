<html>

<head>
  <title>商品追加</title>
  <link rel="stylesheet" href="{{ asset('/css/admin_product.css') }}">
  <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
  <div id="container">
    <form method="post" action="product" enctype="multipart/form-data">
      {{ csrf_field() }}
      <label class="input_label" for="category_id">カテゴリ</label>
      <br>
      <select class="text_input_w100" name="category_id" required>
        <td class="product_list">{{ $products->category->name }}</td>

        </ul>
        <label class="input_label" for="name">商品名</label>
        <br>
        <input class="text_input_w100" type="text" name="name" value="{{ $products->name }}" maxlength="255" required>
        <br>
        <ul>
          @error('name')
          <li class="error">{{ $message }}</li>
          @enderror
        </ul>
        <label class="input_label" for="price">価格</label>
        <br>
        <input class="text_input_w100" type="number" name="price" value="{{ $products->price }}" min="0" max="999999999" required>
        <br>
        <ul>
          @error('price')
          <li class="error">{{ $message }}</li>
          @enderror
        </ul>
        <label class="input_label" for="image_path">商品画像</label>
        <br>
        <img src="{{ $products->image_path }}">
        <p>{{ $products->image_path }}</p>
        <p><img src="{{ asset('images/' . basename($products->image_path)) }}" alt="商品画像"></p>
        <p><img src="{{ asset($products->image_path) }}" alt="商品画像"></p>
        <p><img src="{{ asset($products->image_path) }}" alt="商品画像"></p>
        <p><img src="{{asset('storagedir/'.$products->image_path)}}">        </p>
        <p><img src="{{ asset('public/images/books.jpg') }}" alt="商品画像">
        </p>
        <p><img src="{{ asset('storage/images/4LtHLXAvwW0wCCQRPnWDLjDciEcO4iPfO1NW6dtN.jpg') }}" alt="商品画像">
        </p>
        <p><img src="src/public/storage/images/books.jpg" alt="aaaa"></p>
        <img src="/src/public/storage/images/books.jpg" alt="">
        <br>

        <input class="submit_btn" type="submit" value="登録">
    </form>
    <div class="back_btn">
      <a href="">戻る</a>
    </div>
  </div>
</body>

</html>