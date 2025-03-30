<html>
  <head>
    <title>商品詳細</title>
    <link rel="stylesheet" href="{{ asset('/css/admin_product.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
  </head>
  <body>
    <div id="container">
      <form method="post" action="{{ route('admin.product.update',$product['id']) }}" enctype="multipart/form-data">
        @csrf
        <label class="input_label" for="name">商品名</label>
        <input type="text" class="text_input_w100" name="name" id="name" value="{{ $product['name']}}" required maxlength="255">
        @error('name')
          <div class="error_msg">{{ $message }}</div>
        @enderror
        <br>
        <label class="input_label" for="price">値段</label>
        <input type="number" class="text_input_w100" name="price" id="price" value="{{ floor($product['price'])}}" required min="0" max="999999999">
        @error('price')
          <div class="error_msg">{{ $message }}</div>
        @enderror
        <br>
        <p class="label">カテゴリ</p>
        <span>{{ $product['category'] }}</span>
        <input type="hidden" name="id" value="1">
        <br>
        <p class="label" style="margin-top:30px;">商品画像</p>
        <img src="{{ asset($product['image_path']) }}" alt="商品画像" class="product_div">
        <br>
        <input class="submit_btn" type="submit" value="更新">
      </form>
      <div class="back_btn">
        <a href="{{ route('admin.product.list') }}">戻る</a>
      </div>
    </div>
  </body>
</html>