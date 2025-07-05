<html>
  <head>
    <title>商品追加</title>
    <link rel="stylesheet" href="{{ asset('/css/admin_product.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
  </head>
  <body>
    <div id="container">
      <form method="post" action="{{ route('admin.products.store') }}" enctype="multipart/form-data">
        @csrf
        <label class="input_label" for="category_id">カテゴリ</label>
        <br>
        <select class="text_input_w100" name="category_id" required>
          @foreach ($categories as $category)
            <option value="{{ $category->id }}" @if(old('category_id') == $category->id) selected @endif>
            {{ $category->category }}
            </option>
          @endforeach
        </select>
        @error('category_id')
          <div class="error-message">{{ $message }}</div>
        @enderror
        <br>
        <label class="input_label" for="name">商品名</label>
        <br>
        <input class="text_input_w100" type="text" name="name" value="{{ old('name') }}"required>
        @error('name')
          <div class="error-message">{{ $message }}</div>
        @enderror
        <br>
        <label class="input_label" for="price">価格</label>
        <br>
        <input class="text_input_w100" type="number" name="price" min="0" max="999999999" value="{{ old('price')}}" required>
        @error('price')
          <div class="error-message">{{ $message }}</div>
        @enderror
        <br>
        <label class="input_label" for="image_path">商品画像</label>
        <br>
        <input type="file" id="file" name="image_path" class="form-control" required>
        @error('image_path')
          <div class="error-message">{{ $message }}</div>
        @enderror
        <br>
        <input class="add_btn" type="submit" value="登録">
      </form>
      <form method="get" action="{{ route('admin.index') }}">
        @csrf
        <button class="back_btn" type="submit">戻る</button>
    </div>
  </body>
</html>