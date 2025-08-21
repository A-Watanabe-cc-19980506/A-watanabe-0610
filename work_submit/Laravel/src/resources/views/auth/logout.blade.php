<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ログアウト</title>
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>

<body>
    <div id="container">
        <p class="title">ログアウト</p>
        <form method="POST" action="{{ route('logout.exec') }}">
            @csrf
            <button class="button red" type="submit">ログアウト</button>
        </form>
    </div>
</body>

</html>
