<html lang="ja">
  <head>
    <title>お知らせ追加</title>
    <link rel="stylesheet" href="{{ asset('/css/admin/admin_notification.css') }}">
  </head>
  <body>
    <div id="container">
      <form method="post" action="{{ route('admin.notification.store') }}" enctype="multipart/form-data">
        @csrf
        <label class="input_label" for="title">タイトル</label>
        <br>
        <input class="text_input_w100" type="text" name="title" maxlength="255" required>
        @error('title')
          <li class="error">{{ $message }}</li>
        @enderror
        <br>
        <label class="input_label" for="notice">お知らせ内容</label>
        <br>
        <textarea style="height: 11.2%;" class="text_input_w100" name="text" cols="30" rows="10" maxlength="255" required></textarea>
        @error('text')
          <li class="error">{{ $message }}</li>
        @enderror
        <br>
        <label class="input_label" for="day">お知らせ開始日</label>
        <br>
        <input class="text_input_w100" type="date" name="start_at" required>
        @error('start_at')
          <li class="error">{{ $message }}</li>
        @enderror
        <br>
        <label class="input_label" for="day">お知らせ終了日</label>
        <br>
        <input class="text_input_w100" type="date" name="end_at" required>
        @error('end_at')
          <li class="error">{{ $message }}</li>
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