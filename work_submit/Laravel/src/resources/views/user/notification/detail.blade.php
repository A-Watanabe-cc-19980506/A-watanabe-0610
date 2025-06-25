<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>お知らせ詳細</title>
</head>

<body>
    <h1>{{$notification->title}}</h1>
    <div>
        <p>{!! nl2br(htmlspecialchars($notification->text)) !!}</p>
    </div>
    <a href="{{route('user.notification.list')}}">お知らせ一覧へ戻る</a>
</body>

</html>