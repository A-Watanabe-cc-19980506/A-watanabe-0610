<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ログイン</title>
    <link rel="stylesheet" href="{{ asset('/css/login.css') }}">
</head>

<body>
    <div id="container">
        <p class="title">ログアウト</p>
        <form method="get" action="{{route('logout.exec')}}">
            @csrf
            <input class="submit_btn" type="submit" value="ログアウト">
        </form>
    </div>
</body>

</html>