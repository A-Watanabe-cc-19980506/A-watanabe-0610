<html>

<head>
  <title>商品追加</title>
  <link rel="stylesheet" href="{{ asset('/css/admin_product.css') }}">
  <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
  <div id="container">
    <form action="{{ route('admin.product.update', $products->id) }}" method="POST">
      @csrf
      @method('PUT')
      <input type="hidden" name="id" value="{{ $products->id }}">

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
      <label class="input_label" for="name">カテゴリ</label><br>
      <td class="product_list">{{ $products->category->name }}</td>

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

      <input class="submit_btn" type="submit" value="更新">
    </form>
    <div class="back_btn">
      <a href="javascript:void(0);" onclick="window.history.back();">戻る</a>

    </div>
  </div>
</body>

</html>