<html lang="ja">
  <head>
    <title>商品一覧</title>
    <link rel="stylesheet" href="{{ asset('/css/admin/admin_notification.css') }}">
  </head>
  <body>
    <div id="container">
      <form method="post" action="{{ route('admin.notification.update', ['id' => $notification->id]) }}" enctype="multipart/form-data">
        @csrf
        <label class="input_label" for="title">タイトル</label>
        <input class="text_input_w100" name="title" value="{{ $notification->title }}" maxlength="255" required>
        @error('title')
          <li class="error">{{ $message }}</li>
        @enderror
        <label class="input_label" for="text">お知らせ内容</label>
        <textarea class="notification_textarea" name="text" maxlength="255" required>{{ $notification->text }}</textarea>
        <br>
        @error('text')
          <li class="error">{{ $message }}</li>
        @enderror
        <br>
        <label class="input_label" for="started_at">開始日</label>
        <input class="text_input_w100" type="date" name="start_at" value="{{ $notification->start_at }}" required>
        @error('start_at')
          <li class="error">{{ $message }}</li>
        @enderror
        <label class="input_label" for="ended_at">終了日</label>
        <input class="text_input_w100" type="date" name="end_at" value="{{ $notification->end_at }}" required>
        @error('end_at')
          <li class="error">{{ $message }}</li>
        @enderror
        <input class="submit_btn" style="margin-top: 30px;" type="submit" value="更新">
      </form>
      <div class="back_btn">
        <a href="{{ route('admin.notification.list') }}">戻る</a>
      </div>
    </div>
  </body>
</html>