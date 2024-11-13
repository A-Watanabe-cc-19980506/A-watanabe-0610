<html>
    <head>
        <title>お知らせ追加</title>
        <link rel="stylesheet" href="{{ asset('css/admin_notification.css') }}">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0">
    </head>
    <body>
        <div id="container">
            <form method="post" action="{{ route('admin.notification.store') }}" enctype="multipart/form-data">
                {{ csrf_field() }}
                <label class="input_label" for="title">タイトル</label>
                <input id="title" class="text_input_w100" type="text" name="title" required maxlength="255" value="{{ old('title') }}">
                @error('title')
                    <li class="error_message">{{ $message }}</li>
                @enderror
                <br>
                <label class="input_label" for="text">お知らせ内容</label>
                <br>
                <textarea id="text" class="notification_text_area" name="text" required maxlength="255">{{ old('text') }}</textarea>
                @error('text')
                    <li class="error_message">{{ $message }}</li>
                @enderror
                <br>
                <label class="input_label" for="start_at">お知らせ開始日</label>
                <br>
                <input id="start_at" type="date" name="start_at" class="text_input_w100" required>
                @error('start_at')
                    <li class="error_message">{{ $message }}</li>
                @enderror
                <br>
                <label class="input_label" for="end_at">お知らせ終了日</label>
                <br>
                <input id="end_at" type="date" name="end_at" class="text_input_w100" required>
                @error('end_at')
                    <li class="error_message">{{ $message }}</li>
                @enderror
                <br>
                <input class="submit_btn" type="submit" value="登録">
            </form>
            <div class="back_btn">
                <a href="{{ route('admin.top') }}">戻る</a>
            </div>  
        </div>
    </body>
</html>
