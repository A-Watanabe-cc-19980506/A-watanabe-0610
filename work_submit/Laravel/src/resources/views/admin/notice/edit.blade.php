<!DOCTYPE html>
<html lang="ja">
  <head>
    <meta charset="utf-8">
    <title>お知らせ編集</title>
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/registration.css') }}">
  </head>
  <body>
    <div id="container">
      <form method="POST" action="{{ route('admin.notices.update', $notice) }}">
        @csrf
        @method('PUT')
        <label class="input_label" for="title">タイトル</label>
        <input class="text_input_w100" type="text" name="title" id="title" value="{{ old('title', $notice->title) }}" required maxlength="255">
        @error('title')<div class="error_msg">{{ $message }}</div>@enderror
        <label class="input_label" for="body">お知らせ内容</label>
        <textarea class="text_input_w100" name="body" id="body" required maxlength="255">{{ old('body', $notice->body) }}</textarea>
        @error('body')<div class="error_msg">{{ $message }}</div>@enderror
        <label class="input_label" for="start_at">お知らせ開始日</label>
        <input class="text_input_w100" type="date" name="start_at" id="start_at" value="{{ old('start_at', optional($notice->start_at)->format('Y-m-d')) }}" required>
        @error('start_at')<div class="error_msg">{{ $message }}</div>@enderror
        <label class="input_label" for="end_at">お知らせ終了日</label>
        <input class="text_input_w100" type="date" name="end_at" id="end_at" value="{{ old('end_at', optional($notice->end_at)->format('Y-m-d')) }}" required>
        @error('end_at')<div class="error_msg">{{ $message }}</div>@enderror
        <input class="submit_btn" type="submit" value="更新">
      </form>
      <div class="back_btn">
        <a href="{{ route('admin.notices.index') }}">戻る</a>
      </div>
    </div>
  </body>
</html>
