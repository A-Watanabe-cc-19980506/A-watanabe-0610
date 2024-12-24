<html>

<head>
    <title>お知らせ詳細</title>
    <link rel="stylesheet" href="{{ asset('/css/admin_notification.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
    <div id="container">
        <form method="POST" action="{{ route('admin.notificationUpdate') }}">
            @csrf
            <label class="input_label" for="title">タイトル</label>
            <br>
            <input class="text_input_w100" type="text" name="title" maxlength="255"
                value="{{ $notification->title }}" required>
            @error('title')
                <div>
                    <li class="error_msg">{{ $errors->first('title') }}</li>
                </div>
            @enderror
            <br>
            <label class="input_label" for="text">お知らせ内容</label>
            <br>
            <textarea class="notification_textarea" name="text" maxlength="255" required>{{ $notification->text }}</textarea>
            @error('text')
                <div>
                    <li class="error_msg">{{ $errors->first('text') }}</li>
                </div>
            @enderror
            <br>
            <input type="hidden" name="id" value="{{ $notification->id }}">
            <br>
            <label class="input_label" for="start_at">開始日</label>
            <br>
            <input class="text_input_w100" type="date" name="start_at"
                value="{{ Carbon\Carbon::parse($notification->start_at)->format('Y-m-d') }}" required>
            @error('start_at')
                <div>
                    <li class="error_msg">{{ $errors->first('start_at') }}</li>
                </div>
            @enderror
            <br>
            <label class="input_label" for="end_at">終了日</label>
            <br>
            <input class="text_input_w100" type="date" name="end_at"
                value="{{ Carbon\Carbon::parse($notification->end_at)->format('Y-m-d') }}" required>
            @error('end_at')
                <div>
                    <li class="error_msg">{{ $errors->first('end_at') }}</li>
                </div>
            @enderror
            <br>
            <input class="submit_btn" type="submit" value="更新">
        </form>
        <div class="back_btn">
            <a href="{{ route('admin.showNotificationIndex') }}">戻る</a>
        </div>
    </div>
</body>

</html>
