<html>

<head>
    <title>お知らせ詳細</title>
    <link rel="stylesheet" href="{{ asset('/css/notification.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
    <div id="container">
        <form method="post" action="{{ route('admin.notifications.update', ['notification' => $notification->id]) }}">
            @csrf
            @method('PUT')
            {{-- タイトル --}}
            <label class="input_label" for="title">タイトル</label>
            <input type="text" class="text_input_w100" name="title" value="{{ old('title', $notification->title) }}"
                required maxlength="255">
            @error('title')
                <div class="error_msg">{{ $message }}</div>
            @enderror
            <br>
            {{-- お知らせ内容 --}}
            <label class="input_label" for="text">お知らせ内容</label>
            <br>
            <textarea class="text_input_w100 notification_textarea edit_textarea" name="text" required maxlength="255">{{ old('text', $notification->text) }}</textarea>
            @error('text')
                <div class="error_msg">{{ $message }}</div>
            @enderror
            <br>
            {{-- 開始日 --}}
            <label class="input_label" for="start_date">開始日</label>
            <input type="date" class="text_input_w100" name="start_date"
                value="{{ old('start_date', $notification->start_date->format('Y-m-d')) }}">
            @error('start_date')
                <div class="error_msg">{{ $message }}</div>
            @enderror
            <br>
            {{-- 終了日 --}}
            <label class="input_label" for="end_date">終了日</label>
            <input type="date" class="text_input_w100" name="end_date"
                value="{{ old('end_date', $notification->end_date->format('Y-m-d')) }}">
            @error('end_date')
                <div class="error_msg">{{ $message }}</div>
            @enderror
            <br>
            <input class="submit_btn" type="submit" value="更新">
        </form>
        <div class="back_btn">
            <a href="{{ route('admin.notifications.index') }}">戻る</a>
        </div>
    </div>
</body>

</html>
