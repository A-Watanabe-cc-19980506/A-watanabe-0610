<html>
  <head>
    <title>商品紹介</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
  </head>
  <body>
    <div id="detail_body">
      <form method="post" action="{{ route('product') }}">
        <input>
        <label class="input_label">商品名</label>
        <input type="text" class="input_text" name="name" required maxlength="255">
        <br>
        <label class="input_label">値段</label>
        <input type="number" class="input_text" name="price" required min="0" max="999999999">
        <br>
        <label class="input_label">カテゴリ</label>
        <span></span>
        <br>
        <label>商品画像</label>
        <img class="detail_img">
        <br>
        <input class="upload" type="submit" value="更新">
      </form>
      <div class="back_btn">
        <a href="{{ route('admin.index') }}">戻る</a>
      </div>
    </div>
  </body>
</html>

