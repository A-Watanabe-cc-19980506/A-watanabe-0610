{{-- resources/views/user/notifications/show.blade.php --}}
<!DOCTYPE html>
<html>
<head>
    <title>お知らせ詳細</title>
</head>
<body>
    <h1>
        {{ $notification->title }}
    </h1>

    <div>
        <p>{!! nl2br(e($notification->text)) !!}</p>
    </div>

    <a href="{{ route('notifications.index') }}">お知らせ一覧へ戻る</a>
</body>
</html>