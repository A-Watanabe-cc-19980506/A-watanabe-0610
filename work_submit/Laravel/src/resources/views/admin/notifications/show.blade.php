<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <title>お知らせ詳細</title>
    <link rel="stylesheet" href="{{ asset('css/admin_notification_show.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
    <div id="container">

        <form method="POST" action="{{ route('admin.notifications.update', $notification->id) }}">
            @csrf
            @method('PUT')

            <label class="input_label">タイトル</label>
            <input type="text" class="text_input_w100" name="title" value="{{ old('title', $notification->title) }}" required maxlength="255">
            @error('title')
            <p style="color:red; font-size:12px;">{{ $message }}</p>
            @enderror

            <label class="input_label">お知らせ内容</label>
            <textarea class="notification_textarea" name="body" required maxlength="255">{{ old('body', $notification->body) }}</textarea>
            @error('body')
            <p style="color:red; font-size:12px;">{{ $message }}</p>
            @enderror

            <label class="input_label">開始日</label>
            <input type="date" class="text_input_w100" name="start_date" value="{{ old('start_date', $notification->start_date) }}">
            @error('start_date')
            <p style="color:red; font-size:12px;">{{ $message }}</p>
            @enderror


            <label class="input_label">終了日</label>
            <input type="date" class="text_input_w100" name="end_date" value="{{ old('end_date', $notification->end_date) }}">
            @error('end_date')
            <p style="color:red; font-size:12px;">{{ $message }}</p>
            @enderror

            <input class="submit_btn" type="submit" value="更新">

        </form>

        <div class="back_btn">
            <a href="{{ route('admin.notifications.index') }}">戻る</a>
        </div>

    </div>
</body>

</html>