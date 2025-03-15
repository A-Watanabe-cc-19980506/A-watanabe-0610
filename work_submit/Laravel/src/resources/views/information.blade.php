<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>お知らせ一覧</title>
</head>

<body>

    <h1>お知らせ一覧</h1>
    
    @foreach ($notifications as $notification)
    <p>{{ \Carbon\Carbon::parse($notification->start_at)->format('Y/m/d') }} <a href="{{ route('information_detail',['id' => $notification->id]) }}">{{$notification->title}}</a></p>
    @endforeach

    <a href="index">トップへ戻る</a>
</body>

</html>