<html>
  <head>
    <title>商品追加</title>
    <link rel="stylesheet" href="{{ asset('/css/admin_product.css') }}">
    <meta name="viewport" content="widdiv=device-widdiv,initial-scale=1.0,minimum-scale=1.0">
  </head>
  <body>
  <div id="container">
      <form method="post" action="{{ route('admin.product.update', $product->id) }}" enctype="multipart/form-data">
        @method('PUT')
        {{ csrf_field() }}
        <br>
        <label class="input_label" for="name">商品名</label>
        <br>
        <input class="text_input_w100" type="text" name="name" value="{{$product->name}}" required max_length="255">
        @error('name')
          <p class="error-message">・{{ $message }}</p>
        @enderror
        <br>
        <label class="input_label" for="price">価格</label>
        <br>
        <input class="text_input_w100" type="number" name="price" value="{{$product->price}}" required min="0" max="999999999">
        @error('price')
          <p class="error-message">・{{ $message }}</p>
        @enderror
        <br>
        <label class="input_label" for="category_id">カテゴリ</label>
        <br>
        <input type="hidden" name="category_id" value="{{$product->category_id}}">
        {{ $product->category }}
        <br>
        <br>
        <label class="input_label" for="image_path">商品画像</label>
        <br>
        <input type="hidden" id="file" name="image_path" value="{{$product->image_path}}">
        <img src="{{ asset('storage/' . $product->image_path) }}" alt="{{ $product->name }}" class="product_div">
        <br>
        <input class="submit_btn" type="submit" value="更新">
      </form>
      <div class="back_btn">
        <a href="{{ route('admin.product.index') }}">戻る</a>
      </div>  
    </div>
  </body>
</html>