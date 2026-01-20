<!DOCTYPE html>
<html lang="ja">
<head>
    <title>お知らせ詳細</title>
    <link rel="stylesheet">
    <meta name="viewport">
</head>
<body>
    <h1 style="overflow-wrap:anywhere;">お知らせ</h1>
        <p>
            {{ (($notification->text)) }}
        </p>
    <a href="{{ route('home.notifications.list') }}">お知らせ一覧へ戻る</a>
    
</body>