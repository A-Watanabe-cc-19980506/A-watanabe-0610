<html>
  <head>
    <title>商品追加</title>
    <link rel="stylesheet" href="{{ asset('/css/admin_product.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
  </head>
  <body>
    <div id="container">
      <form method="post" action="{{ route('admin.product.store') }}" enctype="multipart/form-data">
        @csrf
        <label class="input_label" for="category_id">カテゴリ</label>
        <br>
        <select class="text_input_w100" name="category_id" id="category_id" required>
          @foreach($categories as $category)
            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
              {{ $category->category }}
            </option>
          @endforeach
        </select>
        <br>
        @if ($errors->has('category_id'))
          @if ($errors->get('category_id')[0] === 'カテゴリIDは必ず入力してください。')
              <li class="error_msg">カテゴリIDは必ず入力してください。</li>
          @elseif ($errors->get('category_id')[0] === '存在しないカテゴリです。')
              <li class="error_msg">存在しないカテゴリです。</li>
          @endif
          <br>
        @endif
        <label class="input_label" for="name">商品名</label>
        <br>
        <input class="text_input_w100" type="text" name="name" required>
        <br>
        @error('name')
            <li class="error_msg">商品名は255文字以内で入力してください。</li>
            <br>
        @enderror
        <label class="input_label" for="price">価格</label>
        <br>
        <input class="text_input_w100" type="number" name="price" required min="0" max="999999999">
        <br>
        @error('price')
            <li class="error_msg">価格は1桁から9桁の間で指定してください。</li>
            <br>
        @enderror
        <label class="input_label" for="image_path">商品画像</label>
        <br>
        <input type="file" id="file" name="image_path" class="form-control" required>
        <br>
        @error('image_path')
            <li class="error_msg">商品画像は必ず入力してください。</li>
            <br>
        @enderror
        
        <input class="submit_btn" type="submit" value="登録">
      </form>
      <div class="back_btn">
        <a href="{{ route('admin.index') }}">戻る</a>
      </div>  
    </div>
  </body>
</html>