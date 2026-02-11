<!DOCTYPE html>
<html lang="ja">

<head>
    <title>お知らせ詳細</title>
    <link rel="stylesheet" href="{{ asset('css/top.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
    <h1 class="overflow_wrap">{{ $notice->title }}</h1>
    <div>
        <p class="white_space">{{ $notice->text }}</p>
    </div>
    <a href="{{ route('notices.index') }}">お知らせ一覧へ戻る</a>

</body>

</html>