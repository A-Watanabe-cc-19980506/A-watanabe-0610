<html>
  <head>
    <title>お知らせ詳細</title>
    <link rel="stylesheet" href="{{ asset('/css/notification_show.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
  </head>
  <body>
    <div id="container">
      <form method="post" action="{{route('admin.notifications.update',['notification' => $record_info['id']])}}">
        @csrf
        @method('PUT')
        <label class="input_label" for="title">タイトル</label>
        <input type="text" class="text_input_w100" name="title" value="<?php echo $record_info['title']; ?>" required maxlength="255">
        <div style="color:red;">
            <div class="error_msg"><?php echo $errors->first('title') ?></div>
        </div>
        <br>
        <label class="input_label" for="text">お知らせ内容</label>
        <br>
        <textarea class="notification_textarea" name="text" required maxlength="255"><?php echo $record_info['text']; ?></textarea>
        <div style="color:red;">
            <div class="error_msg"><?php echo $errors->first('text') ?></div>
        </div>
        <br>
        <input type="hidden" name="id" value="<?php echo $record_info['id']; ?>">
        <br>
        <label class="input_label" for="start_at">開始日</label>
        <input type="date" class="text_input_w100" name="start_at" value="<?php echo $record_info['start_at']; ?>">
        <div style="color:red;">
            <div class="error_msg"><?php echo $errors->first('start_at') ?></div>
        </div>
        <br>
        <label class="input_label" for="start_at">終了日</label>
        <input type="date" class="text_input_w100" name="end_at" value="<?php echo $record_info['end_at']; ?>">
        <div style="color:red;">
            <div class="error_msg"><?php echo $errors->first('end_at') ?></div>
        </div>
        <br>
        <input class="submit_btn" type="submit" value="更新">
      </form>
      <div class="back_btn">
        <a href="{{route('admin.notifications.index')}}">戻る</a>
      </div>  
    </div>
  </body>
</html>