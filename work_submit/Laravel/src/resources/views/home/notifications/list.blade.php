<!DOCTYPE html>
<html lang="ja">
<head>
    <title>お知らせ一覧</title>
    <link rel="stylesheet">
    <meta name="viewport">
</head>
<body>
    <h1>お知らせ一覧</h1>
    @foreach ($notifications as $notification)
        <p>{{ $notification->start_at->format('Y/m/d') }}
            <a href="{{ route('home.notifications.detail', $notification) }}">{{ $notification->title }}</a></p>
    @endforeach
    <a href="{{ route('home.index') }}">トップへ戻る</a>  
</body>

