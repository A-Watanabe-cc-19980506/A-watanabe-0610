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
      <label class="input_label">カテゴリ</label>
      <br>
      <td>{{ $products->category->name }}</td>
      <br>
      <div class="blank"></div>
      <label class="input_label aaaaaaaaa" >商品画像</label>
      <br>


      <img src="{{ asset('storage/' . str_replace('public/', '', $products->image_path)) }}" alt="{{ $products->name }}" class="home_img">

      <input class="submit_btn" type="submit" value="更新">
    </form>
    <div class="back_btn">
      <a href="javascript:void(0);" onclick="window.history.back();">戻る</a>

    </div>
  </div>
</body>

</html>