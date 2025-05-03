<!DOCTYPE html>
<html lang="ja">
  <head>
    <title>商品詳細</title>
    <link rel="stylesheet" href="{{ asset('css/product_detail.css') }}">
  </head>
  <body>
    <div class="container">
      <form method="post" action="{{ route('admin.product.update', $product['id']) }}"> 
        @csrf
        <label class="input_label" for="name">商品名</label>
        <input class="text_input_w100" type="text" name="name" id="name" required maxlength="255" value="{{ $product['name'] }}">

        <label class="input_label" for="price">値段</label>
        <input class="text_input_w100" type="text" name="price" id="price" required minlength="1" maxlength="9" value="{{ $product['price'] }}">

        <p class="label">カテゴリ</p>
        <span>{{ $product->category->category }}</span>

        <p class="label" style="margin-top: 30px;">商品画像</p>
        <img src="{{ asset($product['image_path']) }}" class="product_div">
      
        <input class="submit_btn" type="submit" value="更新">
      </form>
      <div class="back_btn">
        <a href="{{ route('admin.product.list') }}">戻る</a>
      </div>
    </div>
  </body>
</html>
