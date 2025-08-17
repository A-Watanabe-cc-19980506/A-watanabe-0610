<html>

<head>
  <title>お知らせ追加</title>
  <link rel="stylesheet" href="{{ asset('/css/admin_notification.css') }}">
  <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
  <div id="container">
    <form method="post" action="{{ route('admin.notification.store') }}" enctype="multipart/form-data">
      @csrf
      <label class="input_label" for="title">タイトル</label>
      <br>
      <input class="text_input_w100" type="text" name="title" required maxlength="255" value="{{old('title')}}">
      @if ($errors->has('title'))
      <div class="error_msg">{{ $errors->first('title') }}</div>
      @endif
      <br>
      <label class="input_label" for="content">お知らせ内容</label>
      <br>
      <textarea style="height: 11.2%" class="text_input_w100" name="content" required maxlength="255">{{old('content')}}</textarea>
      @if ($errors->has('content'))
      <div class="error_msg">{{ $errors->first('content') }}</div>
      @endif
      <br>
      <label class="input_label" for="start_date">お知らせ開始日</label>
      <br>
      <input class="text_input_w100" type="date" name="start_date" required value="{{old('start_date')}}">
      @if ($errors->has('start_date'))
      <div class="error_msg">{{ $errors->first('start_date') }}</div>
      @endif
      <br>
      <label class="input_label" for="end_date">お知らせ終了日</label>
      <br>
      <input class="text_input_w100" type="date" name="end_date" required value="{{old('end_date')}}">
      @if ($errors->has('end_date'))
      <div class="error_msg">{{ $errors->first('end_date') }}</div>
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