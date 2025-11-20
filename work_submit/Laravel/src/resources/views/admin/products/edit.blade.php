<html>
  <head>
    <title>商品詳細</title>
    <link rel="stylesheet" href="{{ asset('css/admin_product.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
  </head>
  <body>
    <div id="container">
      <form method="POST" action="{{ route('admin.products.update', ['product' => $product->id]) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <input type="hidden" name="id" value="{{ $product->id }}">

        <label class="input_label" for="name">商品名</label>
        <input type="text" class="text_input_w100" name="name" id="name"
               value="{{ old('name', $product->name) }}" required maxlength="255">
        @error('name')
          <p class="error">{{ $message }}</p>
        @enderror
        <br>

        <label class="input_label" for="price">値段</label>
        <input type="number" class="text_input_w100" name="price" id="price"
               value="{{ old('price', $product->price) }}" required min="0" max="999999999">
        @error('price')
          <p class="error">{{ $message }}</p>
        @enderror
        <br>

        <p class="label">カテゴリ</p>
        <span>{{ $product->category_name }}</span>
        <input type="hidden" name="category_id" value="{{ $product->category_id }}">
        @error('category_id')
          <p class="error">{{ $message }}</p>
        @enderror
        <br>

        @if ($product->image_path)
          <p class="label mt30">商品画像</p>
          <img src="{{ asset('storage/' . $product->image_path) }}" 
               alt="{{ $product->name }}" class="product_div">
        @endif

        <br>
        <input class="submit_btn" type="submit" value="更新">
      </form>

      <div class="back_btn">
        <a href="{{ route('admin.products.index') }}">戻る</a>
      </div>
    </div>
  </body>
</html>
