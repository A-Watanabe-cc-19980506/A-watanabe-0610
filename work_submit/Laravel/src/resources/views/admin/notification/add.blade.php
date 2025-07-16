<html>
  <head>
    <title>お知らせ追加</title>
    <link rel="stylesheet" href="{{ asset('/css/admin_product.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
  </head>
  <body>
    <div id="container">
      <form method="post" action="{{ route('admin.notification.post') }}" enctype="multipart/form-data">
        @csrf
        <label class="input_label" for="category_id">タイトル</label>
        <br>
        <input class="text_input_w100" name="category_id" required>
        </input>
        <br>
        <label class="input_label" for="name">お知らせ内容</label>
        <br>
        <input class="text_input_w100" type="text" name="name" required>
        <br>
        <label class="input_label" for="price">お知らせ開始日</label>
        <br>
        <input class="text_input_w100" type="number" name="price" required>
        <br>
        <label class="input_label" for="image_path">お知らせ終了日</label>
        <br>
        <input type="file" id="file" name="image_path" class="form-control">
        <br>
        <input class="submit_btn" type="submit" value="登録">
      </form>
      <div class="back_btn">
        <a href="{{ route('admin.index') }}">戻る</a>
      </div>  
    </div>
  </body>
</html>