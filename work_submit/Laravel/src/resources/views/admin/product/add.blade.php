<html>

<head>
  <title>商品追加</title>
  <link rel="stylesheet" href="{{ asset('/css/admin_product.css') }}">
  <link rel="stylesheet" href="{{ asset('/css/admin/product/admin_product.css') }}">
  <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
  <div id="container">
    <!-- 商品登録の入力フォーム -->
    <form method="post" action="{{ route('admin.product.register') }}" enctype="multipart/form-data">
      @csrf
      <!-- カテゴリ -->
      <label class="label_item" for="category_id">カテゴリ</label>
      <select class="entry_item" name="category_id" required>
        <option value="1" {{ old('category_id') == 1 ? 'selected' : '' }}>ファッション</option>
        <option value="2" {{ old('category_id') == 2 ? 'selected' : '' }}>ホビー</option>
        <option value="3" {{ old('category_id') == 3 ? 'selected' : '' }}>書籍</option>
      </select>
      @error('category_id')
      <li class="alert alert_danger">{{$message}}</li>
      @enderror
      <br>
      <!-- 商品名 -->
      <label class="label_item" for="name">商品名</label>
      <input class="entry_item" type="text" name="name" value="{{ old('name') }}" maxlength="255" required>
      @error('name')
      <li class="alert alert_danger">{{$message}}</li>
      @enderror
      <br>
      <!-- 価格 -->
      <label class="label_item" for="price">価格</label>
      <input class="entry_item" type="number" name="price" value="{{ old('price') }}" min="0" max="999999999" required>
      @error('price')
      <li class="alert alert_danger">{{$message}}</li><br>
      @enderror
      <!-- 商品画像 -->
      <label class="label_item" for="image_path">商品画像</label><br>
      <input type="file" name="image_path" required>
      @error('image_path')
      <li class="alert alert_danger">{{$message}}</li>
      @enderror
      <!-- 登録ボタン -->
      <input class="button" type="submit" value="登録">
    </form>
    <!-- 戻るボタン -->
    <div class="back">
      <a href="{{route('admin.index')}}" class="back_link">戻る</a>
    </div>
  </div>
</body>

</html>