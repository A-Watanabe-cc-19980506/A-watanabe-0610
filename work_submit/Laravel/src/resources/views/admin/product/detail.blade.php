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
        <p><img src="{{ asset('storage/images/4LtHLXAvwW0wCCQRPnWDLjDciEcO4iPfO1NW6dtN.jpg') }}" alt="商品画像">
        </p>
        <p><img src="{{ asset('storage/images/7L4jkbatkEg2dnNfnVAUXQbHBnwarksl8pFb6Zps.jpg') }}" alt="画像aaaa">
        </p>
        <img src="/src/public/storage/images/books.jpg" alt="">
        <img src="{{ asset('storage/images/books.jpg') }}" alt="本の画像">
        <img src="{{ asset('storage/images/books.jpg') }}" alt="本の画像">
        C:\TSUBAKI\Git\code-strategy-work\work_submit\Laravel\src\public\img\category
        <img src="{{ asset('src/public/imgs/category/toys.jpg') }}" alt="本の画像">
        <img src="public/img/category/imae" alt="本の画像">
        <img src="{{ asset('img/category/books.jpg') }}" alt="本の画像">
        <img src="{{ asset('') }}" alt="本の画像">



 



        <br>

        <input class="submit_btn" type="submit" value="登録">
    </form>
    <div class="back_btn">
      <a href="">戻る</a>
    </div>
  </div>
</body>

</html>