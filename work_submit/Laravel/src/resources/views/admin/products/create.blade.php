<html>
  <head>
    <title>商品追加</title>
    <link rel="stylesheet" href="{{ asset('create.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
  </head>
  <body>
    <div id="container">
      <form method="post" action="{{ route('admin.products.store') }}" enctype="multipart/form-data">
       @csrf
        <label class="input_label" for="category_id">カテゴリ</label>
        <br>
        <select class="text_input_w100" name="category_id" required>
                      <option value="1" >ファッション</option>
                      <option value="2" >ホビー</option>
                      <option value="3" >書籍</option>
                  </select>
                <br>
        <label class="input_label" for="name">商品名</label>
        <br>
        <input class="text_input_w100" type="text" name="name" value="" required maxlength="255">
                <br>
        <label class="input_label" for="price">価格</label>
        <br>
        <input class="text_input_w100" type="number" name="price" value="" required min="0" max="999999999">
                        <br>
        <label class="input_label" for="image_path">商品画像</label>
        <br>
        <input type="file" id="file" name="image_path" class="form-control" required>
                <br>
        <input class="submit_btn" type="submit" value="登録">
      </form>
      <div class="back_btn">
        <a href="{{ route('admin.index') }}">戻る</a>
      </div>  
    </div>
  </body>
</html>