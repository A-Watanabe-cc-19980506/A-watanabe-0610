<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>お知らせ詳細</title>
    <link rel="stylesheet" href="{{ asset('css/notification_product.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
    <div id="container">
     
        <form method="POST" action="{{ route('admin.notifications.update', $notification->id) }}">
            @csrf
            @method('PUT')

            <label class="input_label" for="title">タイトル</label>
            <input type="text"
                   class="text_input_w100"
                   name="title"
                   value="{{ old('title', $notification->title) }}"
                   maxlength="255"
                   required>
            @error('title')
                <p class="error_msg">{{ $message }}</p>
            @enderror
            <br>

            <label class="input_label" for="text">お知らせ内容</label>
            <br>
            <textarea class="notification_textarea"
                      name="text"
                      maxlength="255"
                      required>{{ old('text', $notification->text) }}</textarea>
            @error('text')
                <p class="error_msg">{{ $message }}</p>
            @enderror
            <br>

            <label class="input_label" for="start_at">開始日</label>
            <input type="date"
                   class="text_input_w100"
                   name="start_at"
                   value="{{ old('start_at', $notification->start_at) }}"
                   required>
            @error('start_at')
                <p class="error_msg">{{ $message }}</p>
            @enderror
            <br>

            <label class="input_label" for="end_at">終了日</label>
            <input type="date"
                   class="text_input_w100"
                   name="end_at"
                   value="{{ old('end_at', $notification->end_at) }}"
                   required>
            @error('end_at')
                <p class="error_msg">{{ $message }}</p>
            @enderror
            <br>

            <div class="buttun_space">
                <input class="submit_btn" type="submit" value="更新">
            </div>
        </form>

        <div class="back_btn">
            <a href="{{ route('admin.notifications.index') }}">戻る</a>
        </div>

    </div>
</body>
</html>

