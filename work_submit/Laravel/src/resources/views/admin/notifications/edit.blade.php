<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>お知らせ詳細</title>
    <link rel="stylesheet" href="{{ asset('css/admin/notification_edit.css') }}">
</head>
<body>
    <div class="container">
        <form action="{{ route('admin.notifications.update', $notification->id) }}" method="post">
            @csrf
            @method('PUT')
            <div class="title">
                <label class="input_label">タイトル</label>
                <input class="input_text" type="text" name="title" value="{{ old('title', $notification->title) }}" required maxlength="255">
                @error('title')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>
            <div class="text">
                <label class="input_label">お知らせ内容</label>
                <textarea class="input_text" name="text" required maxlength="255">{{ old('text', $notification->text) }}</textarea>
                @error('text')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>
            <div class="start_at">
                <label class="input_label">開始日</label>
                <input class="input_text" type="date" name="start_at" value="{{ old('start_at', $notification->start_at) }}" required>
                @error('start_at')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>  
            <div class="end_at">
                <label class="input_label">終了日</label>
                <input class="input_text" type="date" name="end_at" value="{{ old('end_at', $notification->end_at) }}" required>
                @error('end_at')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>
            <div class="btn_area">
                <input class="btn btn_submit" type="submit" value="更新">
            </div>
        </form>
        <a href="{{ route('admin.notifications.index') }}" class="btn btn_back">戻る</a>
    </div>
</body>
</html> 