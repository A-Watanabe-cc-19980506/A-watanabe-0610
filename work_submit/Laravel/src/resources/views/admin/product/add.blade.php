<!DOCTYPE html>
<html lang="ja">
  <head>
    <title>商品追加</title>
    <link rel="stylesheet" href="{{ asset('/css/admin_product.css') }}">
    <meta meta charset="UTF-8" name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
  </head>
  <body>
    <div id="container">
      <form method="post" action="{{ route('admin.products.index') }}" enctype="multipart/form-data">
        {{ csrf_field() }}
         <label class="input_label" for="category_id">カテゴリ</label>
        <br>
        <select class="text_input_w100" name="category_id">
            @foreach ($categories as $category)
                <option value="{{ $category->id }}"
                    {{ old('category_id') == $category->id ? 'selected' : '' }}>
                    {{ $category->category }}
                </option>
            @endforeach
        </select>
        @error('category_id')
          <div class="error">{{ $message }}</div>
        @enderror

        <br>
        <label class="input_label" for="name">商品名</label>
        <br>
        <input class="text_input_w100" type="text" name="name" required maxlength="255">
        <br>
        @error('name')
          <div class="error">{{ $message }}</div>
        @enderror

        <label class="input_label" for="price">価格</label>
        <br>
        <input class="text_input_w100" type="number" name="price" required min="0" max="999999999">
        <br>
        @error('price')
          <div class="error">{{ $message }}</div>
        @enderror

        <label class="input_label" for="image_path">商品画像</label>
        <br>
        <input type="file" id="file" name="image" class="form-control" >
        <br>
        @error('image')
          <div class="error">{{ $message }}</div>
        @enderror

        <input class="submit_btn" type="submit" value="登録">
      </form>
      <div class="back_btn">
        <a href="{{ route('admin.index') }}">戻る</a>
      </div>  
    </div>
  </body>
</html>