<html>

<head>
  <title>商品追加</title>
  <link rel="stylesheet" href="{{ asset('/css/admin_product.css') }}">
  <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
  <div id="container">
    <form method="post" action="{{route('admin.product.add.exec')}}" enctype="multipart/form-data">
      @csrf
      <label class="input_label" for="category_id">カテゴリ</label>
      <select class="text_input_w100" id="category_id" name="category_id" required>
        @foreach($categories as $category)
        @php
        $category_id = $category->id
        @endphp
        <option value="{{$category_id}}" {{ old('category_id') == $category_id ? 'selected' : '' }}>{{$category->category}}</option>
        @endforeach
      </select>
      @error('category_id')
      <li class="error_msg">{{$message}}</li>
      @enderror
      <br>
      <label class="input_label" for="name">商品名</label>
      <input class="text_input_w100" type="text" id="name" name="name" value="{{ old('name') }}" required maxlength="255">
      @error('name')
      <li class="error_msg">{{$message}}</li>
      @enderror
      <br>
      <label class="input_label" for="price">価格</label>
      <input class="text_input_w100" type="number" id="price" name="price" value="{{ old('price') }}" required min="0" max="999999999">
      @error('price')
      <li class="error_msg">{{$message}}</li>
      @enderror
      <br>
      <label class="input_label" for="image_path">商品画像</label>
      <br>
      <input type="file" id="image_path" name="image_path" class="form-control" required>
      @error('image_path')
      <li class="error_msg">{{$message}}</li>
      @enderror
      <br>
      <input class="submit_btn" type="submit" value="登録">
    </form>
    <div class="back_btn">
      <a href="{{ route('admin.index') }}">戻る</a>
    </div>
  </div>
</body>

</html>