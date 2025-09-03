{{-- resources/views/user/notifications/index.blade.php --}}
<!DOCTYPE html>
<html>
<head>
    <title>お知らせ一覧</title>
</head>
<body>
    <h1>お知らせ一覧</h1>

    <div>
        @foreach($notifications as $notification)
            <div>
                <p>
                    {{ \Carbon\Carbon::parse($notification->start_at)->format('Y/m/d') }}
                    &nbsp;&nbsp;
                    <a href="{{ route('notifications.show', $notification->id) }}">
                        {!! Str::limit($notification->title, 15) !!}
                    </a>
                </p>
            </div>
        @endforeach
    </div>

    <a href="{{ route('user.home') }}">トップへ戻る</a>
</body>
</html>