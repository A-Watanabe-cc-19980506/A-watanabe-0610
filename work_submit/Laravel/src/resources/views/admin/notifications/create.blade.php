<html>
<head>
    <meta charset="UTF-8">
    <title>お知らせ追加</title>
    <link rel="stylesheet" href="{{ asset('css/notification_create.css') }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0 minimum-scale=1.0">
</head>
<body>
    <div id="container">
        <form method="POST" action="{{ route('admin.notifications.store') }}">
            @csrf
            <label class="input_label" for="title">タイトル</label>
            <br>
            <input class="text_input_w100" type="text" name="title" required maxlength="255">
             @error('title')
    <div style="color:red;">{{ $message }}</div>
            @enderror
            <br>
            <label class="input_label" for="body">お知らせ内容</textarea>
            <br>
            <textarea style="height: 11.2%" class="text_input_w100" name="body" required maxlength="255"></textarea>
             @error('body')
    <div style="color:red;">{{ $message }}</div>
             @enderror
            <br>
            <label class="input_label" for="start_date">お知らせ開始日</label>
            <br>
            <input class="text_input_w100" type="date" name="start_date" required>
             @error('start_date')
    <div style="color:red;">{{ $message }}</div>
        @enderror
            <br>
            <label class="input_label" for="end_date">お知らせ終了日</label>
            <br>
            <input class="text_input_w100" type="date" name="end_date" required>
             @error('end_date')
    <div style="color:red;">{{ $message }}</div>
        @enderror
            <br>
            <input class="submit_btn" type="submit" value="登録">
        </form>
            <div class="back_btn">
             <a href="{{ route('admin.index') }}" style="margin-top: 20px;">戻る</a>
        </div>
    </div>
</body>
</html>