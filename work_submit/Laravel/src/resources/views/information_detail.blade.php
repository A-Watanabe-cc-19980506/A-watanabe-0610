<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>お知らせ詳細</title>
</head>

<body>
    <h1>{{$notifications->title}}</h1>
    <p>{{$notifications->text}} </p>

    <a href="{{ route('information') }}">お知らせ一覧へ戻る</a>
</body>

</html>