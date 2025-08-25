{{-- resources/views/admin/notifications/edit.blade.php --}}
<html>

<head>
  <title>お知らせ詳細</title>
  <link rel="stylesheet" href="{{ asset('/css/notification.css') }}">
  <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
  <div id="container">
    <form method="POST" action="{{ route('admin.notifications.update', ['notification' => $notification->id]) }}">
      @csrf
      @method('PUT')

      {{-- タイトル --}}
      <label class="input_label" for="title">タイトル</label>
      <input type="text" class="text_input_w100" name="title"
        value="{{ old('title', $notification->title) }}" required maxlength="255">
      @error('title')
        <div class="error_msg">{{ $message }}</div>
      @enderror
      <br>

      {{-- お知らせ内容 --}}
      <label class="input_label" for="text">お知らせ内容</label>
      <br>
      <textarea class="text_input_w100 notification_textarea" name="text" required maxlength="255">{{ old('text', $notification->text) }}</textarea>
      @error('text')
        <div class="error_msg">{{ $message }}</div>
      @enderror
      <br>

      {{-- hiddenでID保持 --}}
      <input type="hidden" name="id" value="{{ $notification->id }}">

      {{-- 開始日 --}}
      <label class="input_label" for="start_at">開始日</label>
      <input type="date" class="text_input_w100" name="start_at"
        value="{{ old('start_at', $notification->start_at->format('Y-m-d')) }}">
      @error('start_at')
        <div class="error_msg">{{ $message }}</div>
      @enderror
      <br>

      {{-- 終了日 --}}
      <label class="input_label" for="end_at">終了日</label>
      <input type="date" class="text_input_w100" name="end_at"
        value="{{ old('end_at', $notification->end_at->format('Y-m-d')) }}">
      @error('end_at')
        <div class="error_msg">{{ $message }}</div>
      @enderror
      <br>

      {{-- 更新ボタン --}}
      <input class="submit_btn" type="submit" value="更新">
    </form>

    {{-- 戻るボタン --}}
    <div class="back_btn">
      <a href="{{ route('admin.notifications.index') }}">戻る</a>
    </div>
  </div>
</body>

</html>