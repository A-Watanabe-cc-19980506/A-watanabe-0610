<!DOCTYPE html>
<html lang="ja">
  <head>
    <title>お知らせ追加</title>
    <link rel="stylesheet" href="{{ asset('css/admin_notification.css') }}">
    <meta  charset="UTF-8" name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
  </head>
  <body>
    <div id="container">
      <form method="post" action="{{ route('admin.notifications.store' ) }}">
        @csrf

        <label class="input_label" for="title">タイトル</label>
        <br>
        <input class="text_input_w100" type="text" name="title" value="{{ old('title') }}" maxlength="255">
        @error('title')
            <p class="error-msg">{{ $message }}</p>
        @enderror
        <br>
        <label class="input_label" for="text">お知らせ内容</label>
        <br>
        <textarea  class="text_input_w100 textarea-notice" name="body"  maxlength="255">{{ old('body') }}</textarea>
        @error('body')
            <p class="error-msg">{{ $message }}</p>
        @enderror
                <br>
        <label class="input_label" for="start_at">お知らせ開始日</label>
        <br>
        <input class="text_input_w100" type="date" name="start_date" value="{{ old('start_date') }}" >
        @error('start_date')
            <p class="error-msg">{{ $message }}</p>
        @enderror
        <br>
        <label class="input_label" for="end_at">お知らせ終了日</label>
        <br>
        <input class="text_input_w100" type="date" name="end_date" value="{{ old('end_date') }}">
        @error('end_date')
            <p class="error-msg">{{ $message }}</p>
        @enderror
        <br>
        <input class="submit_btn" type="submit" value="登録">
      </form>
      <div class="back_btn">
        <a href="{{ route('admin.index') }}">戻る</a>
      </div>  
    </div>
  
</body></html>