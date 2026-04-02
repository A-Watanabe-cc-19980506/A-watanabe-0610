<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <title>お知らせ</title>
    <link rel="stylesheet" href="{{ asset('css/admin_notification_create.css') }}">
</head>

<body>

    <div id="container">

        <form method="POST" action="{{ route('admin.notifications.store') }}">
            @csrf

            <label class="input_label">タイトル</label>
            <input class="text_input_w100" type="text" name="title" value="{{ old('title') }}" maxlength="255">
            @error('title')
            <p style="color:red; font-size:12px;">{{ $message }}</p>
            @enderror

            <label class="input_label">お知らせ内容</label>
            <textarea class="text_input_w100 textarea_large" name="body" maxlength="255">{{ old('body') }}</textarea>
            @error('body')
            <p style="color:red; font-size:12px;">{{ $message }}</p>
            @enderror

            <label class="input_label">お知らせ開始日</label>
            <input class="text_input_w100" type="date" name="start_date" value="{{ old('start_date') }}">
            @error('start_date')
            <p style="color:red; font-size:12px;">{{ $message }}</p>
            @enderror

            <label class="input_label">お知らせ終了日</label>
            <input class="text_input_w100" type="date" name="end_date" value="{{ old('end_date') }}">
            @error('end_date')
            <p style="color:red; font-size:12px;">{{ $message }}</p>
            @enderror

            <input class="submit_btn" type="submit" value="登録">

        </form>

        <div class="back_btn">
            <a href="{{ route('admin.index') }}">戻る</a>
        </div>

    </div>

</body>

</html>