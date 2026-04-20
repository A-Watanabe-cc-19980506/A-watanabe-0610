<html>
  <head>
    <title>お知らせ詳細</title>
    <link rel="stylesheet" href="{{ asset('/css/admin_notification.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
  </head>
  <body>
    <div id="container">

      <form method="POST" action="{{ route('notifications.update', $notification->id) }}">
        @csrf

        <label class="input_label" for="title">タイトル</label>
        <input
          type="text"
          class="text_input_w100"
          name="title"
          value="{{ old('title', $notification->title) }}"
          required
          maxlength="255"
        >
        @error('title')
        <li class="error_msg">{{ $message }}</li>
        @enderror
        <br>

        <label class="input_label" for="content">お知らせ内容</label>
        <br>
        <textarea
          class="notification_textarea"
          name="content"
          required
          maxlength="255"
        >{{ old('content', $notification->content) }}</textarea>
        @error('content')
        <li class="error_msg">{{ $message }}</li>
        @enderror
        <br>

        <input type="hidden" name="id" value="{{ $notification->id }}">

        <label class="input_label" for="start_day">開始日</label>
        <input
          type="date"
          class="text_input_w100"
          name="start_day"
          value="{{ old('start_day', $notification->start_day) }}"
        >
        @error('start_day')
        <li class="error_msg">{{ $message }}</li>
        @enderror
        <br>

        <label class="input_label" for="end_day">終了日</label>
        <input
          type="date"
          class="text_input_w100"
          name="end_day"
          value="{{ old('end_day', $notification->end_day) }}"
        >
        @error('end_day')
        <li class="error_msg">{{ $message }}</li>
        @enderror
        <br>

        <input class="submit_btn" type="submit" value="更新">
      </form>

      <div class="back_btn">
        <a href="{{ route('notifications.index') }}">戻る</a>
      </div>

    </div>
  </body>
</html>