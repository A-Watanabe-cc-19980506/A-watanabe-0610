<!DOCTYPE html>
<html>
  <head>
    <title>商品追加</title>
    <link rel="stylesheet" href="{{ asset('css/admin_product.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
  </head>
  <body>
    <div id="container">
      <form method="post" action="{{ route('admin.products.store') }}" enctype="multipart/form-data">
        @csrf
        <label class="input_label" for="category_id">カテゴリ</label><br>
        @php
          $defaultCategoryId = old('category_id', optional($categories->first())->id);
        @endphp
        <select class="text_input_w100" id="category_id" name="category_id" required>
          @foreach ($categories as $category)
            <option value="{{ $category->id }}" {{ (string)$defaultCategoryId === (string)$category->id ? 'selected' : '' }}>
              {{ $category->category }}
            </option>
          @endforeach
          @if ($categories->isEmpty())
            <option value="">カテゴリがありません</option>
          @endif
        </select>
        @error('category_id')
          <p class="error_msg">{{ $message }}</p>
        @enderror
        <label class="input_label" for="name">商品名</label><br>
        <input class="text_input_w100" id="name" type="text" name="name" value="{{ old('name') }}" required maxlength="255">
        @error('name')
          <p class="error_msg">{{ $message }}</p>
        @enderror
        <label class="input_label" for="price">価格</label><br>
        <input class="text_input_w100" id="price" type="number" name="price" value="{{ old('price') }}" required min="0" max="999999999">
        @error('price')
          <p class="error_msg">{{ $message }}</p>
        @enderror
        <label class="input_label" for="image">商品画像</label><br>
        <input id="image" type="file" name="image" class="form-control" accept="image/*" required>
        @error('image')
          <p class="error_msg">{{ $message }}</p>
        @enderror
        <input class="submit_btn" type="submit" value="登録">
      </form>
      <div class="back_btn">
        <a href="{{ route('admin.index') }}">戻る</a>
      </div>
    </div>
  </body>
</html>
