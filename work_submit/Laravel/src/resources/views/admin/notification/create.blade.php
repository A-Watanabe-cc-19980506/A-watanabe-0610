<html>
  <head>
    <title>お知らせ追加</title>
    <link rel="stylesheet" href="{{ asset('/css/admin_notification.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
  </head>
  <body>
    <div id="container">
      <form method="post" action="/admin/notifications">
        @csrf
        <label class="input_label" for="title">タイトル</label>
        <br>
        <input class="text_input_w100" type="text" name="title" required maxlength="255">
        @if( $errors -> has('title') ) <div class="error">{{$errors->first('title')}}</div> @endif
        <br>
        <label class="input_label" for="text">お知らせ内容</label>
        <br>
        <textarea class="text_input_w100 notification_text" name="text" required maxlength="255" ></textarea>
        @if( $errors -> has('text') ) <div class="error">{{$errors->first('text')}}</div>  @endif
        <br>
        <label class="input_label" for="start_at">お知らせ開始日</label>
        <br>
        <input class="text_input_w100" type="date" name="start_at" required >
        <br>
        @if( $errors -> has('start_at') ) <div class="error">{{$errors->first('start_at')}}</div>  @endif
        <label class="input_label" for="end_at">お知らせ終了日</label>
        <br>
        <input class="text_input_w100" type="date" required name="end_at"  >
        @if( $errors -> has('end_at') ) <div class="error">{{$errors->first('end_at')}}</div>  @endif
        <br>
        <input class="submit_btn" type="submit" value="登録">
      </form>
      <div class="back_btn">
        <a href="/admin">戻る</a>
      </div>  
    </div>
  </body>
</html>