

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="{{ asset('css/top.css') }}">
    <title>お知らせ詳細</title>
</head>
    <body>
        <h1 class="overflow-wrap">{{ $notification->title}}</h1>
        <div>
            <p>{{ $notification->text }}</p>
        </div>
        <a href="{{ route('notification.list') }}">お知らせ一覧へ戻る</a>
        
    </body>
</html>

