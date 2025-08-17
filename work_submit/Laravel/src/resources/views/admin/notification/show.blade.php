<html>

<head>
    <title>お知らせ詳細一覧</title>
    <link rel="stylesheet" href="{{ asset('/css/admin_notification.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
    <div id="container">
        <form method="post" action="{{ route('admin.notification.update',$notification->id)}}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <label class="input_label" for="title">タイトル</label>

            <br>
            <input class="text_input_w100" type="text" name="title" value="{{old('title', $notification->title)}}" value required maxlength="255">
            @if ($errors->has('title'))
            <div class="error_msg">{{ $errors->first('title') }}</div>
            @endif
            <br>
            <label class="input_label" for="content">お知らせ内容</label>
            <br>
            <input class="text_input_w100" type="text" name="content" value="{{old('content', $notification->content)}}" value required maxlength="255">
            @if ($errors->has('content'))
            <div class="error_msg">{{ $errors->first('content') }}</div>
            @endif
            <br>
            <label class="input_label" for="start_date">開始日</label>
            <br>
            <input class="text_input_w100" type="date" name="start_date" value="{{old('start_date', $notification->start_date)}}" required>
            @if ($errors->has('start_date'))
            <div class="error_msg">{{ $errors->first('start_date') }}</div>
            @endif
            <br>
            <label class="input_label" for="end_date">終了日</label>
            <br>
            <input class="text_input_w100" type="date" name="end_date" value="{{old('end_date', $notification->end_date)}}" required>
            @if ($errors->has('end_date'))
            <div class="error_msg">{{ $errors->first('end_date') }}</div>
            @endif
            <br>
            <input class="submit_btn" type="submit" value="更新">
        </form>
        <div class="back_btn">
            <a href="{{ route('admin.notification.index') }}">戻る</a>
        </div>
    </div>
</body>

</html>