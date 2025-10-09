<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>お知らせ一覧</title>
</head>

<body>
    <h1>お知らせ一覧</h1>

    <div>
        @foreach ($notifications as $notification)
            <div>
                <p>
                    {{ \Carbon\Carbon::parse($notification->start_date)->format('Y/m/d') }}
                    &nbsp;&nbsp;
                    <a class="notification_title" href="{{ route('notifications.show', $notification->id) }}">
                        {{ $notification->title }}
                    </a>
                </p>

            </div>
        @endforeach
    </div>

    <a href="{{ route('user.top') }}">トップへ戻る</a>
</body>

</html>
