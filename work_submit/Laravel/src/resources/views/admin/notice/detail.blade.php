<html>
<head>
    <title>お知らせ詳細</title>
    <link rel="stylesheet" href="{{ asset('/css/details.css') }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0">
</head>
<body>
    <div id="container">
       <form method="POST" action="{{ route('admin.notice.update', ['id' => $notice->id]) }}">
         @csrf
          @method('PUT')

        <label class="input_label" for="title">タイトル</label>
        <input type="text" class="text_input_w100" name="title" value="{{ $notice->title }}" required maxlength="255">
        <br>
        <label class="input_label" for="text">お知らせ内容</label>
        <br>
        <textarea class="notification_textarea" name="body" required maxlength="255">{{ $notice->body }}</textarea>
        <br>
        <input type="hidden" name="id" value="{{ $notice->id }}">
        <br>
        <label class="input_label" for="start_date">開始日</label>
        <input type="date" class="text_input_w100" name="start_date" value="{{ $notice->start_date }}">
        <br>
        <label class="input_label" for="end_date">終了日</label>
        <input type="date" class="text_input_w100" name="end_date" value="{{ $notice->end_date }}">
        <br>
        <input type="submit" class="submit_btn" value="更新">
    </form>
    <div class="back_btn">
        <a href="{{ route('admin.notice.index') }}" style="margin-top: 20px;">戻る</a>
    </div>
    </div>
        @yield('content')
    </div>
</body>
</html>