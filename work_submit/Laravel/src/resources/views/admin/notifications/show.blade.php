<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>お知らせ詳細</title>
    <link rel="stylesheet" href="{{ asset('/css/admin_show.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>
<body>
<div id="container">

    <form method="POST" action="{{ route('admin.notifications.update', $notification) }}">
        @csrf
        @method('PUT')

        {{-- タイトル --}}
        <label class="input_label">タイトル</label>

        <input class="text_input_w100" type="text" name="title"
        value="{{ old('title', $notification->title) }}" required maxlength="255">

        @error('title')
            <div class="error_msg">{{ $message }}</div>
        @enderror
        
        <br>
        {{-- 内容 --}}
        <label class="input_label">お知らせ内容</label>

        <textarea class="text_input_notification" name="text" required
        maxlength="255">{{ old('text', $notification->text) }}</textarea>

        @error('text')
            <div class="error_msg">{{ $message }}</div>
        @enderror

        <br>
        {{-- 開始日 --}}
        <label class="input_label">開始日</label>

        <input class="text_input_w100" type="date" name="start_at"
        value="{{ old('start_at', $notification->start_at->format('Y-m-d')) }}" required>
        @error('start_at')
            <div class="error_msg">{{ $message }}</div>
        @enderror

        {{-- 終了日 --}}
        <label class="input_label">終了日</label>

        <input class="text_input_w100" type="date" name="end_at"
        value="{{ old('end_at', $notification->end_at->format('Y-m-d')) }}" required>
        @error('end_at')
            <div class="error_msg">{{ $message }}</div>
        @enderror

        <input class="submit_btn" type="submit" value="更新">
    </form>

    <div class="back_btn">
        <a href="{{ route('admin.notifications.index') }}">戻る</a>
    </div>

</div>
</body>
</html>
