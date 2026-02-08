<html>

<head>
    <title>お知らせ追加</title>
    <link rel="stylesheet" href="{{ asset('/css/registration.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
    <div id="container">
        <form method="post" action="{{ route('admin.notification.store') }}" enctype="multipart/form-data">
            {{ csrf_field() }}
            <label class="input_label" for="title">タイトル</label>
            <br>
            <input class="text_input_w100" type="text" name="title" required maxlength="255"
                value="{{ old('title', $notification->title ?? '') }}">
            <br>
            @error('title')
                <p class="error_msg">{{$message}}</p>
            @enderror
            <br>
            <label class="input_label" for="text">お知らせ内容</label>
            <br>
            <textarea style="height: 11.2%" class="text_input_w100" name="text" maxlength="255"
                required>{{ old('text', $notification->text ?? '') }}</textarea>
            <br>
            @error('text')
                <p class="error_msg">{{$message}}</p>
            @enderror
            <br>
            <label class="input_label" for="start_at">お知らせ開始日</label>
            <br>
            <input class="text_input_w100" type="date" name="start_at" required
                value="{{ old('start_at', $notification->start_at ?? '') }}">
            <br>
            @error('start_at')
                <p class="error_msg">{{$message}}</p>
            @enderror
            <br>
            <label class="input_label" for="end_at">お知らせ終了日</label>
            <br>
            <input class="text_input_w100" type="date" name="end_at" required
                value="{{ old('end_at', $notification->end_at ?? '') }}">
            <br>
            @error('end_at')
                <p class="error_msg">{{$message}}</p>
            @enderror
            <br>
            <input class="submit_btn" type="submit" value="登録">
        </form>
        <div class="back_btn">
            <a href="{{ route('admin.index')}}">戻る</a>
        </div>
    </div>

</body>

</html>