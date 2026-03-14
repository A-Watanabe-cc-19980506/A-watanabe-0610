<!DOCTYPE html>

<html lang="ja">

<head>
  <title>商品追加</title>
  <link rel="stylesheet" href="{{ asset('/css/admin_product.css') }}">
  <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
  <div id="container">

    <form method="post" action="{{ route('admin.products.store') }}" enctype="multipart/form-data">
      {{ csrf_field() }}
      <label class="input_label" for="category_id">カテゴリ</label>

      <select class="text_input_w100" name="category_id" required>
        <option value="">選択してください</option>
        @foreach ($categories as $category)
        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
        {{ $category->category }}
        </option>
        @endforeach
      </select>

      @error('category_id')
      <p class="error_msg">{{ $message }}</p>
      @enderror

      <label class="input_label" for="name">商品名</label>
      <input class="text_input_w100" type="text" name="name" required maxlength="255">

      @error('name')
      <p class="error_masg">{{ $message }}</p>
      @enderror

      <label class="input_label" for="price">価格</label>
      <input class="text_input_w100" type="number" name="price" required min="1" max="999999999">

      @error('price')
      <p class="error_msg">{{ $message }}</p>
      @enderror

      <label class="input_label" for="image_path">商品画像</label>
      <input class="form-control" id="file" type="file" name="image_path" required image>

      @error('image_path')
      <p class="error_msg">{{ $message }}</p>
      @enderror

      <input class="submit_btn" type="submit" value="登録">
    </form>
    <br>
    <div class="back_btn">
      <a href="{{ route('admin.index') }}">戻る</a>
    </div>
  </div>
</body>

</html>
