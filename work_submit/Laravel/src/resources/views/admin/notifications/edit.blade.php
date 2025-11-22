<html>
  <head>
    <title>お知らせ詳細</title>
    <link rel="stylesheet" href="{{ asset('editnotification.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
  </head>
  <body>
    <div id="container">
      <form method="post" action="{{ route('admin.notifications.update', $notification->id) }}">
        @csrf
        @method('PUT')

        <label class="input_label" for="title">タイトル</label>
        <input type="text" class="text_input_w100" name="title" value="{{ old('title', $notification->title) }}" required maxlength="255">
        @error('title')<div class="error_msg">{{ $message }}</div>@enderror
        <br>

        <label class="input_label" for="text">お知らせ内容</label>
        <textarea class="notification_textarea" name="text" required maxlength="255">{{ old('text', $notification->text) }}</textarea>
        @error('text')<div class="error_msg">{{ $message }}</div>@enderror
        <br>

        <label class="input_label" for="start_at">開始日</label>
        <input type="date" class="text_input_w100" name="start_at" value="{{ old('start_at', $notification->start_at->format('Y-m-d')) }}">
        @error('start_at')<div class="error_msg">{{ $message }}</div>@enderror
        <br>

        <label class="input_label" for="end_at">終了日</label>
        <input type="date" class="text_input_w100" name="end_at" value="{{ old('end_at', $notification->end_at->format('Y-m-d')) }}">
        @error('end_at')<div class="error_msg">{{ $message }}</div>@enderror
        <br>

        <input class="submit_btn" type="submit" value="更新">
      </form>

      <div class="back_btn">
        <a href="{{ route('admin.notifications.index') }}">戻る</a>
      </div>
    </div>
  </body>
</html>