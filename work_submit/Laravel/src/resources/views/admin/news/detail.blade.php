<html>

<head>
    <title>お知らせ詳細</title>
    <link rel="stylesheet" href="{{ asset('/css/admin_news.css') }}">
    <meta name="viewport" contet="width=device-width, initial-scale=1.0, minimum-scale=1.0">
</head>

<body>
    <div class="container">
        <form method="post" action="{{route('admin.news.update', ($notifications->id)) }}">
            @csrf
            <label class="input_label" for="title">タイトル</label>
            <input type="text" class="text_input_w100" name="title" id="title"
                value="{{ old(('title'), $notifications['title']) }}" required maxlength="255">
            <li class="error">
                @error('title')
                    {{ $message }}
                @enderror
            </li>
            <br>
            <label class="input_label" for="text">お知らせ内容</label>
            <br>
            <textarea class="notification_textarea" name="text" required
                maxlength="255">{{ old(('text'), $notifications['text']) }}</textarea>
            <li class="error">
                @error('text')
                    {{ $message }}
                @enderror
            </li>
            <br>
            <label class="input_label" for="start">開始日</label>
            <input type="date" class="text_input_w100" name="start" value="{{ old(('start'), $notifications['start_at']) }}"
                required>
            <li class="error">
                @error('start')
                    {{ $message }}
                @enderror
            </li>
            <br>
            <label class="input_label" for="end">終了日</label>
            <input type="date" class="text_input_w100" name="end" value="{{ old(('end'), $notifications['end_at']) }}" required>
            <li class="error">
                @error('end')
                    {{ $message }}
                @enderror
            </li>
            <br>
            <input class="submit_btn" type="submit" value="更新">
        </form>
        <div class="back_btn">
            <a href="{{ route('admin.news.list_n.redirect') }}">戻る</a>
        </div>
    </div>
</body>

</html>