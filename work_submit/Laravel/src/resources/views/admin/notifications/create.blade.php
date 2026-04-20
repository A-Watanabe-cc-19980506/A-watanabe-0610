
<html>
  <head>
    <title>お知らせ追加</title>
    <link rel="stylesheet" href="{{ asset('/css/admin_notification.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
  </head>
  <body>
    <div id="container">
      <form method="post" action="{{ route('notifications.store') }}">
        @csrf
        <label class="input_label" for="title">タイトル</label>
        <br>
        <input class="text_input_w100" type="text" name="title" value="{{ old('title') }}" required maxlength="255">
        @error('title')
          <li class="error_msg">{{ $message }}</li>
         @enderror
        <br>
        <label class="input_label" for="text">お知らせ内容</label>
        <br>
        <textarea style="height: 11.2%" class="text_input_w100" name="content" value="{{ old('content') }}"required maxlength="255"></textarea>
        @error('content')
          <li class="error_msg">{{ $message }}</li>
         @enderror
        <br>
        <label class="input_label" for="start_day">お知らせ開始日</label>
        <br>
        <input class="text_input_w100" type="date" name="start_day" value="{{ old('start_day') }}" required>
         @error('start_day')
          <li class="error_msg">{{ $message }}</li>
         @enderror       
        <br>
        <label class="input_label" for="end_day">お知らせ終了日</label>
        <br>
        <input class="text_input_w100" type="date" name="end_day" value="{{ old('end_day') }}" required>
        @error('end_day')
          <li class="error_msg">{{ $message }}</li>
         @enderror
        <br>
        <input class="submit_btn" type="submit" value="登録">
      </form>
      <div class="back_btn">
        <a href="/admin">戻る</a>
      </div>  
    </div>
  </body>
</html>
