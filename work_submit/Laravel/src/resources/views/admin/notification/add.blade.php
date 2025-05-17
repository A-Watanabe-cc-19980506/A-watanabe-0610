<html>
  <head>
    <title>お知らせ追加</title>
    <link rel="stylesheet" href="{{ asset('/css/admin_notification.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
  </head>
  <body>
    <div id="container">
      <form method="post" action="{{ route('admin.notification.regist')}}">
        @csrf
        <label class="input_label" for="title" >タイトル</label>
        <br>
        <input class="text_input_w100" type="text" name="title" value = "{{ old('title') }}" required maxlength="255">
        <div style="color:red;">
            <div class="error_msg"><?php echo $errors->first('title') ?></div>
        </div>
        <br>
        <label class="input_label" for="text">お知らせ内容</label>
        <br>
        <textarea style="height: 11.2%" class="text_input_w100" name="text" required maxlength="255">{{ old('text') }}"</textarea>
        <div style="color:red;">
            <div class="error_msg"><?php echo $errors->first('text') ?></div>
        </div>
        <br>
        <label class="input_label" for="start_at">お知らせ開始日</label>
        <br>
        <input class="text_input_w100" type="date" name="start_at" value = "{{ old('start_at') }}" required>
        <div style="color:red;">
            <div class="error_msg"><?php echo $errors->first('start_at') ?></div>
        </div>
        <br>
        <label class="input_label" for="end_at">お知らせ終了日</label>
        <br>
        <input class="text_input_w100" type="date" name="end_at" value = "{{ old('end_at') }}" required>
        <div style="color:red;">
            <div class="error_msg"><?php echo $errors->first('end_at') ?></div>
        </div>
        <br>
        <input class="submit_btn" type="submit" value="登録">
      </form>
      <div class="back_btn">
        <a href="{{ route('admin.back')}}">戻る</a>
      </div>  
    </div>
  </body>
</html>