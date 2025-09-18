<!DOCTYPE html>
<html lang="ja">
  <head>
    <meta charset="utf-8">
    <title>商品詳細</title>
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/admin_product.css?v=20250918') }}">
  </head>
  <body>
    <div id="container">
      <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <label class="input_label" for="name">商品名</label>
        <input type="text" class="text_input_w100" name="name" id="name" value="{{ old('name', $product->name) }}" required maxlength="255">
        @error('name')<div class="error_msg">{{ $message }}</div>@enderror
        <br>
        <label class="input_label" for="price">値段</label>
        <input type="number" class="text_input_w100" name="price" id="price" value="{{ old('price', $product->price) }}" required min="0" max="999999999">
        @error('price')<div class="error_msg">{{ $message }}</div>@enderror
        <br>
        <p class="label">カテゴリ</p>
        <span>{{ $product->category_name }}</span>
        <input type="hidden" name="id" value="{{ $product->id }}">
        <br>
        <p class="label" style="margin-top:30px;">商品画像</p>
        @if($product->image_path)
        <img src="{{ asset('storage/'.$product->image_path) }}" alt="{{ $product->name }}" class="product_div">
        @else
        <span>画像なし</span>
        @endif
        <br>
        <input class="submit_btn" type="submit" value="更新">
      </form>
      <div class="back_btn" style="margin-top:16px;">
        <a href="{{ route('admin.products.index') }}">戻る</a>
      </div>
    </div>
  </body>
</html>
