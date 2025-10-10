<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/user.css') }}">
    <title>お知らせ詳細</title>
</head>

<body>
    <h1 class="notification_title">
        {{ $notification->title }}
    </h1>

    <div>
        <p>{!! nl2br(e($notification->text)) !!}</p>
    </div>

    <a href="{{ route('notifications.index') }}">お知らせ一覧へ戻る</a>
</body>

</html>
