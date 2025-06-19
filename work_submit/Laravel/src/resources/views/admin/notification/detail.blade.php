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
            <br>
            <label class="input_label" for="text">お知らせ内容</label>
            <input type="text" class="text_input_w100" id="text" name="text" value="{{$detail->text}}" required maxlength="255">
            <br>
            <label class="input_label" for="start_at">開始日</label>
            <input type="date" class="text_input_w100" id="start_at" name="start_at" value="{{date($start_at)}}" required>
            <br>
            <label class="input_label" for="end_at">終了日</label>
            <input type="date" class="text_input_w100" id="end_at" name="end_at" value="{{date($end_at)}}" required>
            <br>
            <input class="submit_btn" type="submit" value="登録">
        </form>
        <div class="back_btn" style="margin-top: 15px;">
            <a href="{{route('admin.notification.top')}}">戻る</a>
        </div>
    </div>
</body>

</html>