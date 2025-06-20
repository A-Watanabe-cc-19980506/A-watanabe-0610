<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>お知らせ詳細</title>
    <link rel="stylesheet" href="{{ asset('/css/admin_notification.css') }}">
</head>

<body>
    <div id="container">
        <form method="post" action="{{route('admin.notification.update',$detail->id)}}" enctype="multipart/form-data">
            @method('PUT')
            @csrf
            <label class="input_label" for="title">タイトル</label>
            <input type="text" class="text_input_w100" id="title" name="title" value="{{$detail->title}}" required maxlength="255">
            @error('title')
            <li class="error_msg">{{$message}}</li>
            @enderror
            <br>
            <label class="input_label" for="text">お知らせ内容</label>
            <textarea type="text" class="notification_textarea" id="text" name="text" required maxlength="255">{{$detail->text}}</textarea>
            @error('text')
            <li class="error_msg">{{$message}}</li>
            <br>
            @enderror
            <br>
            <label class="input_label" for="start_at">開始日</label>
            <input type="date" class="text_input_w100" id="start_at" name="start_at" value="{{date($start_at)}}" required>
            @error('start_at')
            <li class="error_msg">{{$message}}</li>
            @enderror
            <br>
            <label class="input_label" for="end_at">終了日</label>
            <input type="date" class="text_input_w100" id="end_at" name="end_at" value="{{date($end_at)}}" required>
            @error('end_at')
            <li class="error_msg">{{$message}}</li>
            <br>
            @enderror
            <br>
            <input class="submit_btn" style="text-decoration: underline" type="submit" value="更新">
        </form>
        <div class="back_btn" style="margin-top: 15px;">
            <a href="{{route('admin.notification.top')}}">戻る</a>
        </div>
    </div>
</body>

</html>