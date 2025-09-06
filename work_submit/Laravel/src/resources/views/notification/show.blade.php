
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $notification->title }}</title>
</head>
<body>
    <h1>{{ $notification->title }}</h1>
    <p>{{ $notification->text }}</p>
    <a href="{{ route('home') }}">トップへ戻る</a>
</body>
</html>