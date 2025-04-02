<html>
  <head>
    <title>お知らせ詳細</title>
    <link rel="stylesheet" href="{{ asset('/css/admin_notification.css') }}">
    <meta name="viewport" content="widdiv=device-widdiv,initial-scale=1.0,minimum-scale=1.0">
  </head>
  <body>
  <div id="container">
      <form method="post" action="{{ route('admin.notification.update', $notification->id) }}" enctype="multipart/form-data">
        @method('PUT')
        {{ csrf_field() }}
        <br>
        <label class="input_label" for="title">タイトル</label>
        <br>
        <input class="text_input_w100" type="text" name="title" value="{{$notification->title}}" required maxlength="255">
        @error('title')
          <p class="error-message">・{{ $message }}</p>
        @enderror
        <br>
        <label class="input_label" for="text">お知らせ内容</label>
        <br>
        <textarea class="text_input_w400" type="textarea" name="text" required maxlength="255">{{$notification->text}}</textarea>
        @error('text')
          <p class="error-message">・{{ $message }}</p>
        @enderror
        <br>
        <label class="input_label" for="start_at">開始日</label>
        <br>
        <input class="text_input_w100" type="date" name="start_at" value="{{$notification->start_at}}" required>
        @error('start_at')
          <p class="error-message">・{{ $message }}</p>
        @enderror        <br>
        <label class="input_label" for="end_at">終了日</label>
        <br>
        <input class="text_input_w100" type="date" name="end_at" value="{{$notification->end_at}}" required>
        @error('end_at')
          <p class="error-message">・{{ $message }}</p>
        @enderror
        <br>
        <input class="submit_btn" type="submit" value="更新">
      </form>
      <div class="back_btn">
        <a href="{{ route('admin.notification.index') }}">戻る</a>
      </div>  
    </div>
  </body>
</html>