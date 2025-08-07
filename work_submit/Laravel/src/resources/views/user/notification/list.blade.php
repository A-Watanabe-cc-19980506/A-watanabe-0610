<!DOCTYPE html>
<html>

<head>
    <title>お知らせ一覧</title>
</head>

<body>
    <h1>お知らせ一覧</h1>
    <div>
        @foreach($notifications as $notification)
        <p>
            {{ \Carbon\Carbon::parse($notification->start_at)->format('Y/m/d') }}
            <a href="{{ route('notification.detail', $notification->id) }}">
                {{ \Illuminate\Support\Str::limit($notification->title, 40, '…') }}
            </a>
        </p>
        @endforeach
    </div>

    <a href="{{ route('home') }}">トップへ戻る</a>
</body>

</html>