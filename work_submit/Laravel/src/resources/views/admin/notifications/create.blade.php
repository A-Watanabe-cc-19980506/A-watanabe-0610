{{-- resources/views/admin/notifications/create.blade.php --}}
<html>

<head>
    <title>お知らせ追加</title>
    <link rel="stylesheet" href="{{ asset('/css/notification.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
    <div id="container">
        <form method="POST" action="{{ route('admin.notifications.store') }}">
            @csrf

            {{-- タイトル --}}
            <label class="input_label" for="title">タイトル</label>
            <br>
            <input class="text_input_w100" type="text" name="title" value="{{ old('title') }}" required maxlength="255">
            @error('title')
                <div class="error_msg">{{ $message }}</div>
            @enderror
            <br>

            {{-- お知らせ内容 --}}
            <label class="input_label" for="text">お知らせ内容</label>
            <br>
            <textarea class="text_input_w100" name="text" style="height: 11.2%" required maxlength="255">{{ old('text') }}</textarea>
            @error('text')
                <div class="error_msg">{{ $message }}</div>
            @enderror
            <br>

            {{-- お知らせ開始日 --}}
            <label class="input_label" for="start_at">お知らせ開始日</label>
            <br>
            <input class="text_input_w100" type="date" name="start_at" value="{{ old('start_at') }}" required>
            @error('start_at')
                <div class="error_msg">{{ $message }}</div>
            @enderror
            <br>

            {{-- お知らせ終了日 --}}
            <label class="input_label" for="end_at">お知らせ終了日</label>
            <br>
            <input class="text_input_w100" type="date" name="end_at" value="{{ old('end_at') }}" required>
            @error('end_at')
                <div class="error_msg">{{ $message }}</div>
            @enderror
            <br>

            {{-- 登録ボタン --}}
            <input class="submit_btn" type="submit" value="登録">
        </form>

        {{-- 戻るボタン --}}
        <div class="back_btn">
            <a href="{{ route('admin.index') }}">戻る</a>
        </div>
    </div>
</body>

</html>