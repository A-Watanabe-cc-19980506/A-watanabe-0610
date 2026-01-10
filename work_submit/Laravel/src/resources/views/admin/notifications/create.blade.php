<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <title>お知らせ追加</title>
    <link rel="stylesheet" href="{{ asset('css/admin_product.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
    <div id="container">
        <form method="POST" action="{{ route('admin.notifications.store') }}">
            @csrf

            <label class="input_label" for="title">タイトル</label>
            <br>
            <input class="text_input_h30px" type="text" name="title" value="{{ old('title') }}" maxlength="255" required>
            @error('title')
            <p class="error_msg">{{ $message }}</p>
            @enderror
            <br>

            <label class="input_label" for="text">お知らせ内容</label>
            <br>
            <textarea style="height: 50px" class="text_input_w100" name="text" maxlength="255" required>{{ old('text') }}</textarea>
            @error('text')
            <p class="error_msg">{{ $message }}</p>
            @enderror
            <br>

            <label class="input_label" for="start_at">お知らせ開始日</label>
            <br>
            <input class="text_input_h30px" type="date" name="start_at" value="{{ old('start_at') }}" required>
            @error('start_at')
            <p class="error_msg">{{ $message }}</p>
            @enderror
            <br>

            <label class="input_label" for="end_at">お知らせ終了日</label>
            <br>
            <input class="text_input_h30px" type="date" name="end_at" value="{{ old('end_at') }}" required>
            @error('end_at')
            <p class="error_msg">{{ $message }}</p>
            @enderror
            <br>

            <input class="submit_btn" type="submit" value="登録">
        </form>

        <div class="back_btn">
            <a href="{{ route('admin.dashboard') }}">戻る</a>
        </div>
    </div>
</body>

</html>