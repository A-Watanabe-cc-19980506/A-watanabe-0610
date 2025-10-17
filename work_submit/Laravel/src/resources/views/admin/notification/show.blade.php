<html>

<head>
    <title>お知らせ詳細</title>
    <link rel="stylesheet" href="{{ asset('/css/admin_common.css') }}">
    <link rel="stylesheet" href="{{ asset('/css/admin_notification.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
    <div id="container">
        <form method="post" action="{{ route('admin.notifications.update', $notification->id) }}">
            @csrf
            @method('PATCH')
            {{-- タイトル --}}
            <label class="input_label" for="title">タイトル</label>
            <input class="text_input_w100" type="text" name="title"
                value="{{ old('title', $notification->title) }}" required maxlength="255">
            @if ($errors->has('title'))
                <li class="error_msg">{{ $errors->first('title') }}</li>
            @endif
            <br>
            {{-- お知らせ内容 --}}
            <label class="input_label" for="text">お知らせ内容</label>
            <br>
            <textarea class="notification_textarea" name="text" required maxlength="255">{{ old('text', $notification->text) }}</textarea>
            @if ($errors->has('text'))
                <li class="error_msg">{{ $errors->first('text') }}</li>
            @endif
            <br>
            <br>
            {{-- お知らせ開始日 --}}
            <label class="input_label" for="start_at">開始日</label>
            <input class="text_input_w100" type="date" name="start_at"
                value="{{ old('start_at', $notification->start_at->format('Y-m-d')) }}" required>
            @if ($errors->has('start_at'))
                <li class="error_msg">{{ $errors->first('start_at') }}</li>
            @endif
            <br>
            {{-- お知らせ終了日 --}}
            <label class="input_label" for="end_at">終了日</label>
            <input class="text_input_w100" type="date" name="end_at"
                value="{{ old('end_at', $notification->end_at->format('Y-m-d')) }}" required>
            @if ($errors->has('end_at'))
                <li class="error_msg">{{ $errors->first('end_at') }}</li>
            @endif
            <br>
            <input class="submit_btn_detail" type="submit" value="更新">
        </form>
        <div class="back_btn">
            <a href="{{ route('admin.notifications.index') }}">戻る</a>
        </div>
    </div>

</body>

</html>
