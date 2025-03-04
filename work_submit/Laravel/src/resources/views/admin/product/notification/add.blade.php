<html>

<head>
  <title>商品追加</title>
  <link rel="stylesheet" href="{{ asset('/css/admin_product.css') }}">
  <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
  <div id="container">
    <form method="post" action="store" enctype="multipart/form-data">
      @csrf
      <label class="input_label" for="name">タイトル</label>
      <br>
      <input class="text_input_w100" type="text" name="title" value="{{ old('title') }}" maxlength="255" required>
      <br>
      <ul>
        @error('title')
        <li class="error">{{ $message }}</li>
        @enderror
      </ul>
      <label class="input_label" for="price">お知らせ内容</label>
      <br>
      <textarea class="text_input_w100" type="text" name="text"  maxlength="255" required></textarea>
        <input type="hidden" value="{{ old('text') }}">
      
      <br>
      <ul>
        @error('text')
        <li class="error">{{ $message }}</li>
        @enderror
      </ul>
      <label class="input_label" for="image_path">お知らせ開始日</label>
      <br>
      <input type="date" id="file" name="start_at" value="{{ old('start_at') }}" class="text_input_w100" required>
      <br>
      <ul>
        @error('start_at')
        <li class="error">{{ $message }}</li>
        @enderror
      </ul>
      <label class="input_label" for="image_path">お知らせ終了日</label>
      <br>
      <input type="date" id="file" name="end_at" value="{{ old('end_at') }}" class="text_input_w100" required>
      <br>
      <ul>
        @error('end_at')
        <li class="error">{{ $message }}</li>
        @enderror
      </ul>
      <input class="submit_btn" type="submit" value="登録">
    </form>
    <div class="back_btn">
    <a href="javascript:void(0);" onclick="window.history.back();">戻る</a>
    </div>
  </div>
</body>

</html>