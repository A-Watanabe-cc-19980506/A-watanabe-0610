<!DOCTYPE html>
<html lang="ja">
    
<head>
    <meta charset="UTF-8">
    <title>ログアウト</title>
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
    <div id="main">
        <p class="logout">ログアウト</p>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <input class="submit_button" type="submit" value="ログアウト">
        </form>
    </div>
</body>
</html>