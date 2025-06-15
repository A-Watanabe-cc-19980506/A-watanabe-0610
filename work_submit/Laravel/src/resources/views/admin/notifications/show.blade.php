<html>
<head>
    <title>お知らせ詳細</title>
    <link rel="stylesheet" href="{{ asset('/css/shows.css') }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0">
</head>
<body>
    <div id="container">
       <form method="POST" action="{{ route('admin.notifications.update', ['id' => $notification->id]) }}">
         @csrf
          @method('PUT')

        <label class="input_label" for="title">タイトル</label>
        <input type="text" class="text_input_w100" name="title" value="{{ $notification->title }}" required maxlength="255">
        @error('title')
    <div style="color:red;">{{ $message }}</div>
        @enderror
        <br>
        <label class="input_label" for="text">お知らせ内容</label>
        <br>
        <textarea class="notification_textarea" name="body" required maxlength="255">{{ $notification->body }}</textarea>
        @error('body')
    <div style="color:red;">{{ $message }}</div>
        @enderror
        <br>
        <input type="hidden" name="id" value="{{ $notification->id }}">
        <br>
        <label class="input_label" for="start_date">開始日</label>
        <input type="date" class="text_input_w100" name="start_date" value="{{ $notification->start_date }}">
        @error('start_date')
    <div style="color:red;">{{ $message }}</div>
        @enderror
        <br>
        <label class="input_label" for="end_date">終了日</label>
        <input type="date" class="text_input_w100" name="end_date" value="{{ $notification->end_date }}">
        @error('end_date')
    <div style="color:red;">{{ $message }}</div>
        @enderror
        <br>
        <input type="submit" class="submit_btn" value="更新">
    </form>
    <div class="back_btn">
        <a href="{{ route('admin.notifications.index') }}" style="margin-top: 20px;">戻る</a>
    </div>
    </div>
        @yield('content')
    </div>
</body>
</html>