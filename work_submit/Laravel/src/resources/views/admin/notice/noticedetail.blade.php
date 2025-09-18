<!DOCTYPE html>
<html lang="ja">
  <head>
    <meta charset="utf-8">
    <title>お知らせ詳細</title>
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/registration.css?v=20250918') }}">
  </head>
  <body>
    <div id="container">
      <form method="POST" action="{{ route('admin.notices.update', $notice) }}">
        @csrf
        @method('PUT')
        <label class="input_label" for="title">タイトル</label>
        <br>
        <input class="text_input_w100" type="text" name="title" id="title" value="{{ old('title', $notice->title) }}" required maxlength="255">
        @error('title')<div class="error_msg">{{ $message }}</div>@enderror
        <br>
        <label class="input_label" for="text">お知らせ内容</label>
        <br>
        <textarea class="text_input_w100" name="text" id="text" required maxlength="255">{{ old('text', $notice->body) }}</textarea>
        @error('text')<div class="error_msg">{{ $message }}</div>@enderror
        <br>
        <label class="input_label" for="start_at">お知らせ開始日</label>
        <br>
        <input class="text_input_w100" type="date" name="start_at" id="start_at" value="{{ old('start_at', optional($notice->start_at)->format('Y-m-d')) }}" required>
        @error('start_at')<div class="error_msg">{{ $message }}</div>@enderror
        <br>
        <label class="input_label" for="end_at">お知らせ終了日</label>
        <br>
        <input class="text_input_w100" type="date" name="end_at" id="end_at" value="{{ old('end_at', optional($notice->end_at)->format('Y-m-d')) }}" required>
        @error('end_at')<div class="error_msg">{{ $message }}</div>@enderror
        <br>
        <input class="submit_btn" type="submit" value="更新">
      </form>
      <div class="back_btn" style="margin-top:16px;">
        <a href="{{ route('admin.notices.index') }}">戻る</a>
      </div>
    </div>
  </body>
</html>
