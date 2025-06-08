<html>
  <head>
    <title>お知らせ追加</title>
    <link rel="stylesheet" href="{{ asset('/css/admin_product.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
  </head>
  <body>
    <div id="container">
      <form method="post" action="" enctype="multipart/form-data">
        @csrf
        <label class="input_label" for="news_title">タイトル</label>
        <br>
        <input class="text_input_w100" name="news_title" type="text" required>
        <br>
        <label class="input_label" for="news">お知らせ</label>
        <br>
        <input class="text_input_w100" type="text" name="news" required>
        <br>
        <label class="input_label" for="news_start">お知らせ開始日</label>
        <br>
        <input class="text_input_w100" type="date" name="news_start" required>
        <br>
        <label class="input_label" for="news_stop">お知らせ終了日</label>
        <br>
        <input class="text_input_w100" type="date" name="news_stop" required>
        <br>
        <input class="submit_btn" type="submit" value="登録">
      </form>
      <div class="back_btn">
        <a href="">戻る</a>
      </div>  
    </div>
  </body>
</html>