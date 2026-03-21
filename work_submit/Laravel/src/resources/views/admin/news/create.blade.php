<html>

<head>
    <title>お知らせ追加</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>
    <div id="container">

        <form method="POST" action="{{ route('admin.news.store') }}">
            @csrf

            <label class="input_label">タイトル</label><br>
            <input class="text_input_w100" type="text" name="title" required maxlength="255"><br>

            <label class="input_label">お知らせ内容</label><br>
            <textarea class="text_input_w100" name="body" required maxlength="255"></textarea><br>

            <label class="input_label">お知らせ開始日</label><br>
            <input class="text_input_w100" type="date" name="start_date" required><br>

            <label class="input_label">お知らせ終了日</label><br>
            <input class="text_input_w100" type="date" name="end_date" required><br>

            <input class="submit_btn" type="submit" value="登録">
        </form>

        <div class="back_btn">
            <a href="{{ route('admin.news.index') }}">戻る</a>
        </div>

    </div>
</body>

</html>