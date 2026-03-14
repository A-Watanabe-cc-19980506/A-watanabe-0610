<!DOCTYPE html>
<html lang="ja">

<head>
  <title>商品詳細</title>
  <link rel="stylesheet" href="{{ asset('/css/admin_product.css') }}">
  <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
  <div id="container">
    <form method="post" action="{{ route('admin.products.update', $product->id) }}" enctype="multipart/form-data">

       @csrf

       @method('PUT')
      <label class="input_label" for="name">商品名</label>
      <input type="text" class="text_input_w100 ellipsis" name="name" id="name" value="{{ old('name', $product->name) }}" required maxlength="255">

      @error('name')
      <p class="error_msg">{{ $message }}</p>
      @enderror
      
      <label class="input_label" for="price">値段</label>
      <input type="number" class="text_input_w100" name="price" id="price" value="{{ old('price', $product->price) }}" required min="1" max="999999999">

      @error('price')
      <p class="error_msg">{{ $message }}</p>
      @enderror
      
      <p class="label">カテゴリ</p>
      <select class="text_input_w100" name="category_id" required>
        @foreach ($categories as $category)
        <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
          {{ $category->category }}
        </option>
        @endforeach
      </select>
      
      <p class="label" style="margin-top:30px;">商品画像</p>
      <img src="{{ asset('storage/' . $product->image_path) }}" alt="{{ $product->name }}" class="product_div">

      <input class="submit_btn" type="submit" value="更新">
    </form>
    <br>
    <div class="back_btn">
      <a href="{{ route('admin.products.index') }}">戻る</a>
    </div>
  </div>
</body>

</html>