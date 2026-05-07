<html>
  <head>
    <title>お知らせ詳細</title>
    <link rel="stylesheet" href="{{ asset('/css/admin_notification.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
  </head>
  <body>
    <div id="container">
      <form method="post" action="/admin/notifications/{{ $notification->id }}">
        @csrf
        @method('PATCH')
        <label class="input_label" for="title">タイトル</label>
        <br>
        <input class="text_input_w100" type="text" name="title" required value="{{ $notification->title }}" maxlength="255">
        @if( $errors -> has('title') ) <div class="error">{{$errors->first('title')}}</div> @endif
        <br>
        <label class="input_label" for="text">お知らせ内容</label>
        <br>
        <textarea class="text_input_w100 notification_text" name="text" required maxlength="255">{{ $notification->text }}</textarea>
        @if( $errors -> has('text') ) <div class="error">{{$errors->first('text')}}</div>  @endif
        <br>
        <label class="input_label" for="start_at">お知らせ開始日</label>
        <br>
        <input class="text_input_w100" type="date" required value="{{ $notification->start_at }}" name="start_at" >
        <br>
        @if( $errors -> has('start_at') ) <div class="error">{{$errors->first('start_at')}}</div>  @endif
        <label class="input_label" for="end_at">お知らせ終了日</label>
        <br>
        <input class="text_input_w100" type="date" required value="{{ $notification->end_at }}" name="end_at" >
        <br>
        @if( $errors -> has('end_at') ) <div class="error">{{$errors->first('end_at')}}</div>  @endif
        <input class="submit_btn" type="submit" value="更新">
      </form>
      <div class="back_btn">
        <a href="/admin/notifications">戻る</a>
      </div>  
    </body>
</html>