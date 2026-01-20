<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <title>お知らせ一覧</title>
</head>

<body>

    <h1>お知らせ一覧</h1>

    <div>
        @foreach($notifications as $notice)
        <div>
            <p>
                {{ $notice->created_at->format('Y/m/d') }}
                &nbsp;&nbsp;
                <a href="{{ route('notifications.show', $notice->id) }}">
                    {{ $notice->title }}
                </a>
            </p>
        </div>
        @endforeach
    </div>

    <a href="{{ route('user.dashboard') }}">トップへ戻る</a>

</body>

</html>