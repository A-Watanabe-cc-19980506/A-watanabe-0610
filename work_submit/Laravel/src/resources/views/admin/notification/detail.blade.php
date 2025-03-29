@php
use Illuminate\Support\Facades\Date;

// dump($notification);
// dump($notification->start_at);

// dd(Date::parse($notification->start_at)->format("Y-m-d"));

@endphp

<html>

<head>
  <title>お知らせ詳細</title>
  <link rel="stylesheet" href="{{ asset('/css/admin_notification.css') }}">
  <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
  <div id="container">
    <form method="post" action="/admin/notification/detail">
      {{-- csrfトークン --}}
      @csrf

      {{-- タイトル --}}
      <label class="input_label" for="title">タイトル</label>
      <input type="text" class="text_input_w100" name="title" value="{{ $notification->title }}" required
        maxlength="255">
      <br>

      {{-- エラーメッセージ --}}
      @if ($errors->has('title'))
      <div class="error_msg">{{ $errors->first('title') }}</div>
      <br>
      @endif

      {{-- お知らせ内容 --}}
      <label class="input_label" for="text">お知らせ内容</label>
      <textarea class="notification_textarea" name="text" required maxlength="255">{{ $notification->text}}</textarea>
      <br>
      <br>
     

      {{--エラーメッセージ --}}
      @if ($errors->has('text'))
      <div class="error_msg">{{ $errors->first('text') }}</div>
      @endif

      {{-- 開始日 --}}
      <br>
      <label class="input_label" for="start_at">開始日</label>
      {{-- <input type="date" class="text_input_w100" name="start_at"
        value="{{ Date::parse($notification->start_at)->format(" Y/m/d") }}"> --}}
      {{-- <input type="date" class="text_input_w100" name="start_at" value="{{ $notification->start_at }}"> --}}
      <input type="date" class="text_input_w100" name="start_at" required
        value="{{ Date::parse($notification->start_at)->format("Y-m-d") }}">
      <br>

      {{-- エラーメッセージ --}}
      @if ($errors->has('start_at'))
      <div class="error_msg">{{ $errors->first('start_at') }}</div>
      @endif

      <br>

      {{-- 終了日 --}}
      <label class="input_label" for="start_at">終了日</label>
      <input type="date" class="text_input_w100" name="end_at" required value="{{ Date::parse($notification->end_at)->format("Y-m-d") }}">
      <br>

      {{-- エラーメッセージ --}}
      @if ($errors->has('end_at'))
      <div class="error_msg">{{ $errors->first('end_at') }}</div>
      @endif

      <br>

      {{-- 対象お知らせのIDをhidden埋め込みで送信 これ、実際にやったら他人に書き換えられて大変なので絶対やらないこと --}}
      <input type="hidden" name="id" value="{{ $notification->id }}">
      <input class="submit_btn" type="submit" value="更新">
    </form>
    <div class="back_btn">
      <a href="/admin/notification">戻る</a>
    </div>
  </div>
</body>

</html>
