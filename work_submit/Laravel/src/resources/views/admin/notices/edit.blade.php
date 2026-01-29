<!DOCTYPE html>
<html lang="ja">

<head>
    <title>お知らせ詳細</title>
    <link rel="stylesheet" href="{{ asset('/css/admin_notification.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
    <div id="container">
        <form method="post" action="{{ route('admin.notices.update', $notice->id) }}">
            @csrf
            @method('PUT')
            <label class="input_label" for="title">タイトル</label>
            <input type="text" class="text_input_w100 ellipsis" name="title" value="{{ old('title', $notice->title) }}" required maxlength="255">
            @error('title')
            <p class="error_msg">{{ $message }}</p>
            @enderror
            <br>
            <label class="input_label" for="text">お知らせ内容</label>
            <br>
            <textarea class="notification_textarea" name="text" required maxlength="255">{{ old('text', $notice->text) }}</textarea>
            @error('text')
            <p class="error_msg">{{ $message }}</p>
            @enderror
            <br>
            <label class="input_label" for="start_at">開始日</label>
            <input type="date" class="text_input_w100" name="start_at" value="{{ old('start_at', $notice->start_at) }}" required date>
            @error('start_at')
            <p class="error_msg">{{ $message }}</p>
            @enderror
            <br>
            <label class="input_label" for="end_at">終了日</label>
            <input type="date" class="text_input_w100" name="end_at" value="{{ old('end_at', $notice->end_at) }}" required date after_or_equal:start_at>
            @error('end_at')
            <p class="error_msg">{{ $message }}</p>
            @enderror
            <br>
            <input class="submit_btn" type="submit" value="更新">
        </form>
        <br>
        <div class="back_btn">
            <a href="{{ route('admin.notices.index') }}">戻る</a>
        </div>
    </div>

</body>

</html>