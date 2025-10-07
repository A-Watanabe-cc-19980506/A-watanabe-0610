<html>

<head>
    <title>お知らせ追加</title>
    <link rel="stylesheet" href="{{ asset('/css/notification.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
    <div id="container">
        <form method="post" action="{{ route('admin.notifications.store') }}">
            @csrf
            {{-- タイトル --}}
            <label class="input_label" for="title">タイトル</label>
            <br>
            <input class="text_input_w100" type="text" name="title" value="{{ old('title') }}" required
                maxlength="255">
            @error('title')
                <div class="error_msg">{{ $message }}</div>
            @enderror
            <br>
            {{-- お知らせ内容 --}}
            <label class="input_label" for="text">お知らせ内容</label>
            <br>
            <textarea class="text_input_w100 notification_textarea" name="text"required maxlength="255">{{ old('text') }}</textarea>
            @error('text')
                <div class="error_msg">{{ $message }}</div>
            @enderror
            <br>
            {{-- 開始日 --}}
            <label class="input_label" for="start_date">お知らせ開始日</label>
            <br>
            <input class="text_input_w100" type="date" name="start_date" value="{{ old('start_date') }}" required>
            @error('start_date')
                <div class="error_msg">{{ $message }}</div>
            @enderror
            <br>
            {{-- 終了日 --}}
            <label class="input_label" for="end_date">お知らせ終了日</label>
            <br>
            <input class="text_input_w100" type="date" name="end_date" value="{{ old('end_date') }}" required>
            @error('end_date')
                <div class="error_msg">{{ $message }}</div>
            @enderror
            <br>
            <input class="submit_btn create_btn" type="submit" value="登録">
        </form>
        <div class="back_btn">
            <a href="{{ route('admin.index') }}">戻る</a>
        </div>
    </div>
</body>

</html>
