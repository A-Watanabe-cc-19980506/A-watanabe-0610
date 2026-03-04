<html>

<head>
    <title>お知らせ詳細</title>
    <link rel="stylesheet" href="{{ asset('/css/admin_notification.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
    <div id="container">
        <form method="post" action="{{ route('admin.notification.update', ['notification' => $notification->id]) }}"
            enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <label class="input_label" for="title">タイトル</label>
            <input type="text" class="text_input_w100" name="title" required maxlength="255"
                value="{{ old('title', $notification->title) }}">
            <br>
            @error('title')
                <li class="error_msg">{{$message}}</li>
            @enderror
            <br>
            <label class="input_label" for="text">お知らせ内容</label>
            <br>
            <textarea class="notification_textarea" name="text" required
                maxlength="255">{{ old('text', $notification->text) }}</textarea>
            <br>
            @error('text')
                <li class="error_msg">{{$message}}</li>
            @enderror
            <br>
            <label class="input_label" for="start_at">開始日</label>
            <input type="date" class="text_input_w100" name="start_at" required
                value="{{ old('start_at', $notification->start_at->format('Y-m-d')) }}">
            <br>
            @error('start_at')
                <li class="error_msg">{{$message}}</li>
            @enderror
            <br>
            <label class="input_label" for="end_at">終了日</label>
            <input type="date" class="text_input_w100" name="end_at" required
                value="{{ old('end_at', $notification->end_at->format('Y-m-d')) }}">
            <br>
            @error('end_at')
                <li class="error_msg">{{$message}}</li>
            @enderror
            <br>
            <input class="submit_btn" type="submit" value="更新">
        </form>
        <div class="back_btn">
            <a href="{{ route('admin.notification.index')}}">戻る</a>
        </div>
    </div>

</body>

</html>