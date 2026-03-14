<!DOCTYPE html>
<html lang="ja">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
    <title>商品追加</title>
    <link rel="stylesheet" href="{{ asset('css/admin/product_create.css') }}">
  </head>
  <body>
    <div class="container">
      <form action="{{ route('admin.products.store') }}" method="post" enctype="multipart/form-data">
        @csrf
        <div class="input_category">
          <label class="input_label">カテゴリ</label>
          <select class="input_text" name="category_id" required>
            @foreach($categories as $category)
            <option value="{{ $category->id }}"{{ old('category_id', $product->category_id ?? '') == $category->id ? 'selected' : '' }}>
              {{ $category->category }}
            </option>
            @endforeach
          </select>
          @error('category_id')
            <p class="error">{{ $message }}</p>
          @enderror
        </div>
        <div class="input_name">
          <label class="input_label">商品名</label>
          <input class="input_text" type="text" name="name" value="{{ old('name') }}" required maxlength="255">
          @error('name')
            <p class="error">{{ $message }}</p>
          @enderror
        </div>
        <div class="input_price">
          <label class="input_label">価格</label>
          <input class="input_text" type="number" name="price" value="{{ old('price') }}" required min="1" max="999999999">
          @error('price')
            <p class="error">{{ $message }}</p>
          @enderror
        </div>
        <div class="input_image">
          <label class="input_label">商品画像</label>
          <input class="input_file" type="file" name="image_path" required>
          @error('image_path')
            <p class="error">{{ $message }}</p>
          @enderror
        </div>
        <div class="btn_area">
          <input class="btn btn_submit" type="submit" value="登録">
        </div>
      </form>
      <a href="{{ route('admin.index') }}" class="btn btn_back">戻る</a>
    </div>
  </body>
</html>