@php

//エラー時に保持する値の用途としての変数に直前でリクエストした値（old session）を代入
$old_title = old('title');
$old_text = old('text');
$old_start_at = old('start_at');
$old_end_at = old('end_at');

@endphp

<html>

<head>
  <title>お知らせ追加</title>
  <link rel="stylesheet" href="{{ asset('/css/admin_notification.css') }}">
  <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
  <div id="container">
    <form method="post" action="/admin/notification">
      {{-- csrfトークン --}}
      @csrf
      
      {{-- タイトル --}}
      <label class="input_label" for="title">タイトル</label>

      {{-- バリデーションエラー（空欄・条件に合わない値入力）発生時 + 通常時 --}}
      <input class="text_input_w100" type="text" name="title" value="{{ $old_title }}" required maxlength="255">
      
      {{-- エラーメッセージ --}}
      @if ($errors->has('title'))
      <div class="error_msg">{{ $errors->first('title') }}</div>
      @endif

      <br>

      {{-- お知らせ内容 --}}
      <label class="input_label" for="text">お知らせ内容</label>

      {{-- バリデーションエラー（空欄・条件に合わない値入力）発生時 + 通常時  --}}
      <textarea style="height: 11.2%" class="text_input_w100" name="text" required maxlength="255">{{ $old_text }}</textarea>

      {{--エラーメッセージ --}}
      @if ($errors->has('text'))
      <div class="error_msg">{{ $errors->first('text') }}</div>
      @endif

      <br>
      
      {{-- お知らせ開始日 --}}
      <label class="input_label" for="start_at">お知らせ開始日</label>

      {{-- バリデーションエラー（空欄・条件に合わない値入力）発生時 + 通常時 --}}
      <input class="text_input_w100" type="date" name="start_at" value="{{ $old_start_at }}" required>

      {{-- エラーメッセージ --}}
      @if ($errors->has('start_at'))
      <div class="error_msg">{{ $errors->first('start_at') }}</div>
      @endif

      <br>

      {{-- お知らせ終了日 --}}
      <label class="input_label" for="end_at">お知らせ終了日</label>

      {{-- バリデーションエラー（空欄・条件に合わない値入力）発生時 + 通常時 --}}
      <input class="text_input_w100" type="date" name="end_at" value="{{ $old_end_at }}" required>

      {{-- エラーメッセージ --}}
      @if ($errors->has('end_at'))
      <div class="error_msg">{{ $errors->first('end_at') }}</div>
      @endif

      <br>

      <input class="submit_btn" type="submit" value="登録">
    </form>
    <div class="back_btn">
      <a href="/admin">戻る</a>
    </div>
  </div>
</body>

</html>
