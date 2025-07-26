<html>
  <head>
    <title>商品紹介</title>
    <link rel="stylesheet" href="{{ asset('css/admin_product.css') }}">
  </head>
  <body>
    <div id="detail_body">
      <form method="post" action="{{ route('admin.product.update', $product->id) }}">
        @csrf
        @method('PUT')
        <label class="input_label">商品名</label>
        <input type="text" class="input_text" name="name" required maxlength="255" value="{{ $product->name }}">
        <br>
        <label class="input_label">値段</label>
        <input type="number" class="input_text" name="price" required min="0" max="999999999" value="{{ $product->price }}">
        <br>
        <label class="input_label">カテゴリ</label>
        <br>
        <span>{{ $product->category}}</span>
        <input type="hidden" name="category_name" value="{{ $product->category}}">
        <br>
        <label class="input_label photo">商品画像</label>
        <br>
        <img class="detail_img" src="{{ asset($product->image_path) }}">
        <br>
        <input class="upload" type="submit" value="更新">
      </form>
      <div class="back_btn">
        <a href="{{ route('admin.product.index') }}">戻る</a>
      </div>
    </div>
  </body>
</html>

