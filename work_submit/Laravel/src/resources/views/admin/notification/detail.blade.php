<html>
    <head>
        <title>お知らせ詳細</title>
        <link rel="stylesheet" href="{{ asset('/css/admin/notification.css') }}">
        <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
    </head>
    <body>
        <div id="container">
            <form method="post" action=""> 
                @csrf
                <lavel class="input_label" for="title">タイトル</lavel>
                <input class="text_input_w100" type="text" id="title" required maxlength="255" value="{{ $notifications['title'] }}">
                <lavel class="input_label" for="text">お知らせ内容</lavel>
                <textarea class="text_h200" name="text" required maxlength="255">{{ $notifications['text'] }}</textarea>
                <lavel class="input_label" for="start_at">開始日</lavel>
                <input class="text_input_w100" type="date" id="start_at" required value="{{ $notifications['start_at'] }}">
                <lavel class="input_label" for="start_at">終了日</lavel>
                <input class="text_input_w100" type="date" id="end_at" required value="{{ $notifications['end_at'] }}">
                <input class="submit_btn" type="submit" value="更新">
            </form>
            <div class="back_btn">
                <a href="{{ route('admin.notification.list') }}">戻る</a>
            </div>
        </div>
    </body>
</html>