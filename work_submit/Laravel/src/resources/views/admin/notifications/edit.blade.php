<html>
  <head>
    <title>お知らせ詳細</title>
    <link rel="stylesheet" href="{{ asset('css/admin_notification.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
  </head>
  <body>
    <div id="container">
      <form method="POST" action="{{ route('admin.notifications.update', $notification->id) }}">
        @csrf
        @method('PUT')

        <label class="input_label" for="title">タイトル</label>
        <input class="text_input_w100" type="text" name="title" value="{{ old('title', $notification->title) }}" required maxlength="255">
        @error('title')
          <p class="error_message">{{ $message }}</p>
        @enderror
        <br>

        <label class="input_label" for="text">お知らせ内容</label>
        <textarea class="notification_textarea" name="text" required maxlength="255">{{ old('text', $notification->text) }}</textarea>
        @error('text')
          <p class="error_message">{{ $message }}</p>
        @enderror
        <br>

        <label class="input_label" for="start_at">お知らせ開始日</label>
        <input class="text_input_w100" type="date" name="start_at"
              value="{{ old('start_at', \Carbon\Carbon::parse($notification->start_at)->format('Y-m-d')) }}" required>
        @error('start_at')
          <p class="error_message">{{ $message }}</p>
        @enderror
        <br>

        <label class="input_label" for="end_at">お知らせ終了日</label>
        <input class="text_input_w100" type="date" name="end_at"
              value="{{ old('end_at', \Carbon\Carbon::parse($notification->end_at)->format('Y-m-d')) }}" required>
        @error('end_at')
          <p class="error_message">{{ $message }}</p>
        @enderror
        <br>
        <input class="submit_btn" type="submit" value="更新">
      </form>

      <div class="back_btn">
        <a href="{{ route('admin.notifications.index') }}">戻る</a>
      </div>
    </div>
  </body>
</html>
